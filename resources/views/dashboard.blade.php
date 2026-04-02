<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 text-dark font-weight-bold">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        
        @if(auth()->user()->role->name === 'citizen')
            <!-- Citizen Dashboard -->
            <div class="row g-4 mb-5">
                <!-- Total Reports -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                                <i class="bi bi-file-earmark-text fs-4"></i>
                            </div>
                            <div>
                                <div class="text-uppercase small fw-bold text-secondary text-opacity-75 tracking-wide">Total Reports</div>
                                <div class="h3 fw-bold mb-0 text-dark">{{ $total_reports }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resolved Reports -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                                <i class="bi bi-check-circle fs-4"></i>
                            </div>
                            <div>
                                <div class="text-uppercase small fw-bold text-secondary text-opacity-75 tracking-wide">Resolved</div>
                                <div class="h3 fw-bold mb-0 text-dark">{{ $resolved_reports }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Create New Report -->
                <div class="col-md-4">
                    <div class="card border-0 shadow bg-success h-100">
                        <div class="card-body d-flex align-items-center justify-content-center p-4">
                            <a href="{{ route('reports.create') }}" class="text-white text-decoration-none fw-bold text-uppercase d-flex align-items-center">
                                <i class="bi bi-plus-lg me-2"></i> File New Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Reports Table -->
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold text-uppercase mb-0 text-dark small tracking-wide">My Recent Reports</h5>
                    <a href="{{ route('reports.index') }}" class="text-success fw-bold small text-decoration-none">VIEW ALL</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light table-light">
                            <tr class="text-secondary small text-uppercase">
                                <th class="px-4 py-3 border-0">Title</th>
                                <th class="px-4 py-3 border-0">Status</th>
                                <th class="px-4 py-3 border-0">Date</th>
                                <th class="px-4 py-3 border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($my_reports as $report)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark">{{ $report->title }}</div>
                                        <div class="small text-muted">{{ $report->location_address }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @php
                                            $statusClass = match ($report->status) {
                                                'resolved' => 'bg-success bg-opacity-10 text-success',
                                                'pending' => 'bg-warning bg-opacity-10 text-warning',
                                                'in_progress' => 'bg-primary bg-opacity-10 text-primary',
                                                default => 'bg-secondary bg-opacity-10 text-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }} rounded-pill text-uppercase px-2 py-1">{{ str_replace('_', ' ', $report->status) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-secondary small">
                                        {{ $report->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-light rounded-circle">
                                            <i class="bi bi-chevron-right text-muted"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted font-italic">
                                        You haven't submitted any reports yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @else
            <!-- Staff / Admin Dashboard -->
            <div class="row g-4 mb-5">
                <!-- Pending Approval -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                                <i class="bi bi-clock-history fs-4"></i>
                            </div>
                            <div>
                                <div class="text-uppercase small fw-bold text-secondary text-opacity-75 tracking-wide">Pending Approval</div>
                                <div class="h3 fw-bold mb-0 text-dark">{{ $pending_reports }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Urgent Tasks -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3">
                                <i class="bi bi-exclamation-triangle fs-4"></i>
                            </div>
                            <div>
                                <div class="text-uppercase small fw-bold text-secondary text-opacity-75 tracking-wide">Urgent Tasks</div>
                                <div class="h3 fw-bold mb-0 text-dark">{{ $urgent_count }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assigned to Me (Staff Only) -->
                @if(isset($assigned_reports))
                    <div class="col-md-4">
                        <div class="card border-0 shadow bg-primary text-white h-100">
                            <div class="card-body d-flex align-items-center gap-3 p-4">
                                <div class="bg-white bg-opacity-25 p-3 rounded-3">
                                    <i class="bi bi-person-check fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-uppercase small fw-bold text-white text-opacity-75 tracking-wide">Assigned to Me</div>
                                    <div class="h3 fw-bold mb-0 text-white">{{ $assigned_reports->count() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Maintenance Staff Online (Admin Only) -->
                @if(isset($staff_members))
                    <div class="col-md-4">
                        <div class="card border-0 shadow bg-dark text-white h-100">
                            <div class="card-body d-flex align-items-center gap-3 p-4">
                                <div class="bg-white bg-opacity-10 p-3 rounded-3 text-success">
                                    <i class="bi bi-people fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-uppercase small fw-bold text-white text-opacity-75 tracking-wide">Maintenance Staff</div>
                                    <div class="h3 fw-bold mb-0 text-white">{{ $staff_members->count() }} Online</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Staff Workload (Admin Only) -->
            @if(isset($staff_members))
                <div class="card border-0 shadow-sm overflow-hidden mb-5">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title fw-bold text-uppercase mb-0 text-dark small tracking-wide">Staff Workload</h5>
                        <a href="{{ route('admin.users') }}" class="text-primary fw-bold small text-decoration-none">
                            <i class="bi bi-people-fill me-1"></i> MANAGE ALL USERS
                        </a>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            @foreach($staff_members as $staff)
                                <div class="col-md-3">
                                    <div class="card border bg-light h-100">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center gap-2 mb-3">
                                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">
                                                    {{ substr($staff->name, 0, 1) }}
                                                </div>
                                                <div class="fw-bold text-dark small">{{ $staff->name }}</div>
                                            </div>
                                            <div class="text-uppercase small fw-bold text-muted tracking-wide" style="font-size: 0.7rem">Active Tasks</div>
                                            <div class="h4 fw-bold mb-0 text-dark">{{ $staff->assignedReports()->where('status', '!=', 'resolved')->count() }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Infrastructure Log -->
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title fw-bold text-uppercase mb-0 text-dark small tracking-wide">Recent Infrastructure Log</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light table-light">
                            <tr class="text-secondary small text-uppercase">
                                <th class="px-4 py-3 border-0">Reporter</th>
                                <th class="px-4 py-3 border-0">Title / Location</th>
                                <th class="px-4 py-3 border-0">Severity</th>
                                <th class="px-4 py-3 border-0">Status</th>
                                <th class="px-4 py-3 border-0">Visibility</th>
                                <th class="px-4 py-3 border-0">Assigned To</th>
                                <th class="px-4 py-3 border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_reports as $report)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold text-secondary small" style="width: 32px; height: 32px;">
                                                {{ substr($report->user->name, 0, 1) }}
                                            </div>
                                            <div class="fw-bold text-dark small">{{ $report->user->name }}</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark small">{{ $report->title }}</div>
                                        <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem">{{ $report->category->name }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @php
                                            $sevClass = match ($report->severity) {
                                                'critical' => 'text-danger',
                                                'high' => 'text-danger',
                                                'medium' => 'text-warning',
                                                default => 'text-primary'
                                            };
                                        @endphp
                                        <span class="fw-bold text-uppercase small {{ $sevClass }}" style="font-size: 0.7rem">{{ $report->severity }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-light text-secondary border border-light rounded-pill text-uppercase px-2 py-1">{{ str_replace('_', ' ', $report->status) }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($report->is_published)
                                            <span class="badge bg-success bg-opacity-10 text-success rounded px-2" style="font-size: 0.65rem">PUBLISHED</span>
                                        @else
                                            <span class="badge bg-light text-muted rounded px-2" style="font-size: 0.65rem">HIDDEN</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($report->assigned_to)
                                            <div class="small fw-bold text-dark">{{ $report->assignedTo->name ?? 'Unassigned' }}</div>
                                        @else
                                            <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.7rem">None</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <form action="{{ route('reports.toggle-publish', $report) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $report->is_published ? 'btn-light text-muted' : 'btn-success text-white' }} fw-bold text-uppercase" style="font-size: 0.7rem">
                                                    {{ $report->is_published ? 'Hide' : 'Publish' }}
                                                </button>
                                            </form>
                                            
                                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-dark text-white fw-bold text-uppercase" style="font-size: 0.7rem">
                                                Manage
                                            </a>

                                            <form action="{{ route('reports.destroy', $report) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this report? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger fw-bold text-uppercase" style="font-size: 0.7rem">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
        
    </div>
</x-app-layout>