@extends('pages.master')

@section('konten')
<div class="row">
    <div class="col-xs-12">
        <div class="box box-solid" style="border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            <!-- Box Header -->
            <div class="box-header with-border" style="padding: 16px 20px; background: #fafafa; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <div class="pull-left">
                    <h3 class="box-title" style="font-weight: 800; font-size: 16px; color: #1e293b;">
                        <i class="fa fa-history text-yellow"></i> Arsip Riwayat Diet Pasien Pulang
                    </h3>
                </div>
                <div class="pull-right">
                    <span class="badge bg-green" style="font-size: 12px; padding: 5px 12px; border-radius: 12px;">
                        Total Ditemukan: {{ $getval->total() }} Pasien
                    </span>
                </div>
            </div>

            <!-- Filter Tanggal & Pencarian Cepat -->
            <div class="box-body" style="padding: 16px 20px 8px 20px; background: #ffffff; border-bottom: 1px solid #f1f5f9;">
                <form id="formFilterPulang" action="{{ url('/rekap-pulang') }}" method="GET" class="form-inline" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-size: 12px; font-weight: 600; color: #64748b; margin-right: 5px;">Dari Tanggal:</label>
                        <input type="date" name="tgl_awal" class="form-control input-sm" value="{{ $tglAwal }}" style="border-radius: 6px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-size: 12px; font-weight: 600; color: #64748b; margin-right: 5px;">Sampai Tanggal:</label>
                        <input type="date" name="tgl_akhir" class="form-control input-sm" value="{{ $tglAkhir }}" style="border-radius: 6px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                        <input type="text" name="q" class="form-control input-sm" placeholder="Cari Nama Pasien / No. RM / RegID / Bed..." 
                               value="{{ $search }}" style="width: 100%; border-radius: 6px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <button type="submit" id="btnFilterPulang" class="btn btn-sm btn-primary" style="border-radius: 6px; font-weight: 600;">
                            <i class="fa fa-filter"></i> Filter
                        </button>
                        <a href="{{ url('/rekap-pulang') }}" id="btnResetPulang" class="btn btn-sm btn-default" style="border-radius: 6px;">
                            <i class="fa fa-undo"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Kartu Statistik Indikator Hunian & Diet Gizi (Standar PGRS Kemenkes) -->
            <div class="box-body" style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                    <div style="font-size: 13px; font-weight: 700; color: #1e293b;">
                        <i class="fa fa-line-chart" style="color: #0d9488;"></i> Indikator Pelayanan & Beban Diet Gizi
                        <span style="font-size: 11px; font-weight: normal; color: #64748b; margin-left: 6px;">
                            (Standar Permenkes No. 78/2013 &bull; Periode: {{ \Carbon\Carbon::parse($tglAwal)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tglAkhir)->format('d M Y') }})
                        </span>
                    </div>
                    <div style="font-size: 11.5px; color: #64748b;">
                        Durasi Periode: <b>{{ $metrics['hariPeriode'] }} Hari Kalender</b>
                    </div>
                </div>

                <div class="row" style="margin-left: -6px; margin-right: -6px;">
                    <!-- Kartu 1: Akumulasi Hari Rawat -->
                    <div class="col-md-3 col-sm-6" style="padding: 6px;">
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 8px; background: #ccfbf1; color: #0f766e; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                                <i class="fa fa-bed"></i>
                            </div>
                            <div style="overflow: hidden;">
                                <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Hari Rawat (HP)</div>
                                <div style="font-size: 20px; font-weight: 800; color: #0f766e; line-height: 1.2;">
                                    {{ number_format($metrics['totalHariRawat']) }} <small style="font-size: 12px; font-weight: 600; color: #64748b;">Hari</small>
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                    Total <b>{{ number_format($metrics['totalPasien']) }}</b> Pasien Pulang
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 2: Indikator AvLOS & Sensus Harian -->
                    <div class="col-md-3 col-sm-6" style="padding: 6px;">
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 8px; background: #dbeafe; color: #1d4ed8; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                                <i class="fa fa-calendar-check-o"></i>
                            </div>
                            <div style="overflow: hidden;">
                                <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Rerata Rawat (AvLOS)</div>
                                <div style="font-size: 20px; font-weight: 800; color: #1d4ed8; line-height: 1.2;">
                                    {{ $metrics['avLos'] }} <small style="font-size: 12px; font-weight: 600; color: #64748b;">Hari/Pasien</small>
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                    Rata-rata <b>{{ $metrics['dailyFeeding'] }}</b> Pasien/Hari
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 3: Estimasi Porsi Makan PGRS -->
                    <div class="col-md-3 col-sm-6" style="padding: 6px;">
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 8px; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                                <i class="fa fa-cutlery"></i>
                            </div>
                            <div style="overflow: hidden;">
                                <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Estimasi Porsi Makan</div>
                                <div style="font-size: 20px; font-weight: 800; color: #15803d; line-height: 1.2;">
                                    {{ number_format($metrics['totalPorsi']) }} <small style="font-size: 12px; font-weight: 600; color: #64748b;">Porsi (3x)</small>
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                    P: {{ number_format($metrics['porsiPagi']) }} | S: {{ number_format($metrics['porsiSiang']) }} | M: {{ number_format($metrics['porsiSore']) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 4: Proporsi Konsistensi Makanan -->
                    <div class="col-md-3 col-sm-6" style="padding: 6px;">
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 8px; background: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                                <i class="fa fa-pie-chart"></i>
                            </div>
                            <div style="overflow: hidden;">
                                <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Konsistensi Diet</div>
                                <div style="font-size: 20px; font-weight: 800; color: #b45309; line-height: 1.2;">
                                    {{ $metrics['persenLunak'] }}% <small style="font-size: 12px; font-weight: 600; color: #64748b;">Lunak</small>
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                    Biasa: <b>{{ $metrics['persenBiasa'] }}%</b> | Khusus: <b>{{ $metrics['persenKhusus'] }}%</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Arsip -->
            <div class="box-body" style="padding: 15px 20px;">
                <div class="table-responsive">
                    <table class="table table-hover table-striped" style="border-collapse: collapse; margin-bottom: 12px;">
                        <thead style="background: #0f766e; color: #ffffff;">
                            <tr>
                                <th style="width: 3%; text-align: center;">No</th>
                                <th style="width: 10%;">Bed Terakhir</th>
                                <th style="width: 18%;">Nama Pasien</th>
                                <th style="width: 10%;">No. RM</th>
                                <th style="width: 11%;">Reg ID</th>
                                <th style="width: 15%;">DPJP</th>
                                <th style="width: 9%; text-align: center;">Lama Rawat (LOS)</th>
                                <th style="width: 7%; text-align: center;">Diet Terisi</th>
                                <th style="width: 11%; text-align: center;">Waktu Keluar</th>
                                <th style="width: 6%; text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($getval as $item)
                                <tr>
                                    <td class="text-center" style="font-weight: 600;">
                                        {{ ($getval->currentPage() - 1) * $getval->perPage() + $loop->iteration }}
                                    </td>
                                    <td>
                                        <span class="label label-default" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
                                            {{ $item->bed }}
                                        </span>
                                    </td>
                                    <td><b>{{ strtoupper($item->nama) }}</b></td>
                                    <td>{{ $item->pasienID }}</td>
                                    <td><span class="text-danger font-monospace" style="font-weight: 700;">{{ $item->regID ?: '-' }}</span></td>
                                    <td style="font-size: 11.5px; color: #2563eb;">{{ $item->DPJP ?: '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">
                                            {{ $item->los }} Hari
                                        </span>
                                        <div style="font-size: 10px; color: #94a3b8; margin-top: 2px;">
                                            {{ $item->tgl_masuk ? \Carbon\Carbon::parse($item->tgl_masuk)->format('d/m') : '-' }} s/d {{ $item->tgl_keluar ? \Carbon\Carbon::parse($item->tgl_keluar)->format('d/m') : '-' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="meal-pill {{ !empty($item->diet_pagi) ? 'active' : '' }}" title="Pagi: {{ $item->diet_pagi ?: '-' }}">P</span>
                                        <span class="meal-pill {{ !empty($item->diet_siang) ? 'active' : '' }}" title="Siang: {{ $item->diet_siang ?: '-' }}">S</span>
                                        <span class="meal-pill {{ !empty($item->diet_sore) ? 'active' : '' }}" title="Sore: {{ $item->diet_sore ?: '-' }}">M</span>
                                    </td>
                                    <td class="text-center text-muted" style="font-size: 11.5px;">
                                        {{ $item->updated_at ? \Carbon\Carbon::parse($item->updated_at)->format('d-m-Y H:i') : '-' }}
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-info btn-xs" data-toggle="modal" 
                                                data-target="#modalView{{ $item->id }}" title="Lihat Riwayat Diet">
                                            <i class="fa fa-folder-open"></i> Detail
                                        </button>
                                        @if (!empty($item->regID))
                                            <a href="{{ url('/cetak-semua-diet', $item->regID) }}" target="_blank" 
                                                class="btn btn-default btn-xs" title="Cetak Ulang E-Tiket Thermal">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <!-- MODAL DETAIL RIWAYAT DIET -->
                                <div class="modal fade" id="modalView{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content" style="border-radius: 10px; overflow: hidden;">
                                            <div class="modal-header bg-yellow" style="color: #ffffff;">
                                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                <h4 class="modal-title"><i class="fa fa-file-text-o"></i> Riwayat Order Diet Pasien (Arsip)</h4>
                                            </div>
                                            <div class="modal-body">
                                                <div class="well well-sm" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                                                    <div>Nama: <b>{{ strtoupper($item->nama) }}</b> (RM: {{ $item->pasienID }})</div>
                                                    <div>RegID: <b class="text-danger">{{ $item->regID }}</b> | Bed Terakhir: <b>{{ $item->bed }}</b></div>
                                                    <div>DPJP: <b>{{ $item->DPJP }}</b></div>
                                                    <div style="margin-top: 4px; padding-top: 4px; border-top: 1px dashed #cbd5e1;">
                                                        Lama Rawat (LOS): <b style="color: #0369a1;">{{ $item->los }} Hari</b>
                                                        <span class="text-muted" style="font-size: 11px;">
                                                            (Masuk: {{ $item->tgl_masuk ? \Carbon\Carbon::parse($item->tgl_masuk)->format('d-m-Y') : '-' }} &bull; Keluar: {{ $item->tgl_keluar ? \Carbon\Carbon::parse($item->tgl_keluar)->format('d-m-Y') : '-' }})
                                                        </span>
                                                    </div>
                                                    <div>Waktu Checkout: <b>{{ $item->updated_at ? \Carbon\Carbon::parse($item->updated_at)->format('d-m-Y H:i') : '-' }}</b></div>
                                                </div>

                                                <div class="form-group">
                                                    <label><i class="fa fa-coffee text-warning"></i> Diet Pagi:</label>
                                                    <p class="form-control-static" style="background: #f1f5f9; padding: 6px 12px; border-radius: 6px;">
                                                        {{ $item->diet_pagi ?: '(Tidak diisi)' }} 
                                                        @if($item->diet_pagi_konsistensi) — <i>({{ $item->diet_pagi_konsistensi }})</i> @endif
                                                    </p>
                                                </div>

                                                <div class="form-group">
                                                    <label><i class="fa fa-cutlery text-primary"></i> Diet Siang:</label>
                                                    <p class="form-control-static" style="background: #f1f5f9; padding: 6px 12px; border-radius: 6px;">
                                                        {{ $item->diet_siang ?: '(Tidak diisi)' }}
                                                        @if($item->diet_siang_konsistensi) — <i>({{ $item->diet_siang_konsistensi }})</i> @endif
                                                    </p>
                                                </div>

                                                <div class="form-group">
                                                    <label><i class="fa fa-moon-o text-purple"></i> Diet Sore / Malam:</label>
                                                    <p class="form-control-static" style="background: #f1f5f9; padding: 6px 12px; border-radius: 6px;">
                                                        {{ $item->diet_sore ?: '(Tidak diisi)' }}
                                                        @if($item->diet_sore_konsistensi) — <i>({{ $item->diet_sore_konsistensi }})</i> @endif
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                                                @if(!empty($item->regID))
                                                    <a href="{{ url('/cetak-semua-diet', $item->regID) }}" target="_blank" class="btn btn-primary">
                                                        <i class="fa fa-print"></i> Cetak E-Tiket
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted" style="padding: 30px;">
                                        <i class="fa fa-info-circle fa-2x"></i>
                                        <p style="margin-top: 8px;">Tidak ada riwayat pasien pulang pada rentang tanggal atau kata kunci yang dipilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Pagination -->
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-top: 10px;">
                    <div style="font-size: 12px; color: #64748b;">
                        Menampilkan <b>{{ $getval->firstItem() ?: 0 }}</b> sampai <b>{{ $getval->lastItem() ?: 0 }}</b> dari <b>{{ $getval->total() }}</b> pasien
                    </div>
                    <div>
                        {{ $getval->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var formFilter = document.getElementById('formFilterPulang');
    var btnFilter = document.getElementById('btnFilterPulang');
    var btnReset = document.getElementById('btnResetPulang');

    if (formFilter) {
        formFilter.addEventListener('submit', function() {
            if (btnFilter) {
                btnFilter.classList.add('btn-loading');
                btnFilter.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
            }
            if (typeof window.showLoading === 'function') {
                window.showLoading('Menerapkan Filter Data...', 'Menghitung ulang data hunian & porsi makan sesuai periode.');
            }
        });
    }

    if (btnReset) {
        btnReset.addEventListener('click', function() {
            if (typeof window.showLoading === 'function') {
                window.showLoading('Mereset Filter...', 'Memuat kembali data arsip 14 hari terakhir.');
            }
        });
    }

    // Indikator loading saat klik link pagination
    var paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if (typeof window.showLoading === 'function') {
                window.showLoading('Memuat Halaman...', 'Mengambil data arsip halaman berikutnya.');
            }
        });
    });
});
</script>
@endsection