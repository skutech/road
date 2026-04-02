<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 text-dark font-weight-bold">
                {{ __('Register New Staff') }}
            </h2>
            <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary btn-sm fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Back to Users
            </a>
        </div>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('admin.staff.store') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-4">
                                <label for="name"
                                    class="form-label small fw-bold text-uppercase text-secondary">Name</label>
                                <input id="name" class="form-control form-control-lg" type="text" name="name"
                                    :value="old('name')" required autofocus autocomplete="name" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Email Address -->
                            <div class="mb-4">
                                <label for="email"
                                    class="form-label small fw-bold text-uppercase text-secondary">Email</label>
                                <input id="email" class="form-control form-control-lg" type="email" name="email"
                                    :value="old('email')" required autocomplete="username" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Phone -->
                            <div class="mb-4">
                                <label for="phone" class="form-label small fw-bold text-uppercase text-secondary">Phone
                                    (Optional)</label>
                                <input id="phone" class="form-control form-control-lg" type="text" name="phone"
                                    :value="old('phone')" autocomplete="tel" />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password"
                                    class="form-label small fw-bold text-uppercase text-secondary">Password</label>
                                <input id="password" class="form-control form-control-lg" type="password"
                                    name="password" required autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label for="password_confirmation"
                                    class="form-label small fw-bold text-uppercase text-secondary">Confirm
                                    Password</label>
                                <input id="password_confirmation" class="form-control form-control-lg" type="password"
                                    name="password_confirmation" required autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-success btn-lg fw-bold text-uppercase shadow-sm">
                                    Register Staff Member
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>