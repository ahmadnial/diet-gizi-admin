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

        $query = diet::where('isPulang', 1);

        if (!empty($tglAwal)) {
            $query->whereDate('updated_at', '>=', $tglAwal);
        }
        if (!empty($tglAkhir)) {
            $query->whereDate('updated_at', '<=', $tglAkhir);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('pasienID', 'like', "%{$search}%")
                  ->orWhere('regID', 'like', "%{$search}%")
                  ->orWhere('bed', 'like', "%{$search}%")
                  ->orWhere('DPJP', 'like', "%{$search}%");
            });
        }

        $getval = $query->orderBy('updated_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('pages.dashboard.rekap-pulang', [
            'getval' => $getval,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'search' => $search,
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
