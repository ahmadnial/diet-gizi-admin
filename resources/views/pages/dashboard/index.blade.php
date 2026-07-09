@extends('pages.master')

@section('konten')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-warning">
                <div class="box-header">
                    <h3 class="box-title">List Order Diet Bangsal</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table id="table1" class="table table-bordered table-hover">
                        <thead class="bg-purple">
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>BED</th>
                                <th>Nama Pasien</th>
                                <th>Pasien ID (RM)</th>
                                <th>Reg ID</th>
                                <th>DPJP</th>
                                <th class="text-center">Status Gizi</th>
                                <th style="width: 12%" class="text-center">Action Button</th>
                            </tr>
                        </thead>
                        @php $no = 1; @endphp
                        <tbody>
                            @foreach ($getval as $item)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td><span class="label label-warning">{{ $item['bed'] }}</span></td>
                                    <td><b>{{ strtoupper($item['nama']) }}</b></td>
                                    <td>{{ $item['pasienID'] }}</td>
                                    <td><span class="text-danger"><b>{{ $item['regID'] }}</b></span></td>
                                    <td>{{ $item['DPJP'] }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ !empty($item['diet_pagi']) ? 'bg-green' : 'bg-gray' }}"
                                            title="Diet Pagi">P</span>
                                        <span class="badge {{ !empty($item['diet_siang']) ? 'bg-green' : 'bg-gray' }}"
                                            title="Diet Siang">S</span>
                                        <span class="badge {{ !empty($item['diet_sore']) ? 'bg-green' : 'bg-gray' }}"
                                            title="Diet Sore">M</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                            data-target="#modalViewEdit{{ $item['regID'] }}" data-bs-toggle="modal"
                                            data-bs-target="#modalViewEdit{{ $item['regID'] }}" title="Lihat Diet">
                                            <i class="fa fa-folder-open"></i>
                                        </button>

                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                            data-target="#isPulang{{ $item['regID'] }}" data-bs-toggle="modal"
                                            data-bs-target="#isPulang{{ $item['regID'] }}" title="Pasien Pulang">
                                            <i class="fa fa-car"></i>
                                        </button>
                                    </td>
                                </tr>

                                {{-- MODAL: VIEW DIET (BERBASIS REG ID) --}}
                                <div class="modal fade" id="modalViewEdit{{ $item['regID'] }}" tabindex="-1"
                                    role="dialog" aria-labelledby="modalViewEditLabel{{ $item['regID'] }}"
                                    aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <i class="fa fa-close"></i>
                                                </button>
                                                <h4 class="modal-title" id="modalViewEditLabel{{ $item['regID'] }}">View
                                                    Order Diet Bangsal</h4>
                                            </div>
                                            <div class="modal-body">
                                                <div class="well well-sm"
                                                    style="display: flex; justify-content: space-between; align-items: center; background-color: #fcf8e3; border-color: #fbeed5;">
                                                    <div>
                                                        Diet Pasien a.n: <b>{{ $item['nama'] }}</b> <br>
                                                        Ruang / BED: <b>{{ $item['bed'] }}</b>
                                                    </div>
                                                    <button type="button" class="btn btn-primary btn-md"
                                                        onclick="window.open('{{ url('/cetak-semua-diet', $item['regID']) }}', '_blank')">
                                                        <i class="fa fa-print"></i> Cetak Semua E-Tiket
                                                    </button>
                                                </div>

                                                <form>
                                                    <div class="panel panel-default"
                                                        style="border-left: 4px solid #00a65a;">
                                                        <div class="panel-body">
                                                            <label><i class="fa fa-coffee text-green"></i> Jenis Diet
                                                                Pagi</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ $item['diet_pagi'] ?: '(Belum diisi)' }}"
                                                                readonly style="margin-bottom: 10px;">
                                                            <label>Konsistensi Pagi</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ $item['diet_pagi_konsistensi'] ?: '-' }}"
                                                                readonly>
                                                        </div>
                                                    </div>

                                                    <div class="panel panel-default"
                                                        style="border-left: 4px solid #3c8dbc;">
                                                        <div class="panel-body">
                                                            <label><i class="fa fa-cutlery text-blue"></i> Jenis Diet
                                                                Siang</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ $item['diet_siang'] ?: '(Belum diisi)' }}"
                                                                readonly style="margin-bottom: 10px;">
                                                            <label>Konsistensi Siang</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ $item['diet_siang_konsistensi'] ?: '-' }}"
                                                                readonly>
                                                        </div>
                                                    </div>

                                                    <div class="panel panel-default"
                                                        style="border-left: 4px solid #605ca8;">
                                                        <div class="panel-body">
                                                            <label><i class="fa fa-moon-o text-purple"></i> Jenis Diet
                                                                Sore</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ $item['diet_sore'] ?: '(Belum diisi)' }}"
                                                                readonly style="margin-bottom: 10px;">
                                                            <label>Konsistensi Sore</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ $item['diet_sore_konsistensi'] ?: '-' }}"
                                                                readonly>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- MODAL: KONFIRMASI PULANG (BERBASIS REG ID) --}}
                                <div class="modal fade" id="isPulang{{ $item['regID'] }}" tabindex="-1" role="dialog"
                                    aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-red">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h4 class="modal-title">Konfirmasi Transaksi</h4>
                                            </div>
                                            <form action="{{ url('/isPulang', $item['regID']) }}" method="post">
                                                @csrf
                                                @method('POST')
                                                <div class="modal-body">
                                                    <h4>Yakin Pasien <b>{{ $item['nama'] }}</b> (Bed:
                                                        <b>{{ $item['bed'] }}</b>) Sudah Diizinkan Pulang?
                                                    </h4>
                                                    <p class="text-danger">*Data pemesanan gizi untuk nomor registrasi
                                                        kunjungan ini akan dihentikan setelah konfirmasi.</p>
                                                    <input type="hidden" name="isPulang" value="1">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success"><i
                                                            class="fa fa-check"></i> Yakin, Sudah Pulang</button>
                                                    <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endsection
