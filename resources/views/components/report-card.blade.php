<div onclick="openModal({{ $report->id }})" class="card border-0 shadow-sm h-100 report-card"
    style="cursor: pointer; transition: transform 0.2s; border-radius: 1rem; overflow: hidden;">
    <div class="position-relative">
        <img src="{{ !empty($report->images) ? $report->images[0] : '/images/placeholder.png' }}" class="card-img-top"
            style="height: 250px; object-fit: cover;" alt="{{ $report->title }}">

        <div class="position-absolute top-0 start-0 m-3">
            @php
                $statusClass = match ($report->status) {
                    'resolved' => 'bg-success',
                    'pending' => 'bg-warning text-dark',
                    'in_progress' => 'bg-primary',
                    default => 'bg-secondary'
                };
            @endphp
            <span class="badge {{ $statusClass }} rounded-pill text-uppercase px-3 py-2 shadow-sm">
                {{ str_replace('_', ' ', $report->status) }}
            </span>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-3 text-secondary"
            style="font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">
            <span>{{ $report->category->name }}</span>
            <span class="bg-secondary opacity-25 rounded-circle" style="width: 4px; height: 4px;"></span>
            <span>{{ $report->created_at->format('M d, Y') }}</span>
        </div>
        <h5 class="card-title fw-bold text-dark mb-3 text-truncate">
            {{ $report->title }}
        </h5>
        <p class="card-text text-muted small mb-4"
            style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            {{ $report->location_address }}
        </p>
        <div class="d-flex align-items-center text-dark"
            style="font-size: 0.75rem; font-weight: 800; letter-spacing: 2px;">
            VIEW DETAILS <i class="bi bi-chevron-right text-success ms-2"></i>
        </div>
    </div>
</div>

<style>
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .1) !important;
    }

    .report-card:hover .card-title {
        color: var(--bs-success) !important;
    }
</style>