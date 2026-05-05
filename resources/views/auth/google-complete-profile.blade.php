<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="card-title mb-4">Complete Your Profile</h4>

            <div class="alert alert-info mb-4">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Welcome, {{ $googleData['name'] }}!</strong><br>
                Please complete your profile to finish registration.
            </div>

            <form method="POST" action="{{ route('auth.google.store-profile') }}">
                @csrf

                <!-- Email (Read-only) -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" value="{{ $googleData['email'] }}" readonly>
                    <small class="text-muted">Verified via Google</small>
                </div>

                <!-- College Selection -->
                <div class="mb-3">
                    <label for="college_id" class="form-label">College <span class="text-danger">*</span></label>
                    <select class="form-select @error('college_id') is-invalid @enderror" 
                            id="college_id" 
                            name="college_id" 
                            required>
                        <option value="">Select your college</option>
                        @foreach ($colleges as $college)
                            <option value="{{ $college->id }}" {{ old('college_id') == $college->id ? 'selected' : '' }}>
                                {{ $college->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('college_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Student ID -->
                <div class="mb-3">
                    <label for="student_id" class="form-label">Student ID <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control @error('student_id') is-invalid @enderror" 
                           id="student_id" 
                           name="student_id" 
                           value="{{ old('student_id') }}"
                           placeholder="e.g., 221001064"
                           required>
                    @error('student_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-check-circle me-2"></i>Complete Registration
                    </button>
                    <a href="{{ route('auth.google.cancel') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
