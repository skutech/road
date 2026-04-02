<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 text-dark font-weight-bold">
                Report #{{ $report->id }}: {{ $report->title }}
            </h2>
            <div>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container py-5">
        <div class="row g-4">

            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Images -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold border-bottom pb-2 mb-3">Evidence Photos</h5>
                        @if($report->images && count($report->images) > 0)
                            <div class="row g-3">
                                @foreach($report->images as $image)
                                    <div class="col-6">
                                        <div class="rounded overflow-hidden border bg-light h-100 position-relative"
                                            style="min-height: 200px;">
                                            <a href="{{ $image }}" target="_blank">
                                                <img src="{{ $image }}"
                                                    class="w-100 h-100 object-fit-cover position-absolute top-0 start-0"
                                                    alt="Evidence">
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-light py-5 rounded text-center border border-dashed">
                                <i class="bi bi-image display-4 text-muted mb-2"></i>
                                <div class="text-muted font-italic small">No photos attached to this report</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold border-bottom pb-2 mb-3">Description</h5>
                        <p class="card-text text-secondary" style="white-space: pre-line;">{{ $report->description }}
                        </p>
                    </div>
                </div>

                <!-- Updates / Comments -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold border-bottom pb-2 mb-4">Updates & History</h5>
                        <div class="position-relative ps-3 border-start">
                            @forelse($report->updates as $update)
                                <div class="position-relative ps-4 mb-4">
                                    <div class="position-absolute top-0 start-0 translate-middle-x bg-white border border-secondary rounded-circle d-flex align-items-center justify-content-center text-primary shadow-sm"
                                        style="width: 2rem; height: 2rem; margin-left: -1px;">
                                        <i class="bi bi-chat-dots small"></i>
                                    </div>
                                    <div class="card border-0 bg-light shadow-sm">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="fw-bold text-dark small">{{ $update->user->name }}</span>
                                                <span class="text-muted small text-uppercase"
                                                    style="font-size: 0.7rem;">{{ $update->created_at->format('M d, Y H:i') }}</span>
                                            </div>
                                            <p class="card-text small text-secondary mb-2">{{ $update->comment }}</p>
                                            @if($update->new_status)
                                                <div class="d-flex align-items-center gap-2 small mt-2 pt-2 border-top">
                                                    <span class="text-muted">Status changed:</span>
                                                    <span
                                                        class="fw-bold text-secondary text-uppercase">{{ str_replace('_', ' ', $update->old_status ?? 'N/A') }}</span>
                                                    <i class="bi bi-arrow-right text-muted"></i>
                                                    <span
                                                        class="fw-bold text-primary text-uppercase">{{ str_replace('_', ' ', $update->new_status) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-3 text-muted font-italic small">
                                    No updates yet for this report.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Details -->
            <div class="col-lg-4">

                <!-- Assignment Section (Admin Only) -->
                @if(auth()->user()->role->name === 'admin' && !empty($staffMembers))
                    <div class="card border-0 shadow bg-primary text-white mb-4">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold border-bottom border-white border-opacity-25 pb-2 mb-3">Assign
                                Maintenance</h5>
                            <form action="{{ route('reports.assign', $report) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="staff_id"
                                        class="form-label text-uppercase small fw-bold text-white-50">Select Staff
                                        Member</label>
                                    <select name="staff_id" id="staff_id" class="form-select form-select-sm">
                                        <option value="">-- Choose Staff --</option>
                                        @foreach($staffMembers as $staff)
                                            <option value="{{ $staff->id }}" {{ $report->assigned_to == $staff->id ? 'selected' : '' }}>
                                                {{ $staff->name }}
                                                ({{ $staff->assignedReports()->where('status', '!=', 'resolved')->count() }}
                                                active tasks)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit"
                                    class="btn btn-light w-100 fw-bold text-primary text-uppercase small shadow-sm">
                                    {{ $report->assigned_to ? 'Reassign Staff' : 'Assign to Staff' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Status Update Form (Staff/Admin Only) -->
                @if(in_array(auth()->user()->role->name, ['admin', 'staff']))
                    <div class="card border-0 shadow-sm border-top border-success border-3 mb-4">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold border-bottom pb-2 mb-3 text-dark">Update Status</h5>

                            @if(session('success'))
                                <div class="alert alert-success d-flex align-items-center py-2 px-3 mb-3 small fw-bold rounded-3"
                                    role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    <div>{{ session('success') }}</div>
                                </div>
                            @endif

                            <form action="{{ route('reports.updates.store', $report) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="status" class="form-label text-uppercase small fw-bold text-secondary">New
                                        Status</label>
                                    <select name="status" id="status" class="form-select form-select-sm">
                                        <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="in_progress" {{ $report->status === 'in_progress' ? 'selected' : '' }}>
                                            In Progress</option>
                                        <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>
                                            Resolved</option>
                                        <option value="rejected" {{ $report->status === 'rejected' ? 'selected' : '' }}>
                                            Rejected</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="comment"
                                        class="form-label text-uppercase small fw-bold text-secondary">Action Notes /
                                        Comment</label>
                                    <textarea name="comment" id="comment" rows="3" required
                                        class="form-control form-control-sm"
                                        placeholder="Add details about the update..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-success w-100 fw-bold text-uppercase small shadow-sm">
                                    Update Report
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Status Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold border-bottom pb-2 mb-3">Status Card</h5>
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <label class="text-uppercase small fw-bold text-muted mb-1 d-block">Current
                                    Status</label>
                                @php
                                    $statusClass = match ($report->status) {
                                        'resolved' => 'bg-success text-white',
                                        'pending' => 'bg-secondary text-white',
                                        'in_progress' => 'bg-primary text-white',
                                        'rejected' => 'bg-danger text-white',
                                        default => 'bg-light text-dark'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} rounded-pill text-uppercase px-3 py-2">
                                    {{ str_replace('_', ' ', $report->status) }}
                                </span>
                            </div>

                            <div>
                                <label class="text-uppercase small fw-bold text-muted mb-1 d-block">Severity</label>
                                @php
                                    $sevClass = match ($report->severity) {
                                        'critical' => 'text-danger',
                                        'high' => 'text-danger',
                                        'medium' => 'text-warning',
                                        default => 'text-primary'
                                    };
                                @endphp
                                <span class="fw-bold text-uppercase {{ $sevClass }}">
                                    {{ $report->severity }}
                                </span>
                            </div>

                            <hr class="my-1">

                            <div>
                                <label class="text-uppercase small fw-bold text-muted mb-1 d-block">Location
                                    Address</label>
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi bi-geo-alt text-primary mt-1"></i>
                                    <span class="fw-medium text-dark small">{{ $report->location_address }}</span>
                                </div>
                            </div>

                            <div>
                                <label class="text-uppercase small fw-bold text-muted mb-1 d-block">Category</label>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-primary border"><i
                                            class="{{ $report->category->icon ?? 'bi bi-tag' }}"></i></span>
                                    <span class="fw-medium text-dark small">{{ $report->category->name }}</span>
                                </div>
                            </div>

                            @if($report->resolved_at)
                                <div
                                    class="p-3 bg-success bg-opacity-10 rounded border border-success border-opacity-25 mt-2">
                                    <label class="text-uppercase small fw-bold text-success mb-1 d-block">Resolution
                                        Time</label>
                                    <div class="small fw-bold text-success">{{ $report->resolved_at->format('M d, Y') }}
                                    </div>
                                    <div class="small text-success text-opacity-75">
                                        {{ $report->resolved_at->diffForHumans() }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Reporter Info (Staff/Admin) -->
                @if(auth()->user()->role->name !== 'citizen')
                    <div class="card border-0 shadow bg-dark text-white">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold border-bottom border-secondary pb-2 mb-3">Reporter Info</h5>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center fw-bold text-white small"
                                    style="width: 40px; height: 40px;">
                                    {{ substr($report->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-bold small">{{ $report->user->name }}</div>
                                    <div class="text-white-50 small" style="font-size: 0.75rem;">{{ $report->user->email }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="text-uppercase small fw-bold text-secondary mb-0 d-block">Phone</label>
                                <div class="small">{{ $report->user->phone ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>