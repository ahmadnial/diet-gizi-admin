<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Tiket Diet</title>
    <style>
        /* Pengaturan Layout Khusus Cetak Printer POS Thermal - versi hemat kertas */
        @page {
            size: auto;
            margin: 0mm; /* Menghilangkan header/footer bawaan browser seperti tanggal/URL */
        }

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        .struk-gizi {
            width: 280px; /* Lebar standar area cetak printer thermal 80mm */
            padding: 3mm 4mm 2mm 4mm; /* Padding dipangkas agar kertas yang tertarik lebih sedikit */
            font-family: 'Courier New', Courier, monospace; /* Font murni kasir/struk, aman untuk printer thermal */
            font-size: 12px;
            font-weight: bold; /* Bold total agar hasil cetak thermal tegas & tidak pudar */
            color: #000;
            line-height: 1.25; /* Dirapatkan agar tidak boros tinggi kertas */
            background: #fff;
            /* Memotong menjadi lembaran struk terpisah jika ada lebih dari 1 orderan */
            page-break-after: always;
            box-sizing: border-box;
        }

        /* Batalkan pemotongan kertas hanya pada lembar struk terakhir */
        .struk-gizi:last-child {
            page-break-after: avoid;
        }

        .header {
            text-align: center;
            margin-bottom: 3px;
        }

        .header .title {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .header .sub-title {
            font-size: 11px;
            font-weight: bold;
        }

        .header .alamat {
            font-size: 9px;
            font-weight: normal;
            color: #000; /* Hindari warna abu-abu, printer thermal hanya tegas di warna hitam pekat */
        }

        .garis-putus {
            border-top: 1.5px dashed #000;
            margin: 3px 0;
        }

        /* Menggunakan tabel agar susunan titik dua (:) sejajar rapi */
        .tabel-pasien {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .tabel-pasien td {
            padding: 1px 0;
            vertical-align: top;
            font-size: 12px;
            line-height: 1.25;
        }

        .tabel-pasien td.label {
            width: 35%;
            white-space: nowrap;
        }

        .tabel-pasien td.titik-dua {
            width: 4%;
        }

        .blok-diet {
            text-align: center;
            padding: 2px 0;
        }

        .blok-diet .label-diet {
            font-size: 10px;
            letter-spacing: 0.5px;
        }

        .blok-diet .nilai-diet {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 1px;
        }

        .catatan-penting {
            border: 1.5px dashed #000;
            padding: 3px 3px;
            text-align: center;
            font-size: 9.5px;
            font-weight: bold;
            margin-top: 4px;
            line-height: 1.2;
        }

        .footer {
            text-align: center;
            margin-top: 3px;
            font-size: 10px;
        }
    </style>
</head>
<body>

    @foreach ($val as $item)
        @php
            $tglLahirCetak = '-';
            if (!empty($item['tglLahir']) && !in_array(substr($item['tglLahir'], 0, 10), ['0001-01-01', '3000-01-01', '1900-01-01'])) {
                try {
                    $tglLahirCetak = \Carbon\Carbon::parse($item['tglLahir'])->format('d-m-Y');
                } catch (\Exception $e) {
                    $tglLahirCetak = $item['tglLahir'];
                }
            }
        @endphp
        <div class="struk-gizi">
            <div class="header">
                <span class="title">Instalasi Gizi</span><br>
                <span class="sub-title">RS Nur Rohmah</span><br>
                <span class="alamat">Jl. Jogja-Wonosari Km. 7, Playen, Gunungkidul</span>
            </div>

            <div class="garis-putus"></div>

            <table class="tabel-pasien">
                <tr>
                    <td class="label">RUANG</td>
                    <td class="titik-dua">:</td>
                    <td>{{ $item['bed'] }}</td>
                </tr>
                <tr>
                    <td class="label">NAMA</td>
                    <td class="titik-dua">:</td>
                    <td>{{ strtoupper($item['nama']) }}</td>
                </tr>
                <tr>
                    <td class="label">NO. RM</td>
                    <td class="titik-dua">:</td>
                    <td>{{ substr($item['pasienID'], -6) }}</td>
                </tr>
                <tr>
                    <td class="label">TGL. LAHIR</td>
                    <td class="titik-dua">:</td>
                    <td>{{ $tglLahirCetak }}</td>
                </tr>
                <tr>
                    <td class="label">WAKTU</td>
                    <td class="titik-dua">:</td>
                    <td><span style="background: #000; color: #fff; padding: 1px 6px; font-weight: bold; border-radius: 2px;">{{ $item['waktu'] ?? '-' }}</span></td>
                </tr>
            </table>

            <div class="garis-putus"></div>

            <div class="blok-diet">
                <div class="label-diet">JENIS DIET</div>
                <div class="nilai-diet">{{ $item['jenis'] }}</div>
                @if(!empty($item['konsistensi']))
                    <div class="label-diet">KONSISTENSI: {{ strtoupper($item['konsistensi']) }}</div>
                @endif
            </div>

            <div class="catatan-penting">
                Sebaiknya makanan dikonsumsi <br>
                maksimal 1 Jam Setelah disajkian.
            </div>

            <div class="footer">"Semoga Lekas Sembuh"</div>
        </div>
    @endforeach

    <script type="text/javascript">
        window.onload = function() {
            window.print();
            // Otomatis menutup tab setelah 1 detik (opsional)
            setTimeout(function() { window.close(); }, 1000);
        }
    </script>
</body>
</html>