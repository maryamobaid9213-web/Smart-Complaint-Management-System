{{-- Developed by Maryam --}}
@extends('layouts.app-sidebar')

@section('title', 'Edit Complaint')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/student-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student/complaint-form.css') }}">
@endpush

@section('content')
    <div class="form-container">
        <div class="form-header">
            <p>Update your complaint details below</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('complaints.update', $complaint->complaint_id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="student_id" value="{{ $studentId }}">
            <input type="hidden" name="category" value="{{ $complaint->category }}">
            <input type="hidden" name="priority" value="{{ $complaint->priority }}">

            <div class="form-group">
                <label for="title">Complaint Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $complaint->title) }}" required maxlength="255">
            </div>

            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" required rows="6">{{ old('description', $complaint->description) }}</textarea>
            </div>

            @if($complaint->photo)
            <div class="form-group">
                <label>Current Photo</label>
                <div class="current-photo">
                    <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Current complaint photo" style="max-width: 300px; max-height: 200px; border: 1px solid var(--form-border); border-radius: 4px; display: block; margin-bottom: 8px;">
                    <p style="color: var(--color-text-light); font-size: 0.9em; margin: 0;">Upload a new photo to replace the current one</p>
                </div>
            </div>
            @endif

            <div class="form-group">
                <label for="photo">{{ $complaint->photo ? 'Replace Photo' : 'Add Photo' }} (Optional)</label>
                <!-- Custom file input -->
                <label class="file-label" for="photo">Choose File</label>
                <input type="file" id="photo" name="photo" accept="image/*" style="display: none;" onchange="updateFileName()">
                <span class="selected-file" id="selectedFile">No file chosen</span>
                <div class="form-helper">Supported formats: JPEG, PNG, JPG, GIF (Max: 5MB)</div>
                
                <!-- New image preview section -->
                <div class="image-preview" id="imagePreview" style="display: none;">
                    <img id="previewImg" src="" alt="New image preview" style="max-width: 300px; max-height: 200px; border: 1px solid var(--form-border); border-radius: 4px; margin-top: 10px;">
                    <button type="button" onclick="removeImage()" style="display: block; margin-top: 8px; padding: 4px 8px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8em;">Remove New Image</button>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-filter">Update Complaint</button>
                <a href="{{ route('complaints.show', ['complaint' => $complaint->complaint_id, 'student_id' => $studentId]) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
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
