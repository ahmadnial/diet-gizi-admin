@extends('pages.master')

@section('konten')
<div class="diet-dashboard-container">
    <!-- 1. STATS OVERVIEW WIDGETS -->
    <div class="stats-overview-grid">
        <div class="stat-widget widget-occupied">
            <div class="stat-info">
                <h3>{{ $totalOccupied }}</h3>
                <span>Pasien Dirawat</span>
            </div>
            <div class="stat-icon">
                <i class="fa fa-users"></i>
            </div>
        </div>

        <div class="stat-widget widget-diet-ready">
            <div class="stat-info">
                <h3>{{ $totalWithDiet }}</h3>
                <span>Diet Terjadwal</span>
            </div>
            <div class="stat-icon">
                <i class="fa fa-check-circle"></i>
            </div>
        </div>

        <div class="stat-widget widget-diet-pending">
            <div class="stat-info">
                <h3>{{ $totalPendingDiet }}</h3>
                <span>Belum Ada Diet</span>
            </div>
            <div class="stat-icon">
                <i class="fa fa-cutlery"></i>
            </div>
        </div>

        <div class="stat-widget widget-vacant">
            <div class="stat-info">
                <h3>{{ $totalVacant }}</h3>
                <span>Bed Kosong</span>
            </div>
            <div class="stat-icon">
                <i class="fa fa-bed"></i>
            </div>
        </div>
    </div>

    <!-- 2. FILTER BANGSAL -->
    <div class="ward-filter-bar">
        <div class="ward-filter-pills">
            <span style="font-weight: 700; color: #64748b; font-size: 12px; margin-right: 4px;">
                <i class="fa fa-filter"></i> Bangsal:
            </span>
            <a href="{{ url('/dashboard?layanan=all') }}" 
               class="ward-filter-pill {{ $selectedLayanan === 'all' ? 'active' : '' }}">
                Semua Bangsal ({{ $totalOccupied }})
            </a>
            @foreach ($allWards as $id => $ward)
                @if (!empty($ward['beds']))
                    <a href="{{ url('/dashboard?layanan=' . $id) }}" 
                       class="ward-filter-pill {{ $selectedLayanan === $id ? 'active' : '' }}">
                        {{ $ward['LayananName'] }} 
                        <span class="badge" style="font-size: 10px; background: rgba(0,0,0,0.15);">{{ $ward['Occupied'] }}</span>
                    </a>
                @endif
            @endforeach
        </div>

        <div class="pull-right">
            <button type="button" class="btn btn-sm btn-default" onclick="window.location.reload();" title="Refresh data EMR real-time">
                <i class="fa fa-refresh"></i> Refresh Data Live
            </button>
        </div>
    </div>

    <!-- 3. LIST CARD BED PER BANGSAL (Sesuai Referensi Gambar) -->
    @foreach ($displayWards as $wardId => $ward)
        @if (!empty($ward['beds']))
            <div class="ward-section-wrapper" id="ward-{{ $wardId }}">
                <!-- Header Bangsal -->
                <div class="ward-section-header">
                    <div class="ward-title-group">
                        <i class="fa fa-hospital-o"></i>
                        <h3>{{ $ward['LayananName'] }}</h3>
                    </div>

                    <div class="ward-summary-badges">
                        <span class="badge-pill-vacant">
                            Vacant {{ $ward['Vacant'] }}
                        </span>
                        <span class="badge-pill-occupied">
                            Occupied {{ $ward['Occupied'] }}
                        </span>
                    </div>
                </div>

                <!-- Grid Kartu Bed Ranap -->
                <div class="bed-grid-container">
                    @foreach ($ward['beds'] as $bed)
                        @include('pages.components.patient_card', ['bed' => $bed, 'diets' => $diets])
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var wardPills = document.querySelectorAll('.ward-filter-pill');
    wardPills.forEach(function(pill) {
        pill.addEventListener('click', function() {
            if (typeof window.showLoading === 'function') {
                window.showLoading('Memuat Data Bangsal...', 'Mengambil data ranap live dari server EMR.');
            }
        });
    });
});
</script>
@endsection
