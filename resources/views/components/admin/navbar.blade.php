<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row mb-5 navBar">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start" id="bg-logo">
        <div class="me-2">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
                <span class="icon-menu"></span>
            </button>
        </div>
        <div>
            <a class="navbar-brand brand-logo" href="{{ route('dashboard.index') }}">
                <!-- <img src="{{ asset('image/main-logo-plates.png') }}" id="logo" alt="logo" /> -->
                <img src="{{ asset('image/logo-documentos.png') }}" id="logo">
                <!-- Delícias & Serviços -->
            </a>
            <a class="navbar-brand brand-logo-mini" href="{{ route('dashboard.index') }}">
                {{-- <img src="{{ asset('image/logo.png') }}" id="logo2" alt="logo" /> --}}
            </a>
        </div>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-top navBar">
        <ul class="navbar-nav">
            <li class="nav-item fw-semibold d-none d-lg-block ms-0">
                <h1 class="welcome-text">Olá, <span class="text-black fw-bold">{{ Auth::user()->name }}</span></h1>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item d-none d-lg-block">
                <div id="datepicker-popup" class="input-group date datepicker navbar-date-picker">
                    <span class="input-group-addon input-group-prepend border-right">
                        <span class="icon-calendar input-group-text calendar-icon"></span>
                    </span>
                    <input type="text" class="form-control date-value">
                </div>
            </li>
            <li class="nav-item">
                <form class="search-form" action="#">
                    <i class="icon-search"></i>
                    <input type="search" class="form-control" placeholder="Search Here" title="Search here">
                </form>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
                    <i class="icon-bell"></i>
                    <span class="count"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="notificationDropdown" id="userNotifications">
                    <a class="dropdown-item py-3 border-bottom text-dark" href="{{ route('notifications.index') }}">
                        <i class="dropdown-item-icon mdi mdi-bell-badge text-dark me-2"></i>
                        <p class="mb-0 fw-medium float-start">Notificações </p>
                        <span class="badge badge-pill badge-primary ">Ver todas</span>
                    </a>
                </div>
            </li>
            @php
            $user = Auth::user();
            $initials = collect(explode(' ', $user->name))->map(fn($n) => strtoupper($n[0]))->join('');
            @endphp

            <li class="nav-item dropdown d-none d-lg-block user-dropdown">
                <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-xs rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:32px; height:32px;">
                        {{ $initials }}
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown" id="userProfile">
                    <div class="dropdown-header text-center">
                        <div class="avatar-md rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold mx-auto" style="width:60px; height:60px; font-size:24px;">
                            {{ $initials }}
                        </div>
                        <p class="mb-1 mt-3 fw-semibold">{{ $user->name }}</p>
                    </div>
                    <a class="dropdown-item text-dark">
                        <i class="dropdown-item-icon mdi mdi-account-outline text-dark me-2"></i>
                        Meu Perfil
                        <span class="badge badge-pill badge-danger">1</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="dropdown-item text-dark" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="dropdown-item-icon mdi mdi-power text-dark me-2"></i>
                            Saír
                        </a>
                    </form>
                </div>
            </li>

        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>