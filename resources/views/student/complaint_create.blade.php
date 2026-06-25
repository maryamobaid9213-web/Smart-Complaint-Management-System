{{-- Developed by Maryam --}}
@extends('layouts.app-sidebar')

@section('title', 'Submit Complaint')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/student-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student/complaint-form.css') }}">
@endpush

@section('content')
    <div class="form-container">
        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <!-- Complaint Submission Form -->
        <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @auth
                @if(auth()->user()->isStudent())
                    <!-- Student ID display for authenticated users -->
                    <div class="form-group">
                        <label>Registration number</label>
                        <div class="student-id-display">{{ auth()->user()->student_id }}</div>
                        <div class="form-helper">This is automatically filled from your account</div>
                    </div>
                @endif
            @else
                <!-- For backward compatibility with non-authenticated users -->
                <div class="form-group">
                    <label for="student_id">Student ID</label>
                    <input type="text" name="student_id" id="student_id" value="{{ old('student_id', $studentId ?? '') }}" required>
                </div>
            @endauth

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required maxlength="255">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select name="category" id="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="Academic" {{ old('category') == 'Academic' ? 'selected' : '' }}>Academic</option>
                    <option value="Facilities" {{ old('category') == 'Facilities' ? 'selected' : '' }}>Facilities</option>
                    <option value="IT" {{ old('category') == 'IT' ? 'selected' : '' }}>IT Services</option>
                    <option value="Security" {{ old('category') == 'Security' ? 'selected' : '' }}>Security</option>
                    <option value="Food Services" {{ old('category') == 'Food Services' ? 'selected' : '' }}>Food Services</option>
                    <option value="Maintenance" {{ old('category') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="Library" {{ old('category') == 'Library' ? 'selected' : '' }}>Library</option>
                    <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                <div class="form-helper">Pick the category that fits best.</div>
            </div>

            <div class="form-group">
                <label for="priority">Priority Level</label>
                <select name="priority" id="priority" required>
                    <option value="">-- Select Priority --</option>
                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                </select>
                <div class="form-helper">How urgent is this complaint?</div>
            </div>

            <div class="form-group">
                <label for="photo">Photo (optional)</label>
                <!-- Custom file input -->
                <label class="file-label" for="photo">Choose File</label>
                <input type="file" name="photo" id="photo" accept="image/*" style="display: none;" onchange="updateFileName()">
                <span class="selected-file" id="selectedFile">No file chosen</span>
                <div class="form-helper">Accepted formats: JPG, PNG, GIF (Max: 5MB)</div>
                
                <!-- Image preview section -->
                <div class="image-preview" id="imagePreview" style="display: none;">
                    <img id="previewImg" src="" alt="Preview" style="max-width: 300px; max-height: 200px; border: 1px solid var(--form-border); border-radius: 4px; margin-top: 10px;">
                    <button type="button" onclick="removeImage()" style="display: block; margin-top: 8px; padding: 4px 8px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8em;">Remove Image</button>
                </div>
            </div>

            <div class="form-group">
                <button type="submit">Submit Complaint</button>
            </div>
        </form>

        <div class="form-footer">
            <a href="{{ route('complaints.index') }}">&larr; Back to My Complaints</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function updateFileName() {
            var input = document.getElementById('photo');
            var fileLabel = document.getElementById('selectedFile');
            var imagePreview = document.getElementById('imagePreview');
            var previewImg = document.getElementById('previewImg');

            if (input.files.length > 0) {
                var file = input.files[0];
                fileLabel.textContent = file.name;

                if (file.type.startsWith('image/')) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        imagePreview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    imagePreview.style.display = 'none';
                }
            } else {
                fileLabel.textContent = "No file chosen";
                imagePreview.style.display = 'none';
            }
        }

        function removeImage() {
            var input = document.getElementById('photo');
            var fileLabel = document.getElementById('selectedFile');
            var imagePreview = document.getElementById('imagePreview');

            input.value = '';
            fileLabel.textContent = "No file chosen";
            imagePreview.style.display = 'none';
        }
    </script>
@endpush
