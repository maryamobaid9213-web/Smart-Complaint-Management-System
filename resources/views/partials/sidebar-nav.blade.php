@php
    $sidebarUser = auth()->user();
    $isStudent = auth()->user()->isStudent();
    $isAdmin = auth()->user()->isAdmin();
    $isStaff = auth()->user()->isStaff();
    $profileRoute = $isStudent
        ? route('profile')
        : ($isStaff ? route('staff.profile') : route('admin.profile'));
    $homeRoute = $isStudent ? route('dashboard') : ($isStaff ? route('staff.dashboard') : route('admin.dashboard'));
    $profileImage = $sidebarUser->profile_image_url;
    $profileInitials = $sidebarUser->initials;
    $panelLabel = $isStudent ? 'Student panel' : ($isStaff ? 'Staff panel' : 'Admin panel');

    $studentActive = [
        'dashboard' => request()->routeIs('dashboard'),
        'complaints.create' => request()->routeIs('complaints.create'),
        'complaints.index' => request()->routeIs(
            'complaints.index',
            'complaints.show',
            'complaints.edit',
            'complaints.update'
        ),
        'track' => request()->routeIs('track', 'track.check'),
        'notifications' => request()->routeIs('student.notifications'),
        'profile' => request()->routeIs('profile'),
        'settings' => request()->routeIs('settings'),
    ];

    $adminDashboardActive = request()->routeIs('admin.dashboard');
    $adminManageActive = request()->routeIs(
        'admin.manage',
        'admin.complaint.detail',
        'admin.complaint.assign',
        'admin.complaint.update'
    );
    $adminAssignActive = request()->routeIs('admin.assign', 'admin.complaint.assign');
    $adminUpdateActive = request()->routeIs('admin.update', 'admin.complaint.update');
    $adminReportsActive = request()->routeIs('admin.reports');
    $adminSettingsActive = request()->routeIs('admin.settings');
    $adminNotificationsActive = request()->routeIs('admin.notifications');
    $adminRegistrationsActive = request()->routeIs('admin.registrations', 'admin.registrations.add');
    $adminStaffActive = request()->routeIs(
        'admin.staff',
        'admin.staff.add',
        'admin.staff.edit',
        'admin.staff.update',
        'admin.staff.destroy'
    );
    $staffDashboardActive = request()->routeIs('staff.dashboard');
    $staffAssignedActive = request()->routeIs('staff.assigned', 'staff.complaints.view');
    $staffUpdateStatusActive = request()->routeIs('staff.update-status.page', 'staff.complaints.edit', 'staff.complaints.update');
    $staffProfileActive = request()->routeIs('staff.profile', 'staff.profile.avatar');
    $staffNotificationsActive = request()->routeIs('staff.notifications');
@endphp

<aside class="app-sidebar" aria-label="Main navigation">
    <div class="app-sidebar__header">
        <a href="{{ $homeRoute }}" class="app-sidebar__brand">
            <span class="app-sidebar__brand-text">Complaint Hub</span>
        </a>
    </div>

    <a href="{{ $profileRoute }}" class="app-sidebar__profile-anchor" aria-label="Open profile settings" title="Open profile settings">
        @if ($profileImage)
            <img src="{{ $profileImage }}" alt="Profile photo" class="app-sidebar__avatar-image">
      @else
    @php
        $colors = ['#e74c3c','#e67e22','#f39c12','#27ae60','#16a085','#2980b9','#8e44ad','#c0392b','#1abc9c','#d35400'];
        $colorIndex = array_sum(array_map('ord', str_split($sidebarUser->name ?? 'A'))) % count($colors);
        $avatarColor = $colors[$colorIndex];
    @endphp
    <span class="app-sidebar__avatar-fallback" style="background-color: {{ $avatarColor }} !important;">
        {{ $profileInitials }}
    </span>
