<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 text-dark font-weight-bold">
                {{ __('Road Update Log') }}
            </h2>
            <a href="{{ route('reports.create') }}" class="btn btn-success fw-bold text-uppercase shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Report New Issue
            </a>
        </div>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    </x-slot>

    <div class="container py-5">

        <!-- Map Section -->
        <div class="card border-0 shadow-lg overflow-hidden mb-5 rounded-4">
            <div id="map" style="height: 400px; z-index: 0;"></div>
        </div>

        <!-- Search Section -->
        <div class="mb-5">
            <form action="{{ route('reports.public') }}" method="GET" class="position-relative mx-auto"
                style="max-width: 600px;">
                <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden">
                    <span class="input-group-text bg-white border-0 ps-4">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search by road name or issue..."
                        class="form-control border-0 ps-2 py-3">
                    <button type="submit" class="btn btn-success fw-bold px-4">
                        SEARCH
                    </button>
                </div>
            </form>
        </div>

        <!-- Recent Roads -->
        <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="rounded-pill bg-success" style="width: 6px; height: 32px;"></div>
                <h3 class="h4 fw-bold text-uppercase mb-0 text-dark tracking-wide">Recent Updates</h3>
            </div>
            <div class="row g-4">
                @forelse($recentRoads as $report)
                    <div class="col-md-6 col-lg-4">
                        @include('components.report-card', ['report' => $report])
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted font-italic">No recent roads reported.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Finished Roads -->
        <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="rounded-pill bg-primary" style="width: 6px; height: 32px;"></div>
                <h3 class="h4 fw-bold text-uppercase mb-0 text-dark tracking-wide">Finished Roads</h3>
            </div>
            <div class="row g-4">
                @forelse($finishedRoads as $report)
                    <div class="col-md-6 col-lg-4">
                        @include('components.report-card', ['report' => $report])
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted font-italic">No finished roads yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- In Progress Roads -->
        <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="rounded-pill bg-warning" style="width: 6px; height: 32px;"></div>
                <h3 class="h4 fw-bold text-uppercase mb-0 text-dark tracking-wide">In Progress</h3>
            </div>
            <div class="row g-4">
                @forelse($inProgressRoads as $report)
                    <div class="col-md-6 col-lg-4">
                        @include('components.report-card', ['report' => $report])
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted font-italic">No roads currently in progress.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-body p-0" id="modalContent">
                    <!-- Loaded via JS -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Map Initialization
        const map = L.map('map').setView([12.8797, 121.7740], 6); // Default to Philippines if no markers

        L.tileLayer('https://{s}.tile.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const markers = [];

        @foreach($recentRoads as $report)
            @if($report->latitude && $report->longitude)
                markers.push(L.marker([{{ $report->latitude }}, {{ $report->longitude }}])
                    .addTo(map)
                    .bindPopup(`
                                <div class="p-2">
                                    <h6 class="fw-bold mb-1">{{ $report->title }}</h6>
                                    <p class="small text-muted mb-2">{{ $report->location_address }}</p>
                                    <button onclick="openModal({{ $report->id }})" class="btn btn-sm btn-link p-0 text-success fw-bold text-uppercase text-decoration-none">View Details</button>
                                </div>
                            `));
            @endif
        @endforeach

        if (markers.length > 0) {
            const group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds());
        }

        // Bootstrap Modal Instance
        let reportModal;

        document.addEventListener('DOMContentLoaded', function () {
            reportModal = new bootstrap.Modal(document.getElementById('reportModal'));
        });

        function openModal(reportId) {
            const content = document.getElementById('modalContent');

            content.innerHTML = '<div class="d-flex justify-content-center py-5"><div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div></div>';
            reportModal.show();

            fetch(`/reports/${reportId}/details`)
                .then(response => response.text())
                .then(html => {
                    content.innerHTML = html;
                });
        }
    </script>
</x-app-layout>