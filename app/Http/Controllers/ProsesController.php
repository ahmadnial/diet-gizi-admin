<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\diet;
use App\Models\updateDiet;
use App\Models\isPulang;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Auth\Events\Validated;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ProsesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function addDiet(Request $request)
    {
        $request->validate([
            'regID' => 'required',
            'bed' => 'required',
            'nama' => 'required',
            'pasienID' => 'required',
            'DPJP' => 'required',
        ]);

        $data = diet::updateOrCreate(
            ['regID' => $request->regID],
            [
                'bed' => $request->bed,
                'nama' => $request->nama,
                'pasienID' => $request->pasienID,
                'DPJP' => $request->DPJP,
                'diet_pagi' => $request->diet_pagi ?? '',
                'diet_pagi_konsistensi' => $request->diet_pagi_konsistensi ?? '',
                'diet_siang' => $request->diet_siang ?? '',
                'diet_siang_konsistensi' => $request->diet_siang_konsistensi ?? '',
                'diet_sore' => $request->diet_sore ?? '',
                'diet_sore_konsistensi' => $request->diet_sore_konsistensi ?? '',
                'isPulang' => 0,
            ]
        );

        if ($data) {
            toast('Order Diet Berhasil Disimpan', 'success')->autoClose(5000);
            return back();
        } else {
            toast('Gagal Menyimpan Order Diet!', 'error')->autoClose(5000);
            return back();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        diet::whereId($id)->first();
        return back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id = null)
    {
        $targetId = $id ?? $request->regID ?? $request->PasienID;

        $query = diet::where('regID', $targetId)
            ->orWhere('pasienID', $targetId);

        if (is_numeric($targetId)) {
            $query->orWhere('id', (int) $targetId);
        }

        $diet = $query->first();

        if ($diet) {
            $diet->update([
                'diet_pagi' => $request->diet_pagi ?? '',
                'diet_pagi_konsistensi' => $request->diet_pagi_konsistensi ?? '',
                'diet_siang' => $request->diet_siang ?? '',
                'diet_siang_konsistensi' => $request->diet_siang_konsistensi ?? '',
                'diet_sore' => $request->diet_sore ?? '',
                'diet_sore_konsistensi' => $request->diet_sore_konsistensi ?? '',
                'bed' => $request->bed ?? $diet->bed,
            ]);

            toast('Data Diet Berhasil Diperbarui', 'success')->autoClose(5000);
            return back();
        }

        toast('Data Diet Tidak Ditemukan!', 'error')->autoClose(5000);
        return back();
    }

    public function pulang(Request $request, $regID)
    {
        // dd($request);
        $data3 = isPulang::where('regID', $regID)->update([
            'isPulang' => $request->isPulang,
        ]);

        if ($data3) {
            toast('Berhasil! Pasien Bali Muleh', 'success')->autoClose(5000);
            return back();
        } else {
            toast('Gagal Tersimpan!', 'error')->autoClose(5000);
            return back();
        }
    }

    public function cetakSemuaDiet($regID)
    {
        // Ambil data gizi spesifik kunjungan pasien
        $diet = diet::where('regID', $regID)->firstOrFail();

        $tiketCetak = [];

        // Cek jika diet pagi diisi
        if (!empty($diet->diet_pagi)) {
            $tiketCetak[] = [
                'bed' => $diet->bed,
                'nama' => $diet->nama,
                'pasienID' => $diet->pasienID,
                'regID' => $diet->regID,
                'DPJP' => $diet->DPJP,
                'waktu' => 'PAGI',
                'jenis' => $diet->diet_pagi,
                'konsistensi' => $diet->diet_pagi_konsistensi,
            ];
        }

        // Cek jika diet siang diisi
        if (!empty($diet->diet_siang)) {
            $tiketCetak[] = [
                'bed' => $diet->bed,
                'nama' => $diet->nama,
                'pasienID' => $diet->pasienID,
                'regID' => $diet->regID,
                'DPJP' => $diet->DPJP,
                'waktu' => 'SIANG',
                'jenis' => $diet->diet_siang,
                'konsistensi' => $diet->diet_siang_konsistensi,
            ];
        }

        // Cek jika diet sore diisi
        if (!empty($diet->diet_sore)) {
            $tiketCetak[] = [
                'bed' => $diet->bed,
                'nama' => $diet->nama,
                'pasienID' => $diet->pasienID,
                'regID' => $diet->regID,
                'DPJP' => $diet->DPJP,
                'waktu' => 'SORE/MALAM',
                'jenis' => $diet->diet_sore,
                'konsistensi' => $diet->diet_sore_konsistensi,
            ];
        }

        // Kirim $tiketCetak sebagai variabel 'val' agar klop dengan @foreach ($val as $item) di Blade kamu
        return view('pages.diet.cetak_tiket', ['val' => $tiketCetak]);
    }
}
