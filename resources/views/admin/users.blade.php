<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 text-dark font-weight-bold">
                {{ __('User Management') }}
            </h2>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-primary fw-bold text-uppercase small shadow-sm">
                <i class="bi bi-person-plus-fill me-1"></i> New Staff
            </a>
        </div>
    </x-slot>

    <div class="container py-5">

        <!-- Search Section -->
        <div class="mb-5">
            <form action="{{ route('admin.users') }}" method="GET" class="position-relative mx-auto"
                style="max-width: 600px;">
                <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden">
                    <span class="input-group-text bg-white border-0 ps-4">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        placeholder="Search users by name or email..." class="form-control border-0 ps-2 py-3">
                    <button type="submit" class="btn btn-dark fw-bold px-4">
                        SEARCH
                    </button>
                </div>
                @if($search ?? false)
                    <div class="text-center mt-2">
                        <a href="{{ route('admin.users') }}"
                            class="text-danger small fw-bold text-decoration-none text-uppercase tracking-wide">
                            <i class="bi bi-x-circle me-1"></i> Clear Filter
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title fw-bold text-uppercase mb-0 text-dark small tracking-wide">System Users</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light table-light">
                        <tr class="text-secondary small text-uppercase">
                            <th class="px-4 py-3 border-0">Name</th>
                            <th class="px-4 py-3 border-0">Role</th>
                            <th class="px-4 py-3 border-0">Email / Phone</th>
                            <th class="px-4 py-3 border-0">Registered</th>
                            <th class="px-4 py-3 border-0 text-end">Reports</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold text-secondary"
                                            style="width: 40px; height: 40px;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $roleClass = match ($user->role->name) {
                                            'admin' => 'bg-primary bg-opacity-10 text-primary',
                                            'staff' => 'bg-success bg-opacity-10 text-success',
                                            default => 'bg-secondary bg-opacity-10 text-secondary'
                                        };
                                    @endphp
                                    <span
                                        class="badge {{ $roleClass }} rounded-pill text-uppercase px-3 py-2 text-dark font-weight-bold"
                                        style="font-size: 0.7rem;">
                                        {{ $user->role->name }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-dark small fw-medium">{{ $user->email }}</div>
                                    <div class="text-muted small" style="font-size: 0.75rem;">
                                        {{ $user->phone ?? 'No phone' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-secondary small">
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-3 text-end fw-bold text-dark">
                                    {{ $user->reports_count ?? $user->reports()->count() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>