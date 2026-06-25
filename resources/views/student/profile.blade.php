{{-- Developed by Maryam --}}
@extends('layouts.app-sidebar')

@section('title', 'Student Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/student-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student/profile.css') }}">
@endpush

@section('content')
    <div class="form-container" style="max-width:1100px;">
        <header class="profile-header">
            <p class="page-subtitle">View and update your details</p>
        </header>

        @if (session('status'))
            <div class="success-message">{{ session('status') }}</div>
        @endif
        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-content">
            <!-- Left -->
            <aside class="profile-picture-section profile-card">
                @include('partials.profile-picture-upload', [
                    'updateUrl' => route('profile.picture.update'),
                    'deleteUrl' => route('profile.picture.delete'),
                    'imageUrl' => $user->profile_image_url,
                    'initials' => $user->initials,
                ])

                <div class="profile-info-preview">
                    <h2 class="profile-name">{{ $student->name }}</h2>
                    <p class="profile-id">Registration number: {{ $student->student_id }}</p>
                    <p class="profile-email">{{ $student->email }}</p>
                </div>
            </aside>

            <!-- Right -->
            <section class="profile-form-section profile-card">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="profile-form">
                    @csrf
                    @method('PUT')

                    <div class="form-section">
                        <h3 class="section-title panel-section-heading panel-section-heading--tight">Personal Information</h3>

                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', $student->name) }}" required maxlength="255">
                        </div>

                        <div class="form-group">
                            <label for="course">Course</label>
                            <select name="course" id="course" required>
                                <option value="">Select Course</option>
                                <option value="Computer Science" {{ old('course', $student->course) == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                <option value="Information Technology" {{ old('course', $student->course) == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                <option value="Business Administration" {{ old('course', $student->course) == 'Business Administration' ? 'selected' : '' }}>Business Administration</option>
                                <option value="Accounting" {{ old('course', $student->course) == 'Accounting' ? 'selected' : '' }}>Accounting</option>
                                <option value="Engineering" {{ old('course', $student->course) == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                <option value="Education" {{ old('course', $student->course) == 'Education' ? 'selected' : '' }}>Education</option>
                                <option value="Nursing" {{ old('course', $student->course) == 'Nursing' ? 'selected' : '' }}>Nursing</option>
                                <option value="Psychology" {{ old('course', $student->course) == 'Psychology' ? 'selected' : '' }}>Psychology</option>
                                <option value="Marketing" {{ old('course', $student->course) == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="Finance" {{ old('course', $student->course) == 'Finance' ? 'selected' : '' }}>Finance</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="year_level">Semester</label>
                            <select name="year_level" id="year_level" required>
                                <option value="">Select semester</option>
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ (int)old('year_level', $student->year_level) === $i ? 'selected' : '' }}>
                                        Semester {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="bio">About Me</label>
                            <textarea name="bio" id="bio" maxlength="1000"
                                      placeholder="Tell us about yourself...">{{ old('bio', $student->bio) }}</textarea>
                            <p class="help-text" id="bio-help">Maximum 1000 characters</p>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Update Profile</button>
                        <a href="{{ route('complaints.index') }}" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const bio = document.getElementById('bio');
        const help = document.getElementById('bio-help');
        if (bio && help) {
            const maxLen = parseInt(bio.getAttribute('maxlength') || '1000', 10);
            const update = () => {
                const remaining = maxLen - bio.value.length;
                help.textContent = `${remaining} characters remaining`;
                help.style.color = remaining < 0 ? '#dc3545' :
                    remaining < 100 ? '#fd7e14' :
                        'var(--form-helper)';
            };
            bio.addEventListener('input', update);
            update();
        }
    </script>
@endpush
