<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\diet;

class RanapApiService
{
    /**
     * Daftar Layanan Rawat Inap Rumah Sakit Nur Rohmah
     */
    public const WARDS = [
        'RI002' => ['name' => 'KRISAN', 'slug' => 'krisan'],
        'RI003' => ['name' => 'LILI', 'slug' => 'lili'],
        'RI004' => ['name' => 'MATAHARI', 'slug' => 'matahari'],
        'RI006' => ['name' => 'TULIP', 'slug' => 'tulip'],
        'RI008' => ['name' => 'PERINATAL', 'slug' => 'perinatal'],
        'RI010' => ['name' => 'RUANG ISOLASI', 'slug' => 'isolasi'],
        'RI001' => ['name' => 'ANYELIR', 'slug' => 'anyelir'],
        'RI005' => ['name' => 'TERATAI', 'slug' => 'teratai'],
        'RI007' => ['name' => 'HCU', 'slug' => 'hcu'],
        'RI016' => ['name' => 'INTENSIF', 'slug' => 'intensif'],
    ];

    protected string $baseUrl = 'http://192.168.10.1:888/emr20-api/api/Antrian/GetDataRanap';

    /**
     * Ambil data ranap spesifik bangsal dari API Live EMR
     */
    public function getWardData(string $layananId): array
    {
        $cacheKey = 'ranap_ward_' . $layananId;

        return Cache::remember($cacheKey, 10, function () use ($layananId) {
            try {
                $response = Http::timeout(4)->get($this->baseUrl, [
                    'layananID' => $layananId,
                    'dokterID' => '',
                ]);

                if ($response->successful()) {
                    $json = $response->json();
                    $formatted = $this->formatWardResponse($json, $layananId);
                    $formatted['success'] = true;
                    return $formatted;
                }
            } catch (\Throwable $e) {
                Log::error("Gagal mengambil data ranap layanan {$layananId}: " . $e->getMessage());
            }

            return [
                'LayananID' => $layananId,
                'LayananName' => self::WARDS[$layananId]['name'] ?? $layananId,
                'Vacant' => 0,
                'Occupied' => 0,
                'beds' => [],
                'success' => false,
            ];
        });
    }

    /**
     * Mengambil data seluruh bangsal untuk dashboard
     */
    public function getAllWardsData(): array
    {
        $cacheKey = 'ranap_all_wards';

        return Cache::remember($cacheKey, 15, function () {
            $allWards = [];
            $allActiveRegIds = [];
            $allWardsSuccessful = true;

            foreach (self::WARDS as $layananId => $info) {
                $ward = $this->getWardData($layananId);
                $allWards[$layananId] = $ward;

                if (empty($ward['success'])) {
                    $allWardsSuccessful = false;
                }

                foreach ($ward['beds'] as $bed) {
                    if ($bed['StatusBed'] == 1 && !empty($bed['RegID'])) {
                        $allActiveRegIds[] = $bed['RegID'];
                    }
                }
            }

            // 1. Sinkronisasi kepulangan resmi kasir SIMRS (TA_REGISTRASI)
            $this->autoSyncPulangSimrs();

            // 2. Sinkronisasi kepulangan bagi pasien yang SUDAH KELUAR DARI BED
            // (Meskipun billing kasir belum selesai / FD_TGL_KELUAR masih 3000-01-01,
            // tetapi bed sudah dikosongkan/ditempati pasien baru)
            if ($allWardsSuccessful && count($allActiveRegIds) > 0) {
                $this->autoSyncVacatedBeds($allActiveRegIds);
            }

            // 3. Sinkronisasi otomatis bed/kamar bagi pasien yang pindah layanan/bangsal
            $this->syncPatientBeds($allWards);

            return $allWards;
        });
    }

