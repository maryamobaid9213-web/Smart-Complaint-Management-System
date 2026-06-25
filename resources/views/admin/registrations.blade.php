@extends('layouts.app-sidebar')

@section('title', 'Manage Registration Numbers')

@push('styles')
    @include('admin.partials._admin_table_styles')
@endpush

@section('content')
    <div class="form-container">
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

        <h3 class="panel-section-heading panel-section-heading--tight">Add registration number</h3>

        <form method="post" action="{{ route('admin.registrations.add') }}" class="admin-settings__stack" style="margin-bottom: 1.5rem;">
            @csrf
            <div class="admin-settings__field">
                <label for="registration_number" class="admin-settings__dt">Registration number</label>
                <input
                    type="text"
                    id="registration_number"
                    name="registration_number"
                    value="{{ old('registration_number') }}"
                    required
                    class="admin-settings__input"
                    style="width: 100%; max-width: 24rem; padding: 0.5rem 0.65rem; border: 1px solid #e2e8f0; border-radius: 8px;"
                >
            </div>
            <button type="submit" class="btn-primary-custom" style="margin-top: 0.35rem;">Add</button>
        </form>

        <div class="complaints-table-section">
            <h3 class="panel-section-heading">Valid registration numbers</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Registration Number</th>
                        <th>Status</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $reg)
                        <tr>
                            <td>{{ $reg->id }}</td>
                            <td>{{ $reg->registration_number }}</td>
                            <td>
                                @if ($reg->is_used)
                                    Used
                                @else
                                    Unused
                                @endif
                            </td>
                            <td>{{ $reg->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="no-data">No registration numbers yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
