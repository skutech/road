<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 text-dark font-weight-bold">
            {{ __('About Road Report System') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="card border-0 shadow-sm p-5">
            <div class="max-w-3xl mx-auto text-center" style="max-width: 800px;">
                <h1 class="display-4 fw-bold text-dark mb-4">Paving the Way Together.</h1>

                <p class="lead text-secondary mb-5">
                    The Road Report System is a community-driven platform designed to improve infrastructure
                    accountability and maintenance.
                    We believe that every citizen has a role to play in ensuring our roads are safe, efficient, and
                    well-maintained.
                </p>

                <div class="text-start">
                    <h3 class="h4 fw-bold text-dark mb-3">Our Mission</h3>
                    <p class="text-secondary mb-5">
                        To provide a transparent, real-time framework for identifying and tracking road infrastructure
                        issues,
                        bridging the gap between concerned citizens and maintenance teams.
                    </p>
                </div>

                <div class="row g-4 mt-4 text-start">
                    <div class="col-md-6">
                        <div
                            class="p-4 bg-success bg-opacity-10 rounded-4 border border-success border-opacity-25 h-100">
                            <i class="bi bi-eye text-success display-6 mb-3 d-block"></i>
                            <h4 class="h5 fw-bold text-dark mb-2">Transparency</h4>
                            <p class="text-secondary small mb-0">Track every report from submission to resolution in
                                real-time.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 bg-light rounded-4 border h-100">
                            <i class="bi bi-people text-dark display-6 mb-3 d-block"></i>
                            <h4 class="h5 fw-bold text-dark mb-2">Community</h4>
                            <p class="text-secondary small mb-0">Empowering citizens to take active roles in city
                                maintenance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>