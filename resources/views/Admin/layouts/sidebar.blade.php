<!-- <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    <img src="assets/images/faces/face1.jpg" alt="profile" />
                    <span class="login-status online"></span>
                    
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">David Grey. H</span>
                    <span class="text-secondary text-small">Project Manager</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>
        
    </ul>
</nav> -->
@php
$user = auth()->user();
$role = $user->role;
// Admin sees every menu; other roles only their own.
$is = fn (string ...$roles) => $role === 'admin' || in_array($role, $roles, true);
@endphp

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="{{ route('profile.edit') }}" class="nav-link">
                <div class="nav-profile-image">
                    <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="profile" />
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">{{ $user->name }}</span>
                    <span class="text-secondary text-small">{{ ucfirst($role) }}</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>

        <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        @if ($is('reception'))
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Tokens</span>
                <i class="mdi mdi-ticket menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Appointments</span>
                <i class="mdi mdi-calendar-check menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Emergency Bill</span>
                <i class="mdi mdi-ambulance menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Camps</span>
                <i class="mdi mdi-flag menu-icon"></i>
            </a>
        </li>
        @endif

        @if ($role === 'doctor' || ($role === 'admin' && $user->doctor_id))
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">My Patients</span>
                <i class="mdi mdi-stethoscope menu-icon"></i>
            </a>
        </li>
        @endif

        @if ($is('reception', 'lab'))
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Lab / Ultrasound Bill</span>
                <i class="mdi mdi-flask menu-icon"></i>
            </a>
        </li>
        @endif

        @if ($is('lab', 'doctor'))
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Reports</span>
                <i class="mdi mdi-file-document menu-icon"></i>
            </a>
        </li>
        @endif

        @if ($is('pharmacy'))
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Prescriptions</span>
                <i class="mdi mdi-pill menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Stock</span>
                <i class="mdi mdi-package-variant menu-icon"></i>
            </a>
        </li>
        @endif

        @if ($is('reception', 'doctor', 'lab'))
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Patients</span>
                <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>
        </li>
        @endif

        @if ($role === 'admin')
        <li class="nav-item {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('doctors.index') }}">
                <span class="menu-title">Doctors</span>
                <i class="mdi mdi-hospital menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Rates</span>
                <i class="mdi mdi-cash menu-icon"></i>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('staff.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('staff.index') }}">
                <span class="menu-title">Staff</span>
                <i class="mdi mdi-account-key menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Daily Closing</span>
                <i class="mdi mdi-chart-bar menu-icon"></i>
            </a>
        </li>
        @endif
    </ul>
</nav>