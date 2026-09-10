@extends('pages.master')

@section('konten')
<div class="diet-ward-container">
    <!-- Breadcrumb / Header Bangsal -->
    <div class="ward-section-header" style="margin-bottom: 20px;">
        <div class="ward-title-group">
            <i class="fa fa-bed"></i>
            <h3>DAFTAR PASIEN BANGSAL {{ strtoupper($ward['LayananName']) }}</h3>
        </div>

        <div class="ward-summary-badges">
            <span class="badge-pill-vacant">
                Vacant {{ $ward['Vacant'] }}
            </span>
            <span class="badge-pill-occupied">
                Occupied {{ $ward['Occupied'] }}
            </span>
            <button type="button" class="btn btn-sm btn-default" onclick="window.location.reload();" style="margin-left: 8px;">
                <i class="fa fa-refresh"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Grid Kartu Bed Ranap -->
    <div class="bed-grid-container">
        @forelse ($ward['beds'] as $bed)
            @include('pages.components.patient_card', ['bed' => $bed, 'diets' => $diets])
        @empty
            <div class="col-xs-12 text-center" style="padding: 40px; background: #fff; border-radius: 8px;">
                <i class="fa fa-bed fa-3x text-muted"></i>
                <h4>Tidak ada data bed untuk bangsal ini.</h4>
            </div>
        @endforelse
    </div>
</div>
@endsection
