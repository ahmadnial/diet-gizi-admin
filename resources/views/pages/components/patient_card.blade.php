@php
    $isOccupied = ($bed['StatusBed'] == 1) && !empty($bed['RegID']);
    $regId = $bed['RegID'] ?? '';
    $diet = $isOccupied && !empty($regId) ? ($diets[$regId] ?? null) : null;
    $hasDiet = !empty($diet);
    
    // Format tanggal lahir & masuk
    $tglLahirStr = '-';
    if (!empty($bed['TglLahir']) && $bed['TglLahir'] !== '0001-01-01T00:00:00') {
        try {
            $tglLahirStr = \Carbon\Carbon::parse($bed['TglLahir'])->format('d-m-Y');
        } catch (\Exception $e) {
            $tglLahirStr = substr($bed['TglLahir'], 0, 10);
        }
    }
    
    $tglMasukStr = '-';
    if (!empty($bed['TglJamMasuk']) && $bed['TglJamMasuk'] !== '0001-01-01T00:00:00') {
        try {
            $tglMasukStr = \Carbon\Carbon::parse($bed['TglJamMasuk'])->format('d-m-Y H:i');
        } catch (\Exception $e) {
            $tglMasukStr = substr($bed['TglJamMasuk'], 0, 16);
        }
    }
@endphp

