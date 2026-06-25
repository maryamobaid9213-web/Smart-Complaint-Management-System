@extends('layouts.app-sidebar')

@section('title', 'Manage Staff')

@push('styles')
    @include('admin.partials._admin_table_styles')
@endpush

@section('content')
    <div class="form-container admin-manage-staff">
        @if (session('success'))
            <p class="admin-page-intro" style="color: #15803d; font-weight: 600;">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="admin-page-intro" style="color: #b91c1c;">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h3 class="admin-page-intro panel-section-heading panel-section-heading--tight">Add new staff</h3>

        <form method="post" action="{{ route('admin.staff.add') }}" class="admin-settings__stack staff-form staff-form--full" style="margin-bottom: 2rem;">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="name" class="admin-settings__dt"><strong>Full Name</strong></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="email" class="admin-settings__dt"><strong>Email</strong></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="phone" class="admin-settings__dt"><strong>Phone</strong></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="position" class="admin-settings__dt"><strong>Position</strong></label>
                        <input type="text" id="position" name="position" value="{{ old('position') }}"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="department" class="admin-settings__dt"><strong>Department</strong></label>
                        <select id="department" name="department" class="staff-form__control staff-form__select">
                            <option value="">Select department (optional)</option>
                            @foreach (\App\Models\User::staffDepartmentOptions() as $deptValue => $deptLabel)
                                <option value="{{ $deptValue }}" {{ old('department') === $deptValue ? 'selected' : '' }}>{{ $deptLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="gender" class="admin-settings__dt"><strong>Gender</strong></label>
                        <select id="gender" name="gender" required class="staff-form__control staff-form__select">
                            <option value="">Select…</option>
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="password" class="admin-settings__dt"><strong>Password</strong></label>
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-settings__field">
                        <label for="password_confirmation" class="admin-settings__dt"><strong>Confirm password</strong></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                            class="admin-settings__input staff-form__control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn-primary-custom" style="margin-top: 0.25rem;">Add Staff</button>
                </div>
            </div>
        </form>

        <div class="complaints-table-section admin-manage-staff__table-wrap">
            <h3 class="panel-section-heading">Staff list</h3>
            <table class="admin-manage-staff__table">
                <colgroup>
                    <col class="admin-manage-staff__col-no">
                    <col>
                    <col>
                    <col>
                    <col>
                    <col>
                    <col class="admin-manage-staff__col-gender">
                    <col class="admin-manage-staff__col-actions">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col" class="admin-manage-staff__col-no">No.</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Position</th>
                        <th scope="col">Department</th>
                        <th scope="col" class="admin-manage-staff__col-gender">Gender</th>
                        <th scope="col" class="actions-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($staff as $member)
                        @php
                            $g = strtolower(trim((string) ($member->gender ?? '')));
                            $genderLabel = in_array($g, ['male', 'm'], true)
                                ? 'Male'
                                : (in_array($g, ['female', 'f'], true) ? 'Female' : '—');
                        @endphp
                        <tr>
                            <td class="admin-manage-staff__col-no">{{ $loop->iteration }}</td>
                            <td>{{ $member->name ?? '—' }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone ?? '—' }}</td>
                            <td>{{ $member->position ?? '—' }}</td>
                            <td>{{ $member->department ?? '—' }}</td>
                            <td class="admin-manage-staff__col-gender">{{ $genderLabel }}</td>
                            <td class="actions-col">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.staff.edit', $member) }}" class="btn-edit">Edit</a>
                                    <form method="post" action="{{ route('admin.staff.destroy', $member) }}" class="action-buttons__form" onsubmit="return confirm('Remove this staff?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="no-data">No staff yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
