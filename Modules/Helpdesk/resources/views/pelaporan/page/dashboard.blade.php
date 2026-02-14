@extends('layouts.master')

@section('content')
@include('helpdesk::pelaporan.partials.modal')

<div class="container-fluid">
    
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Tiket</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $totalTiket }}</h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-primary-subtle rounded fs-3">
                                <i class="bx bx-layer text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate border-start border-warning border-3">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted mb-0">Menunggu</p>
                    <h4 class="fs-22 fw-semibold mt-4">{{ $stats['menunggu'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate border-start border-info border-3">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted mb-0">Sedang Diproses</p>
                    <h4 class="fs-22 fw-semibold mt-4">{{ $stats['diproses'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate border-start border-success border-3">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted mb-0">Selesai</p>
                    <h4 class="fs-22 fw-semibold mt-4">{{ $stats['selesai'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Status Tiket</h4>
                </div>
                <div class="card-body">
                    <div id="status_chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Tiket Berdasarkan Prioritas</h4>
                </div>
                <div class="card-body">
                    <div id="priority_chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
    </div>

    
</div>
@endsection

@section('scripts')
    @include('layouts.partials.select2')
    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    @include('helpdesk::pelaporan.partials.js')

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // --- 1. DATA DARI CONTROLLER ---
        // Kita ambil data status yang sudah dirapikan
        var stats = @json($stats); 
        // Kita ambil data prioritas yang sudah dipisah label & series-nya
        var chartPrioData = @json($chartPrioritas);

        // --- 2. CHART STATUS (DONUT) ---
        var optionsStatus = {
            series: [
                stats.menunggu, 
                stats.diproses, 
                stats.ditahan, 
                stats.selesai
            ],
            chart: { height: 350, type: 'donut' },
            labels: ['Menunggu', 'Diproses', 'Ditahan', 'Selesai'],
            colors: ['#f1c40f', '#3498db', '#e67e22', '#2ecc71'], 
            legend: { position: 'bottom' }
        };
        new ApexCharts(document.querySelector("#status_chart"), optionsStatus).render();


        // --- 3. CHART PRIORITAS (BAR) ---
        var optionsPriority = {
            series: [{
                name: 'Jumlah Tiket',
                data: chartPrioData.series // <-- Langsung pakai, gak perlu map lagi
            }],
            chart: { type: 'bar', height: 350 },
            xaxis: {
                categories: chartPrioData.labels, // <-- Langsung pakai labelnya
            },
            colors: ['#556ee6'],
            title: { text: 'Jumlah Laporan per Prioritas', align: 'center' }
        };
        new ApexCharts(document.querySelector("#priority_chart"), optionsPriority).render();

    });
</script>
@endsection