@endif
    </a>
    <p class="app-sidebar__user-name">{{ $sidebarUser->name ?: $sidebarUser->email }}</p>
    <p class="app-sidebar__panel-label" aria-label="Panel type">{{ strtoupper($panelLabel) }}</p>

    @if ($isStudent)
        <nav class="app-sidebar__nav" aria-label="Student">
            <a href="{{ route('dashboard') }}" class="app-sidebar__link app-sidebar__link--dashboard {{ $studentActive['dashboard'] ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'home'])
                <span class="app-sidebar__link-text">Dashboard</span>
            </a>
            <a href="{{ route('complaints.create') }}" class="app-sidebar__link app-sidebar__link--complaints {{ $studentActive['complaints.create'] ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'plus-circle'])
                <span class="app-sidebar__link-text">File Complaint</span>
            </a>
            <a href="{{ route('complaints.index') }}" class="app-sidebar__link app-sidebar__link--complaints {{ $studentActive['complaints.index'] ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'list-bullet'])
                <span class="app-sidebar__link-text">My Complaints</span>
            </a>
            @if (Route::has('track'))
                <a href="{{ route('track') }}" class="app-sidebar__link app-sidebar__link--track {{ $studentActive['track'] ? 'is-active' : '' }}">
                    @include('partials.sidebar-icon', ['name' => 'magnifying-glass'])
                    <span class="app-sidebar__link-text">Track Complaint</span>
                </a>
            @else
                <a href="#" class="app-sidebar__link app-sidebar__link--placeholder" aria-disabled="true" onclick="event.preventDefault();">
                    @include('partials.sidebar-icon', ['name' => 'magnifying-glass'])
                    <span class="app-sidebar__link-text">Track Complaint</span>
                </a>
            @endif
            <a href="{{ route('student.notifications') }}" class="app-sidebar__link app-sidebar__link--notifications {{ $studentActive['notifications'] ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'bell'])
                <span class="app-sidebar__link-text">Notifications</span>
                @if(($studentUnreadCount ?? 0) > 0)
                    <span class="notification-badge">
                        {{ $studentUnreadCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('profile') }}" class="app-sidebar__link app-sidebar__link--profile {{ $studentActive['profile'] ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'user'])
                <span class="app-sidebar__link-text">Profile</span>
            </a>
            <a href="{{ route('settings') }}" class="app-sidebar__link app-sidebar__link--settings {{ $studentActive['settings'] ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'cog'])
                <span class="app-sidebar__link-text">Settings</span>
            </a>
        </nav>
    @elseif ($isAdmin)
        <nav class="app-sidebar__nav" aria-label="Admin">
            <a href="{{ route('admin.dashboard') }}" class="app-sidebar__link app-sidebar__link--dashboard {{ $adminDashboardActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'home'])
                <span class="app-sidebar__link-text">Dashboard</span>
            </a>
            <a href="{{ route('admin.notifications') }}" class="app-sidebar__link app-sidebar__link--notifications {{ $adminNotificationsActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'bell'])
                <span class="app-sidebar__link-text">Notifications</span>
                @if(($unreadCount ?? 0) > 0)
                    <span class="notification-badge">{{ $unreadCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.manage') }}" class="app-sidebar__link app-sidebar__link--complaints {{ $adminManageActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'clipboard-document-list'])
                <span class="app-sidebar__link-text">Manage Complaints</span>
            </a>
            <a href="{{ route('admin.assign') }}" class="app-sidebar__link {{ $adminAssignActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'user-plus'])
                <span class="app-sidebar__link-text">Assign Complaint</span>
            </a>
            <a href="{{ route('admin.update') }}" class="app-sidebar__link {{ $adminUpdateActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'arrow-path'])
                <span class="app-sidebar__link-text">Update Status</span>
            </a>
            <a href="{{ route('admin.reports') }}" class="app-sidebar__link {{ $adminReportsActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'chart-bar'])
                <span class="app-sidebar__link-text">Reports</span>
            </a>
            <a href="{{ route('admin.registrations') }}" class="app-sidebar__link {{ $adminRegistrationsActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'clipboard-document-list'])
                <span class="app-sidebar__link-text">Manage Registrations</span>
            </a>
            <a href="{{ route('admin.staff') }}" class="app-sidebar__link {{ $adminStaffActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'user'])
                <span class="app-sidebar__link-text">Manage Staff</span>
            </a>
            <a href="{{ route('admin.settings') }}" class="app-sidebar__link app-sidebar__link--settings {{ $adminSettingsActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'cog'])
                <span class="app-sidebar__link-text">Settings</span>
            </a>
        </nav>
    @elseif ($isStaff)
        <nav class="app-sidebar__nav" aria-label="Staff">
            <a href="{{ route('staff.dashboard') }}" class="app-sidebar__link app-sidebar__link--dashboard {{ $staffDashboardActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'home'])
                <span class="app-sidebar__link-text">Dashboard</span>
            </a>
            <a href="{{ route('staff.assigned') }}" class="app-sidebar__link app-sidebar__link--complaints {{ $staffAssignedActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'clipboard-document-list'])
                <span class="app-sidebar__link-text">Assigned Complaints</span>
            </a>
            <a href="{{ route('staff.update-status.page') }}" class="app-sidebar__link {{ $staffUpdateStatusActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'arrow-path'])
                <span class="app-sidebar__link-text">Update Status</span>
            </a>
            <a href="{{ route('staff.profile') }}" class="app-sidebar__link app-sidebar__link--profile {{ $staffProfileActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'user'])
                <span class="app-sidebar__link-text">Profile</span>
            </a>
            <a href="{{ route('staff.notifications') }}" class="app-sidebar__link app-sidebar__link--notifications {{ $staffNotificationsActive ? 'is-active' : '' }}">
                @include('partials.sidebar-icon', ['name' => 'bell'])
                <span class="app-sidebar__link-text">Notifications</span>
                @if(($staffUnreadCount ?? 0) > 0)
                    <span class="notification-badge">{{ $staffUnreadCount }}</span>
                @endif
            </a>
        </nav>
    @endif

    <div class="app-sidebar__logout">
        <form method="POST" action="{{ route('logout') }}" class="app-sidebar__logout-form">
            @csrf
            <button type="submit" class="app-sidebar__logout-btn" aria-label="Log out">
                <i class="fas fa-sign-out-alt app-sidebar__logout-fa" aria-hidden="true"></i>
                <span class="app-sidebar__logout-text">Logout</span>
            </button>
        </form>
    </div>
</aside>
