<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 text-dark font-weight-bold">
                {{ __('Use Road Report') }}
            </h2>
            <a href="{{ route('reports.create') }}" class="btn btn-success fw-bold text-uppercase small shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> New Report
            </a>
        </div>
    </x-slot>

    <div class="container py-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                @if($reports->isEmpty())
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-file-earmark-text display-1 text-secondary opacity-25"></i>
                        </div>
                        <h4 class="h5 text-dark fw-bold">No reports found</h4>
                        <p class="text-secondary small mb-4">You haven't submitted any road damage reports yet.</p>
                        <a href="{{ route('reports.create') }}" class="btn btn-primary fw-bold small text-uppercase">
                            Submit your first report
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-uppercase small fw-bold text-secondary">
                                    <th class="px-4 py-3 border-bottom-0">Report Details</th>
                                    <th class="px-4 py-3 border-bottom-0">Category</th>
                                    <th class="px-4 py-3 border-bottom-0">Info</th>
                                    @if(auth()->user()->isAdmin())
                                        <th class="px-4 py-3 border-bottom-0 text-center">Published</th>
                                        <th class="px-4 py-3 border-bottom-0">Latest Update</th>
                                    @endif
                                    <th class="px-4 py-3 border-bottom-0 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                            <tr>
                                                <td class="px-4 py-3">
                                                    <div class="fw-bold text-dark">{{ $report->title }}</div>
                                                    <div class="small text-muted mt-1 text-truncate" style="max-width: 200px;">
                                                        <i
                                                            class="bi bi-geo-alt me-1"></i>{{ Str::limit($report->location_address, 40) }}
                                                    </div>
                                                    <div class="small text-secondary mt-1 text-uppercase" style="font-size: 0.7rem;">
                                                        Submitted {{ $report->created_at->diffForHumans() }}
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <span class="badge bg-light text-dark border">{{ $report->category->name }}</span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="d-flex flex-column gap-1">
                                                        @php
                                                            $severityClass = match ($report->severity) {
                                                                'low' => 'bg-info bg-opacity-10 text-info',
                                                                'medium' => 'bg-warning bg-opacity-10 text-warning',
                                                                'high' => 'bg-danger bg-opacity-10 text-danger',
                                                                'critical' => 'bg-danger text-white',
                                                                default => 'bg-secondary'
                                                            };
                                                            $statusClass = match ($report->status) {
                                                                'pending' => 'bg-secondary bg-opacity-10 text-secondary',
                                                                'in_progress' => 'bg-primary bg-opacity-10 text-primary',
                                                                'resolved' => 'bg-success bg-opacity-10 text-success',
                                                                'rejected' => 'bg-dark text-white',
                                                                default => 'bg-light'
                                                            };
                                                        @endphp
                                    <span
                                                            class="badge {{ $severityClass }} text-uppercase">{{ $report->severity }}</span>
                                                        <span
                                                            class="badge {{ $statusClass }} text-uppercase">{{ str_replace('_', ' ', $report->status) }}</span>
                                                    </div>
                                                </td>

                                                @if(auth()->user()->isAdmin())
                                                    <td class="px-4 py-3 text-center">
                                                        <form action="{{ route('reports.toggle-publish', $report) }}" method="POST">
                                                            @csrf
                                                            <button type="submit"
                                                                class="btn btn-sm {{ $report->is_published ? 'btn-outline-success' : 'btn-outline-secondary' }} fw-bold"
                                                                style="min-width: 100px;">
                                                                @if($report->is_published)
                                                                    <i class="bi bi-eye-fill me-1"></i> Published
                                                                @else
                                                                    <i class="bi bi-eye-slash-fill me-1"></i> Hidden
                                                                @endif
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td class="px-4 py-3" style="min-width: 200px;">
                                                        @if($report->updates->isNotEmpty())
                                                            <div class="small fst-italic text-muted">
                                                                "{{ Str::limit($report->updates->last()->comment, 50) }}"
                                                            </div>
                                                            <div class="small fw-bold text-dark mt-1" style="font-size: 0.7rem;">
                                                                - {{ $report->updates->last()->user->name }}
                                                            </div>
                                                        @else
                                                            <span class="text-muted small italic">No updates</span>
                                                        @endif
                                                    </td>
                                                @endif

                                                <td class="px-4 py-3 text-end">
                                                    <a href="{{ route('reports.show', $report) }}"
                                                        class="btn btn-sm btn-link text-decoration-none fw-bold">
                                                        View Details <i class="bi bi-chevron-right"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-top">
                        {{ $reports->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>