<div class="bed-card-wrapper">
    <div class="bed-card {{ $isOccupied ? 'is-occupied' : 'is-vacant' }}">
        <!-- Kolom Kiri: Status & Identitas Bed -->
        <div class="bed-card-left">
            <div class="bed-card-avatar">
                @if ($isOccupied)
                    <!-- SVG Pasien di Bed dengan Tiang Infus -->
                    <svg width="46" height="46" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Bed Frame -->
                        <rect x="4" y="26" width="36" height="12" rx="3" fill="#ffffff" fill-opacity="0.25"/>
                        <line x1="8" y1="38" x2="8" y2="44" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="36" y1="38" x2="36" y2="44" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                        <!-- Matras & Selimut -->
                        <path d="M7 29C7 26.7909 8.79086 25 11 25H33C35.2091 25 37 26.7909 37 29V32H7V29Z" fill="#ffffff"/>
                        <!-- Kepala & Bantal -->
                        <circle cx="15" cy="21" r="5" fill="#fde047"/>
                        <path d="M12 21C12 19.3431 13.3431 18 15 18C16.6569 18 18 19.3431 18 21" stroke="#475569" stroke-width="1.5" stroke-linecap="round"/>
                        <!-- Tiang Infus -->
                        <line x1="42" y1="6" x2="42" y2="42" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
                        <path d="M38 10C38 8.89543 38.8954 8 40 8H44C45.1046 8 46 8.89543 46 10V14C46 15.1046 45.1046 16 44 16H40C38.8954 16 38 15.1046 38 14V10Z" fill="#38bdf8"/>
                        <path d="M40 8V6H44V8" stroke="#ffffff" stroke-width="1.5"/>
                        <path d="M42 16V26C42 27 36 28 32 28" stroke="#ffffff" stroke-width="1" stroke-dasharray="2 2"/>
                    </svg>
                @else
                    <!-- SVG Bed Kosong -->
                    <svg width="42" height="42" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="6" y="24" width="36" height="12" rx="2" fill="#cbd5e1"/>
                        <line x1="10" y1="36" x2="10" y2="42" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="38" y1="36" x2="38" y2="42" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round"/>
                        <rect x="9" y="19" width="10" height="5" rx="2" fill="#94a3b8"/>
                        <!-- Tiang Infus Kosong -->
                        <line x1="4" y1="12" x2="4" y2="42" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                        <path d="M1 14C2 13 6 13 7 14" stroke="#cbd5e1" stroke-width="1.5"/>
                    </svg>
                @endif
            </div>

            <div class="bed-card-name" title="{{ $bed['BedName'] }}">
                {{ $bed['BedName'] }}
            </div>

            @if ($isOccupied)
                <div class="bed-card-los">
                    LOS : <b>{{ $bed['JmlHariRawat'] }}</b>
                </div>
            @else
                <div class="bed-card-vacant-badge">
                    KOSONG
                </div>
            @endif
        </div>

        <!-- Kolom Kanan: Detail Pasien & Interaksi Diet -->
        <div class="bed-card-right">
            @if ($isOccupied)
                <!-- Baris 1: Nama Pasien & RegID -->
                <div class="bed-header-row">
                    <div class="patient-name" title="{{ $bed['PasienName'] }}">
                        {{ strtoupper($bed['PasienName']) }}
                    </div>
                    <div class="patient-regid">
                        {{ $bed['RegID'] }}
                    </div>
                </div>

                <!-- Baris 2: No RM, Tanggal Lahir, Tipe Jaminan -->
                <div class="patient-meta-row">
                    <span class="patient-rm">RM: {{ substr($bed['PasienID'], -6) ?: $bed['PasienID'] }}</span>
                    <span class="meta-separator">•</span>
                    <span class="patient-dob">Tgl Lahir: {{ $tglLahirStr }}</span>
                    <div class="patient-insurance">
                        {{ $bed['TipeJaminanName'] ?: 'UMUM' }}
                    </div>
                </div>

                <!-- Baris 3: DPJP & Waktu Masuk -->
                <div class="patient-clinic-row">
                    <div class="patient-admit">
                        <i class="fa fa-calendar-check-o"></i> Tgl Masuk: {{ $tglMasukStr }}
                    </div>
                    <div class="patient-dpjp" title="{{ $bed['DokterName'] }}">
                        {{ $bed['DokterName'] ?: '-' }}
                    </div>
                </div>

                <!-- Baris 4: Action Hero Button (DIET & CETAK) -->
                <div class="bed-action-row">
                    <div class="action-buttons-group">
                        @if ($hasDiet)
                            <!-- Tombol Diet SUDAH Diisi (Hijau) -->
                            <button type="button" class="btn-diet-badge btn-diet-success" 
                                    data-toggle="modal" data-target="#modalDiet{{ $bed['RegID'] }}"
                                    title="Diet sudah diatur. Klik untuk melihat/mengubah.">
                                <i class="fa fa-check-circle"></i>
                                <span>Diet Aktif</span>
                            </button>

                            <!-- Mini badge waktu makan -->
                            <div class="meal-indicator-pills">
                                <span class="meal-pill {{ !empty($diet->diet_pagi) ? 'active' : '' }}" title="Pagi: {{ $diet->diet_pagi ?: '-' }}">P</span>
                                <span class="meal-pill {{ !empty($diet->diet_siang) ? 'active' : '' }}" title="Siang: {{ $diet->diet_siang ?: '-' }}">S</span>
                                <span class="meal-pill {{ !empty($diet->diet_sore) ? 'active' : '' }}" title="Sore: {{ $diet->diet_sore ?: '-' }}">M</span>
                            </div>

                            <!-- Tombol Cetak Cepat -->
                            <a href="{{ url('/cetak-semua-diet', $bed['RegID']) }}" target="_blank" 
                               class="btn-action-icon btn-print" title="Cetak Semua E-Tiket Diet Thermal (80mm)">
                                <i class="fa fa-print"></i>
                            </a>
                        @else
                            <!-- Tombol Diet BELUM Diisi (Oranye) -->
                            <button type="button" class="btn-diet-badge btn-diet-warning" 
                                    data-toggle="modal" data-target="#modalDiet{{ $bed['RegID'] }}"
                                    title="Belum ada order diet. Klik untuk input sekarang.">
                                <i class="fa fa-cutlery"></i>
                                <span>Order Diet</span>
                            </button>
                        @endif
                    </div>

                    <!-- Tombol Pasien Pulang Cepat -->
                    <button type="button" class="btn-action-icon btn-checkout" 
                            data-toggle="modal" data-target="#modalPulang{{ $bed['RegID'] }}" 
                            title="Konfirmasi Pasien Pulang">
                        <i class="fa fa-sign-out"></i>
                    </button>
                </div>
            @else
                <!-- State Bed Kosong -->
                <div class="vacant-body">
                    <div class="vacant-title">
                        <i class="fa fa-bed text-muted"></i> Bed Tersedia
                    </div>
                    <div class="vacant-desc">
                        Belum ada pasien terdaftar di bed ini pada sistem EMR.
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@if ($isOccupied)
    <!-- MODAL DIET (INPUT / VIEW / UPDATE) -->
    <div class="modal fade modal-diet-modern" id="modalDiet{{ $bed['RegID'] }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header {{ $hasDiet ? 'bg-header-success' : 'bg-header-warning' }}">
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">
                        <i class="fa {{ $hasDiet ? 'fa-pencil-square-o' : 'fa-plus-circle' }}"></i>
                        {{ $hasDiet ? 'Kelola / Edit Order Diet' : 'Input Order Diet Pasien' }}
                    </h4>
                </div>

                <form action="{{ $hasDiet ? url('/viewedit', $bed['RegID']) : url('/addDiet') }}" method="POST">
                    @csrf
                    @if ($hasDiet)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="regID" value="{{ $bed['RegID'] }}">
                    <input type="hidden" name="bed" value="{{ $bed['BedName'] }}">
                    <input type="hidden" name="nama" value="{{ $bed['PasienName'] }}">
                    <input type="hidden" name="pasienID" value="{{ $bed['PasienID'] }}">
                    <input type="hidden" name="DPJP" value="{{ $bed['DokterName'] }}">

                    <div class="modal-body">
                        <!-- Info Ringkas Pasien -->
                        <div class="patient-card-summary">
                            <div class="summary-left">
                                <div class="summary-name">{{ strtoupper($bed['PasienName']) }}</div>
                                <div class="summary-meta">
                                    <span>RM: {{ $bed['PasienID'] }}</span> | 
                                    <span>Reg: <b class="text-danger">{{ $bed['RegID'] }}</b></span> | 
                                    <span>Bed: <b>{{ $bed['BedName'] }}</b></span>
                                </div>
                                <div class="summary-dpjp">DPJP: {{ $bed['DokterName'] ?: '-' }}</div>
                            </div>
                            @if ($hasDiet)
                                <a href="{{ url('/cetak-semua-diet', $bed['RegID']) }}" target="_blank" class="btn btn-sm btn-primary btn-print-direct">
                                    <i class="fa fa-print"></i> Cetak E-Tiket
                                </a>
                            @endif
                        </div>

                        <!-- Form Input Diet: Pagi, Siang, Sore -->
                        <div class="meal-input-section meal-morning">
                            <div class="meal-input-header">
                                <i class="fa fa-coffee text-warning"></i> <b>DIET PAGI</b>
                            </div>
                            <div class="row">
                                <div class="col-xs-7">
                                    <input type="text" name="diet_pagi" class="form-control input-sm" 
                                           placeholder="Jenis diet (misal: RG, Rendah Kolesterol)"
                                           value="{{ $diet->diet_pagi ?? '' }}">
                                </div>
                                <div class="col-xs-5">
                                    <input type="text" name="diet_pagi_konsistensi" class="form-control input-sm" 
                                           placeholder="Konsistensi (Nasi/Bubur/Sonde)"
                                           value="{{ $diet->diet_pagi_konsistensi ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="meal-input-section meal-afternoon">
                            <div class="meal-input-header">
                                <i class="fa fa-cutlery text-primary"></i> <b>DIET SIANG</b>
                            </div>
                            <div class="row">
                                <div class="col-xs-7">
                                    <input type="text" name="diet_siang" class="form-control input-sm" 
                                           placeholder="Jenis diet (misal: DJ III, Lunak, Biasa)"
                                           value="{{ $diet->diet_siang ?? '' }}">
                                </div>
                                <div class="col-xs-5">
                                    <input type="text" name="diet_siang_konsistensi" class="form-control input-sm" 
                                           placeholder="Konsistensi (Nasi/Bubur/Sonde)"
                                           value="{{ $diet->diet_siang_konsistensi ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="meal-input-section meal-evening">
                            <div class="meal-input-header">
                                <i class="fa fa-moon-o text-purple"></i> <b>DIET SORE / MALAM</b>
                            </div>
                            <div class="row">
                                <div class="col-xs-7">
                                    <input type="text" name="diet_sore" class="form-control input-sm" 
                                           placeholder="Jenis diet (misal: Cair, Bubur Saring)"
                                           value="{{ $diet->diet_sore ?? '' }}">
                                </div>
                                <div class="col-xs-5">
                                    <input type="text" name="diet_sore_konsistensi" class="form-control input-sm" 
                                           placeholder="Konsistensi (Nasi/Bubur/Sonde)"
                                           value="{{ $diet->diet_sore_konsistensi ?? '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success btn-flat">
                            <i class="fa fa-save"></i> {{ $hasDiet ? 'Perbarui Order Diet' : 'Simpan Order Diet' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI PASIEN PULANG -->
    <div class="modal fade" id="modalPulang{{ $bed['RegID'] }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header bg-red">
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-sign-out"></i> Pasien Pulang</h4>
                </div>
                <form action="{{ url('/isPulang', $bed['RegID']) }}" method="POST">
                    @csrf
                    <input type="hidden" name="isPulang" value="1">
                    <div class="modal-body text-center">
                        <p>Konfirmasi pasien:</p>
                        <h4><b>{{ $bed['PasienName'] }}</b></h4>
                        <p class="text-muted">Bed: <b>{{ $bed['BedName'] }}</b></p>
                        <p class="text-danger small">*Order diet akan dihentikan dan dipindahkan ke Rekap Pulang.</p>
                    </div>
                    <div class="modal-footer" style="text-align: center;">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="fa fa-check"></i> Ya, Sudah Pulang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
