{{--
    Profile picture: hidden file input, clickable preview, AJAX upload/delete.
    Expects: $updateUrl, $deleteUrl, $imageUrl (nullable), $initials (string)
--}}
@php
    $hasImage = !empty($imageUrl);
    $initials = $initials ?? 'U';
@endphp
<div
    class="profile-picture-upload"
    data-profile-upload-root
    data-update-url="{{ $updateUrl }}"
    data-delete-url="{{ $deleteUrl }}"
    data-initials="{{ e($initials) }}"
>
    <input
        type="file"
        class="profile-picture-upload__input"
        name="avatar"
        accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
        aria-hidden="true"
        tabindex="-1"
    >

    <div
        class="profile-picture-upload__preview"
        data-profile-preview
        role="button"
        tabindex="0"
        aria-label="Choose profile photo"
    >
        @if ($hasImage)
            <img
                src="{{ $imageUrl }}"
                alt=""
                class="profile-picture-upload__img"
                data-profile-preview-img
                width="160"
                height="160"
            >
        @else
            <div class="profile-picture-upload__placeholder" data-profile-preview-placeholder>
                <span>{{ $initials }}</span>
            </div>
        @endif
    </div>

    <div class="profile-picture-upload__actions">
        <button type="button" class="profile-picture-upload__btn" data-profile-choose-upload>
            Upload
        </button>
        <button
            type="button"
            class="profile-picture-upload__btn"
            data-profile-delete
            @if (!$hasImage) hidden @endif
        >
            Remove
        </button>
    </div>

    <p class="profile-picture-upload__hint">Click the photo or Upload to choose an image. It saves automatically.</p>
    <p class="profile-picture-upload__status" data-profile-status hidden></p>
</div>

@once
    @push('scripts')
        <script src="{{ asset('js/profile-picture-upload.js') }}"></script>
    @endpush
@endonce
