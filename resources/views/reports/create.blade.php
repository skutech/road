<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 text-dark font-weight-bold">
            {{ __('Report Road Damage') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data"
                            class="needs-validation">
                            @csrf

                            <!-- Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold text-secondary small">Brief Summary of
                                    Issue</label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}"
                                    placeholder="e.g., Large pothole in front of supermarket"
                                    class="form-control form-control-lg @error('title') is-invalid @enderror">
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="row g-4 mb-4">
                                <!-- Category -->
                                <div class="col-md-6">
                                    <label for="category_id" class="form-label fw-semibold text-secondary small">Issue
                                        Category</label>
                                    <select name="category_id" id="category_id"
                                        class="form-select @error('category_id') is-invalid @enderror">
                                        <option value="">Select a category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <!-- Severity -->
                                <div class="col-md-6">
                                    <label for="severity" class="form-label fw-semibold text-secondary small">Severity
                                        Level</label>
                                    <select name="severity" id="severity"
                                        class="form-select @error('severity') is-invalid @enderror">
                                        <option value="low" {{ old('severity') == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ old('severity') == 'medium' ? 'selected' : 'default' }}
                                            selected>Medium</option>
                                        <option value="high" {{ old('severity') == 'high' ? 'selected' : '' }}>High
                                        </option>
                                        <option value="critical" {{ old('severity') == 'critical' ? 'selected' : '' }}>
                                            Critical</option>
                                    </select>
                                    @error('severity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <!-- Location -->
                            <div class="mb-4">
                                <label for="location_address"
                                    class="form-label fw-semibold text-secondary small">Location / Address</label>
                                <div class="input-group mb-2">
                                    <span class="input-group-text bg-light text-muted"><i
                                            class="bi bi-geo-alt"></i></span>
                                    <input type="text" name="location_address" id="location_address"
                                        value="{{ old('location_address') }}" placeholder="Search or click on map..."
                                        class="form-control @error('location_address') is-invalid @enderror">
                                    @error('location_address') <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div id="map" style="height: 300px;" class="rounded border"></div>
                                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                                <small class="text-muted fst-italic">Click on the map to pin the exact location.</small>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold text-secondary small">Additional
                                    Details</label>
                                <textarea name="description" id="description" rows="4"
                                    placeholder="Describe the damage in more detail to help maintenance teams prioritize."
                                    class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Images (Optional) -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small">Photos (Optional)</label>
                                <div class="card bg-light border-dashed text-center py-4">
                                    <div class="card-body">
                                        <i class="bi bi-cloud-arrow-up display-4 text-muted mb-3"></i>
                                        <div class="small text-muted mb-2">
                                            <label for="images" class="text-primary fw-bold cursor-pointer">
                                                <span>Upload files</span>
                                                <input id="images" name="images[]" type="file" multiple class="d-none">
                                            </label>
                                            <span>or drag and drop</span>
                                        </div>
                                        <div class="text-muted small" style="font-size: 0.75rem;">PNG, JPG, GIF up to
                                            10MB each</div>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3">
                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                                    <i class="bi bi-send-fill me-2"></i> Submit Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet Config -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var map = L.map('map').setView([12.8797, 121.7740], 6); // Default Philippines text-center

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            var marker;

            function onMapClick(e) {
                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }
                document.getElementById('latitude').value = e.latlng.lat;
                document.getElementById('longitude').value = e.latlng.lng;

                // Simple reverse geocoding placeholder or manual entry
                // Ideally, you'd call an API here to get address, but for now we let user type or just capture coords
            }

            map.on('click', onMapClick);

            // Attempt to get user's location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    map.setView([lat, lng], 13);
                });
            }
        });
    </script>
    </form>
    </div>
    </div>
    </div>
    </div>
    </div>

    <style>
        .border-dashed {
            border-style: dashed !important;
            border-width: 2px !important;
            border-color: #dee2e6 !important;
        }

        .cursor-pointer {
            cursor: pointer;
        }
    </style>
</x-app-layout>