<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Tiket Diet</title>
    <style>
        /* Pengaturan Layout Khusus Cetak Printer POS Thermal */
        @page {
            size: auto;
            margin: 0mm; /* Menghilangkan header/footer bawaan browser seperti tanggal/URL */
        }
        
        body {
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        .struk-gizi {
            width: 280px; /* Lebar standar area cetak printer thermal */
            padding: 6mm 4mm 5mm 4mm; /* Padding ideal agar tidak terpotong margin fisik printer */
            font-family: 'Courier New', Courier, monospace; /* Font murni kasir/struk */
            font-size: 12px;
            color: #000;
            line-height: 1.4;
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
            margin-bottom: 8px;
        }

        .header .title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header .sub-title {
            font-size: 10px;
            font-weight: bold;
        }

        .header .alamat {
            font-size: 9px;
            color: #333;
        }

        .garis-putus {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        /* Menggunakan tabel agar susunan titik dua (:) sejajar rapi */
        .tabel-pasien {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }

        .tabel-pasien td {
            padding: 3px 0;
            vertical-align: top;
        }

        .waktu-diet {
            display: inline-block;
            background-color: #000;
            color: #fff;
            font-weight: bold;
            padding: 2px 6px;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 11px;
        }
    </style>
</head>
<body>

    @foreach ($val as $item)
        <div class="struk-gizi">
            <div class="header">
                <span class="title">Instalasi Gizi</span><br>
                <span class="sub-title">Rumah Sakit Nur Rohmah</span><br>
                <span class="alamat">Jl. Jogja-Wonosari Km. 7, Playen, Gunungkidul</span>
            </div>
            
            <div class="garis-putus"></div>
            
            <table class="tabel-pasien">
                <tr>
                    <td style="width: 25%;">RUANG</td>
                    <td style="width: 5%;">:</td>
                    <td style="font-weight: bold;">{{ $item['bed'] }}</td>
                </tr>
                <tr>
                    <td>NAMA</td>
                    <td>:</td>
                    <td style="font-weight: bold;">{{ strtoupper($item['nama']) }}</td>
                </tr>
                <tr>
                    <td>NO. RM</td>
                    <td>:</td>
                    <td>{{ substr($item['pasienID'], -6) }}</td>
                </tr>
                <tr>
                    <td>REG ID</td>
                    <td>:</td>
                    <td>{{ $item['regID'] }}</td>
                </tr>
                <tr>
                    <td>DPJP</td>
                    <td>:</td>
                    <td style="font-size: 11px;">{{ $item['DPJP'] ?: '-' }}</td>
                </tr>
                <tr>
                    <td>WAKTU</td>
                    <td>:</td>
                    <td>
                        <span class="waktu-diet">
                            {{ $item['waktu'] }}
                        </span>
                    </td>
                </tr>
            </table>
            
            <div class="garis-putus"></div>
            
            <div style="padding: 4px 0;">
                <div style="font-weight: bold; font-size: 13px;">
                    DIET: {{ $item['jenis'] }}
                </div>
                <div style="margin-top: 4px;">
                    KONSISTENSI: {{ $item['konsistensi'] ?: '-' }}
                </div>
            </div>
            
            <div class="garis-putus"></div>
            
            <div class="footer">
                "Semoga Lekas Sembuh"<br>
                <span style="font-size: 9px; font-style: normal; color: #555;"></span>
            </div>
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