<?php

namespace App\Http\Controllers;

use App\Models\diet;
use App\Services\RanapApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    protected RanapApiService $ranapService;

    public function __construct(RanapApiService $ranapService)
    {
        $this->ranapService = $ranapService;
    }

    /**
     * Halaman Utama dialihkan langsung ke dashboard
     */
    public function index()
    {
        return redirect('/dashboard');
    }

    /**
     * Dashboard Utama Instalasi Gizi (All Wards / Filter Bangsal)
     */
    public function dash(Request $request)
    {
        $selectedLayanan = $request->query('layanan', 'all');
        $allWards = $this->ranapService->getAllWardsData();

        $allActiveRegIds = [];
        $totalOccupied = 0;
        $totalVacant = 0;

        foreach ($allWards as $ward) {
            $totalOccupied += $ward['Occupied'];
            $totalVacant += $ward['Vacant'];
            foreach ($ward['beds'] as $bed) {
                if ($bed['StatusBed'] == 1 && !empty($bed['RegID'])) {
                    $allActiveRegIds[] = $bed['RegID'];
                }
            }
        }

        // Ambil order diet aktif yang sesuai dengan pasien yang sedang dirawat
        $diets = diet::whereIn('regID', $allActiveRegIds)
            ->where('isPulang', 0)
            ->get()
            ->keyBy('regID');

        $totalWithDiet = $diets->count();
        $totalPendingDiet = max(0, $totalOccupied - $totalWithDiet);

        // Filter bangsal jika dipilih spesifik
        $displayWards = $allWards;
        if ($selectedLayanan !== 'all' && isset($allWards[$selectedLayanan])) {
            $displayWards = [$selectedLayanan => $allWards[$selectedLayanan]];
        }

        return view('pages.dashboard.index', [
            'allWards' => $allWards,
            'displayWards' => $displayWards,
            'selectedLayanan' => $selectedLayanan,
            'diets' => $diets,
            'totalOccupied' => $totalOccupied,
            'totalVacant' => $totalVacant,
            'totalWithDiet' => $totalWithDiet,
            'totalPendingDiet' => $totalPendingDiet,
        ]);
    }

    /**
     * Halaman Tampilan Bangsal Spesifik untuk Perawat
     */
    public function ward(string $layananId)
    {
        $wardData = $this->ranapService->getWardData($layananId);

        $regIds = [];
        foreach ($wardData['beds'] as $bed) {
            if ($bed['StatusBed'] == 1 && !empty($bed['RegID'])) {
                $regIds[] = $bed['RegID'];
            }
        }

        $diets = diet::whereIn('regID', $regIds)
            ->where('isPulang', 0)
            ->get()
            ->keyBy('regID');

        return view('pages.ward', [
            'ward' => $wardData,
            'diets' => $diets,
        ]);
    }

    // Shortcut routes per bangsal agar link lama tetap bekerja 100%
    public function krisan() { return $this->ward('RI002'); }
    public function lili() { return $this->ward('RI003'); }
    public function matahari() { return $this->ward('RI004'); }
    public function tulip() { return $this->ward('RI006'); }
    public function perinatal() { return $this->ward('RI008'); }
    public function isolasi() { return $this->ward('RI010'); }
    public function anyelir() { return $this->ward('RI001'); }
    public function teratai() { return $this->ward('RI005'); }
    public function hcu() { return $this->ward('RI007'); }
    public function intensif() { return $this->ward('RI016'); }

    /**
     * Arsip Pasien Pulang (Dengan filter tanggal & pagination)
     */
    public function pulang(?Request $request = null)
    {
        $request = $request ?: request();
        $tglAwal = $request->query('tgl_awal', now()->subDays(14)->format('Y-m-d'));
        $tglAkhir = $request->query('tgl_akhir', now()->format('Y-m-d'));
        $search = trim($request->query('q', ''));

        $startDateTime = $tglAwal . ' 00:00:00';
        $endDateTime = $tglAkhir . ' 23:59:59';

        // 1. Base query data arsip pasien pulang (gabung dengan TA_REGISTRASI untuk akurasi tanggal masuk & keluar)
        $query = DB::table('diet-gizi as dg')
            ->leftJoin('TA_REGISTRASI as tr', 'dg.regID', '=', 'tr.FS_KD_REG')
            ->where('dg.isPulang', 1);

        if (!empty($tglAwal)) {
            $query->where('dg.updated_at', '>=', $startDateTime);
        }
        if (!empty($tglAkhir)) {
            $query->where('dg.updated_at', '<=', $endDateTime);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('dg.nama', 'like', "%{$search}%")
                  ->orWhere('dg.pasienID', 'like', "%{$search}%")
                  ->orWhere('dg.regID', 'like', "%{$search}%")
                  ->orWhere('dg.bed', 'like', "%{$search}%")
                  ->orWhere('dg.DPJP', 'like', "%{$search}%");
            });
        }

        // 2. Hitung statistik agregat hunian & porsi makan (Kaidah PGRS Kemenkes)
        $statsQuery = clone $query;
        $stats = $statsQuery->selectRaw("
            COUNT(*) as total_pasien,
            COALESCE(SUM(CASE 
                WHEN DATEDIFF(day, COALESCE(tr.FD_TGL_MASUK, CAST(dg.created_at AS date)), CASE WHEN tr.FD_TGL_KELUAR IS NOT NULL AND tr.FD_TGL_KELUAR != '3000-01-01' THEN tr.FD_TGL_KELUAR ELSE CAST(dg.updated_at AS date) END) <= 0 
                THEN 1 
                ELSE DATEDIFF(day, COALESCE(tr.FD_TGL_MASUK, CAST(dg.created_at AS date)), CASE WHEN tr.FD_TGL_KELUAR IS NOT NULL AND tr.FD_TGL_KELUAR != '3000-01-01' THEN tr.FD_TGL_KELUAR ELSE CAST(dg.updated_at AS date) END) 
            END), 0) as total_hari_rawat,
            SUM(CASE WHEN LOWER(CONCAT(dg.diet_pagi_konsistensi, ' ', dg.diet_siang_konsistensi, ' ', dg.diet_sore_konsistensi)) LIKE '%lunak%' OR LOWER(CONCAT(dg.diet_pagi_konsistensi, ' ', dg.diet_siang_konsistensi, ' ', dg.diet_sore_konsistensi)) LIKE '%bubur%' THEN 1 ELSE 0 END) as total_lunak,
            SUM(CASE WHEN (LOWER(CONCAT(dg.diet_pagi_konsistensi, ' ', dg.diet_siang_konsistensi, ' ', dg.diet_sore_konsistensi)) LIKE '%biasa%' OR LOWER(CONCAT(dg.diet_pagi_konsistensi, ' ', dg.diet_siang_konsistensi, ' ', dg.diet_sore_konsistensi)) LIKE '%nasi%') AND LOWER(CONCAT(dg.diet_pagi_konsistensi, ' ', dg.diet_siang_konsistensi, ' ', dg.diet_sore_konsistensi)) NOT LIKE '%lunak%' THEN 1 ELSE 0 END) as total_biasa
        ")->first();

        $totalPasien = (int)($stats->total_pasien ?? 0);
        $totalHariRawat = (int)($stats->total_hari_rawat ?? 0);
        $totalLunak = (int)($stats->total_lunak ?? 0);
        $totalBiasa = (int)($stats->total_biasa ?? 0);
        $totalKhusus = max(0, $totalPasien - $totalLunak - $totalBiasa);

        $hariPeriode = max(1, \Carbon\Carbon::parse($tglAwal)->diffInDays(\Carbon\Carbon::parse($tglAkhir)) + 1);
        $avLos = $totalPasien > 0 ? round($totalHariRawat / $totalPasien, 1) : 0;
        $dailyFeeding = round($totalHariRawat / $hariPeriode, 1);
        $totalPorsi = $totalHariRawat * 3;

        $giziMetrics = [
            'totalPasien' => $totalPasien,
            'totalHariRawat' => $totalHariRawat,
            'avLos' => $avLos,
            'totalPorsi' => $totalPorsi,
            'porsiPagi' => $totalHariRawat,
            'porsiSiang' => $totalHariRawat,
            'porsiSore' => $totalHariRawat,
            'hariPeriode' => $hariPeriode,
            'dailyFeeding' => $dailyFeeding,
            'totalLunak' => $totalLunak,
            'totalBiasa' => $totalBiasa,
            'totalKhusus' => $totalKhusus,
            'persenLunak' => $totalPasien > 0 ? round(($totalLunak / $totalPasien) * 100, 1) : 0,
            'persenBiasa' => $totalPasien > 0 ? round(($totalBiasa / $totalPasien) * 100, 1) : 0,
            'persenKhusus' => $totalPasien > 0 ? round(($totalKhusus / $totalPasien) * 100, 1) : 0,
        ];

        // 3. Ambil data baris tabel terpaginasi (dengan kalkulasi LOS per pasien)
        $getval = $query->select([
            'dg.id', 'dg.regID', 'dg.nama', 'dg.bed', 'dg.pasienID', 'dg.DPJP',
            'dg.diet_pagi', 'dg.diet_pagi_konsistensi',
            'dg.diet_siang', 'dg.diet_siang_konsistensi',
            'dg.diet_sore', 'dg.diet_sore_konsistensi',
            'dg.created_at', 'dg.updated_at',
            'tr.FD_TGL_MASUK', 'tr.FD_TGL_KELUAR'
        ])
        ->selectRaw("
            COALESCE(tr.FD_TGL_MASUK, CAST(dg.created_at AS date)) as tgl_masuk,
            CASE WHEN tr.FD_TGL_KELUAR IS NOT NULL AND tr.FD_TGL_KELUAR != '3000-01-01' THEN tr.FD_TGL_KELUAR ELSE CAST(dg.updated_at AS date) END as tgl_keluar,
            CASE 
                WHEN DATEDIFF(day, COALESCE(tr.FD_TGL_MASUK, CAST(dg.created_at AS date)), CASE WHEN tr.FD_TGL_KELUAR IS NOT NULL AND tr.FD_TGL_KELUAR != '3000-01-01' THEN tr.FD_TGL_KELUAR ELSE CAST(dg.updated_at AS date) END) <= 0 
                THEN 1 
                ELSE DATEDIFF(day, COALESCE(tr.FD_TGL_MASUK, CAST(dg.created_at AS date)), CASE WHEN tr.FD_TGL_KELUAR IS NOT NULL AND tr.FD_TGL_KELUAR != '3000-01-01' THEN tr.FD_TGL_KELUAR ELSE CAST(dg.updated_at AS date) END) 
            END as los
        ")
        ->orderBy('dg.updated_at', 'desc')
        ->paginate(15)
        ->withQueryString();

        return view('pages.dashboard.rekap-pulang', [
            'getval' => $getval,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'search' => $search,
            'metrics' => $giziMetrics,
        ]);
    }

    public function getLabel()
    {
        return redirect()->back();
    }

    public function cetakPagi($id)
    {
        $getval = DB::table('diet-gizi')->where('id', $id)->orWhere('regID', $id)->get();
        return view('pages.dashboard.cetakPagi', ['val' => $getval]);
    }

    public function cetakSiang($id)
    {
        $getval = DB::table('diet-gizi')->where('id', $id)->orWhere('regID', $id)->get();
        return view('pages.dashboard.cetakSiang', ['val' => $getval]);
    }

    public function cetakSore($id)
    {
        $getval = DB::table('diet-gizi')->where('id', $id)->orWhere('regID', $id)->get();
        return view('pages.dashboard.cetakSore', ['val' => $getval]);
    }
}
