@extends('layouts.app-sidebar')

@section('title', 'Edit Staff')

@push('styles')
    @include('admin.partials._admin_table_styles')
@endpush

@section('content')
    <div class="form-container">
        <p class="admin-page-intro"><a href="{{ route('admin.staff') }}">← Back to Manage Staff</a></p>

        @if ($errors->any())
            <div class="admin-page-intro" style="color: #b91c1c;">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ route('admin.staff.update', $staff) }}" class="admin-settings__stack staff-form" style="margin-top: 1rem;">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="name" class="admin-settings__dt"><strong>Full Name</strong></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $staff->name) }}" required
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="email" class="admin-settings__dt"><strong>Email</strong></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $staff->email) }}" required
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="phone" class="admin-settings__dt"><strong>Phone</strong></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $staff->phone) }}"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="position" class="admin-settings__dt"><strong>Position</strong></label>
                        <input type="text" id="position" name="position" value="{{ old('position', $staff->position) }}"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="department" class="admin-settings__dt"><strong>Department</strong></label>
                        <select id="department" name="department" class="staff-form__control staff-form__select">
                            <option value="">— None —</option>
                            @foreach (\App\Models\User::staffDepartmentOptions() as $deptValue => $deptLabel)
                                <option value="{{ $deptValue }}" {{ old('department', $staff->department) === $deptValue ? 'selected' : '' }}>{{ $deptLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="gender" class="admin-settings__dt"><strong>Gender</strong></label>
                        <select id="gender" name="gender" required class="staff-form__control staff-form__select">
                            <option value="male" {{ old('gender', $staff->gender) === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $staff->gender) === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="password" class="admin-settings__dt"><strong>New password</strong> <span style="font-weight: 400; color: #64748b;">(optional)</span></label>
                        <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Leave blank to keep current"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="password_confirmation" class="admin-settings__dt"><strong>Confirm new password</strong></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Repeat new password if changing"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="action-btn view-btn" style="display: inline-block; width: auto; margin-top: 0.25rem;">Update</button>
                </div>
            </div>
        </form>
    </div>
@endsection