    /**
     * Otomatis update lokasi bed di tabel [diet-gizi] jika pasien pindah kamar/layanan
     */
    public function syncPatientBeds(array $allWards): void
    {
        try {
            foreach ($allWards as $ward) {
                foreach ($ward['beds'] as $bed) {
                    if ($bed['StatusBed'] == 1 && !empty($bed['RegID']) && !empty($bed['BedName'])) {
                        diet::where('regID', $bed['RegID'])
                            ->where('bed', '!=', $bed['BedName'])
                            ->update(['bed' => $bed['BedName']]);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Gagal sinkronisasi bed pasien pindah layanan: " . $e->getMessage());
        }
    }

    /**
     * Otomatisasi update isPulang = 1 untuk pasien yang sudah checkout resmi di SIMRS (TA_REGISTRASI)
     */
    protected function autoSyncPulangSimrs(): void
    {
        try {
            \Illuminate\Support\Facades\DB::statement("
                UPDATE dg
                SET dg.isPulang = 1,
                    dg.updated_at = GETDATE()
                FROM [diet-gizi] dg
                INNER JOIN TA_REGISTRASI tr ON dg.regID = tr.FS_KD_REG
                WHERE dg.isPulang = 0
                  AND tr.FD_TGL_KELUAR IS NOT NULL
                  AND tr.FD_TGL_KELUAR != '3000-01-01'
            ");
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Gagal auto sync pasien pulang via TA_REGISTRASI: " . $e->getMessage());
        }
    }

    /**
     * Otomatisasi update isPulang = 1 untuk pasien yang sudah KELUAR DARI BED ranap rumah sakit,
     * sehingga dapur gizi tidak mengirim makanan ke bed yang sudah ditinggalkan.
     */
    protected function autoSyncVacatedBeds(array $activeRegIds): void
    {
        try {
            diet::where('isPulang', 0)
                ->whereNotNull('regID')
                ->where('regID', '!=', '')
                ->whereNotIn('regID', $activeRegIds)
                ->update([
                    'isPulang' => 1,
                    'updated_at' => now(),
                ]);
        } catch (\Throwable $e) {
            Log::warning("Gagal auto sync pasien keluar bed: " . $e->getMessage());
        }
    }

    /**
     * Ambil seluruh pasien aktif (flat list) yang sedang menempati bed
     */
    public function getAllActivePatients(): array
    {
        $wards = $this->getAllWardsData();
        $patients = [];

        foreach ($wards as $ward) {
            foreach ($ward['beds'] as $bed) {
                if ($bed['StatusBed'] == 1 && !empty($bed['RegID'])) {
                    $patients[] = $bed;
                }
            }
        }

        return $patients;
    }

    /**
     * Format dan normalisasi response dari API EMR
     */
    protected function formatWardResponse(array $data, string $layananId): array
    {
        $layananName = $data['LayananName'] ?? (self::WARDS[$layananId]['name'] ?? $layananId);
        $vacant = (int) ($data['Vacant'] ?? 0);
        $occupied = (int) ($data['Occupied'] ?? 0);
        $beds = [];

        if (isset($data['ListKamar']) && is_array($data['ListKamar'])) {
            foreach ($data['ListKamar'] as $kamar) {
                if (isset($kamar['ListBed']) && is_array($kamar['ListBed'])) {
                    foreach ($kamar['ListBed'] as $bed) {
                        $isOccupied = ((int) ($bed['StatusBed'] ?? 0) === 1) && !empty($bed['RegID']);

                        $beds[] = [
                            'BedID' => $bed['BedID'] ?? '',
                            'BedName' => $bed['BedName'] ?? '',
                            'RegID' => $bed['RegID'] ?? '',
                            'PasienID' => $bed['PasienID'] ?? '',
                            'PasienName' => $bed['PasienName'] ?? '',
                            'TglLahir' => $bed['TglLahir'] ?? '',
                            'DokterID' => $bed['DokterID'] ?? '',
                            'DokterName' => $bed['DokterName'] ?? '',
                            'DokterSekName' => $bed['DokterSekName'] ?? '',
                            'TipeJaminanName' => $bed['TipeJaminanName'] ?? '',
                            'IsPasienBpjs' => $bed['IsPasienBpjs'] ?? false,
                            'TglJamMasuk' => $bed['TglJamMasuk'] ?? '',
                            'JmlHariRawat' => (int) ($bed['JmlHariRawat'] ?? 0),
                            'StatusBed' => $isOccupied ? 1 : 0,
                            'LayananID' => $layananId,
                            'LayananName' => $layananName,
                        ];
                    }
                }
            }
        }

        return [
            'LayananID' => $layananId,
            'LayananName' => $layananName,
            'Vacant' => $vacant,
            'Occupied' => $occupied,
            'beds' => $beds,
        ];
    }
}
