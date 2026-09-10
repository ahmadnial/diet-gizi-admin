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
                <form action="{{ url('/rekap-pulang') }}" method="GET" class="form-inline" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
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
                        <button type="submit" class="btn btn-sm btn-primary" style="border-radius: 6px; font-weight: 600;">
                            <i class="fa fa-filter"></i> Filter
                        </button>
                        <a href="{{ url('/rekap-pulang') }}" class="btn btn-sm btn-default" style="border-radius: 6px;">
                            <i class="fa fa-undo"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabel Data Arsip -->
            <div class="box-body" style="padding: 15px 20px;">
                <div class="table-responsive">
                    <table class="table table-hover table-striped" style="border-collapse: collapse; margin-bottom: 12px;">
                        <thead style="background: #0f766e; color: #ffffff;">
                            <tr>
                                <th style="width: 4%; text-align: center;">No</th>
                                <th style="width: 12%;">Bed Terakhir</th>
                                <th style="width: 20%;">Nama Pasien</th>
                                <th style="width: 11%;">No. RM</th>
                                <th style="width: 12%;">Reg ID</th>
                                <th style="width: 18%;">DPJP</th>
                                <th style="width: 8%; text-align: center;">Diet Terisi</th>
                                <th style="width: 15%; text-align: center;">Waktu Keluar / Pulang</th>
                                <th style="width: 10%; text-align: center;">Aksi</th>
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
                                    <td colspan="9" class="text-center text-muted" style="padding: 30px;">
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
@endsection