<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản lý thư viện')</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
<div class="app-wrapper">
    <div class="sidebar-overlay" id="sidebarOverlay">
    </div>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <a target="_blank" href="{{ asset('storage/images/logo.webp') }}">
                    <img src="{{ asset('storage/images/logo.webp')}}" alt="Logo Babel">
                </a>
            </div>
            <span>Babel</span>
            <button type="button"
                    class="sidebar-close"
                    id="sidebarClose"
                    aria-label="Đóng menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="sidebar-menu">
            <p class="menu-heading">TRANG CHỦ</p>
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid menu-icon"></i>
                <span>Dashboard</span>
            </a>
            <p class="menu-heading">QUẢN LÝ THƯ VIỆN</p>
            @php
                $isBookMenuActive = request()->routeIs(
                    'categories.*',
                    'authors.*',
                    'publishers.*',
                    'books.*'
                );
            @endphp
            <div class="menu-group">
                <button type="button"
                        id="bookMenuToggle"
                        class="sidebar-link menu-toggle {{ $isBookMenuActive ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        data-bs-target="#bookMenu"
                        aria-expanded="{{ $isBookMenuActive ? 'true' : 'false' }}"
                        aria-controls="bookMenu">
                    <i class="bi bi-book menu-icon"></i>
                    <span>Quản lý sách</span>
                    <i class="bi bi-chevron-down ms-auto menu-chevron"></i>
                </button>
                <div class="collapse {{ $isBookMenuActive ? 'show' : '' }}"
                     id="bookMenu">
                    <div class="submenu">
                        <a href="{{ route('books.index') }}"
                           class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-bookmark menu-icon"></i>
                            <span>Ấn phẩm</span>
                        </a>
                        <a href="{{ route('categories.index') }}"
                           class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags menu-icon"></i>
                            <span>Thể loại</span>
                        </a>
                        <a href="{{ route('authors.index') }}"
                           class="sidebar-link {{ request()->routeIs('authors.*') ? 'active' : '' }}">
                            <i class="bi bi-person-lines-fill menu-icon"></i>
                            <span>Tác giả</span>
                        </a>
                        <a href="{{ route('publishers.index') }}"
                           class="sidebar-link {{ request()->routeIs('publishers.*') ? 'active' : '' }}">
                            <i class="bi bi-building menu-icon"></i>
                            <span>Nhà xuất bản</span>
                        </a>
                    </div>
                </div>
            </div>
            <a href="{{ route('readers.index') }}"
               class="sidebar-link {{ request()->routeIs('readers.*') ? 'active' : '' }}">
                <i class="bi bi-people menu-icon"></i>
                <span>Độc giả</span>
            </a>
            <a href="{{ route('borrowings.index') }}"
               class="sidebar-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right menu-icon"></i>
                <span>Quản lý mượn trả</span>
            </a>
            <a href="{{ route('returns.index') }}"
               class="sidebar-link {{ request()->routeIs('returns.*') ? 'active' : '' }}">
               <i class="bi bi-journal-check menu-icon"></i>
               <span>Quản lý trả sách</span>
            </a>
            @auth
                @if(auth()->user()->hasRole('Admin'))
                    <p class="menu-heading">HỆ THỐNG</p>
                    <a href="{{ route('admin.users.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear menu-icon"></i>
                        <span>Quản lý người dùng</span>
                    </a>
                @endif
            @endauth
            <p class="menu-heading">TÀI KHOẢN</p>
            @auth
                <form action="{{ route('logout') }}"
                      method="POST"
                      id="logout-form">
                    @csrf
                    <button type="submit" class="sidebar-link">
                        <i class="bi bi-box-arrow-right menu-icon"></i>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="sidebar-link">
                    <i class="bi bi-box-arrow-in-right menu-icon"></i>
                    <span>Đăng nhập</span>
                </a>
                <a href="{{ route('register') }}" class="sidebar-link">
                    <i class="bi bi-person-plus menu-icon"></i>
                    <span>Đăng ký</span>
                </a>
            @endauth
        </div>
        <div class="sidebar-footer">
            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="admin-details">
                <strong>
                    {{ auth()->user()->name ?? 'Administrator' }}
                </strong>
                <small>
                    {{ auth()->user()->role->role_name ?? 'Chưa phân quyền' }}
                </small>
            </div>
        </div>
    </aside>
    <div class="main-panel">
        <nav class="top-navbar">
            <div class="navbar-left">
                <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Mở menu">
                    <i class="bi bi-list"></i>
                </button>
                <div class="breadcrumb-area">
                    <span class="text-muted">Trang chủ</span>
                    <span class="mx-2">/</span>
                    <strong>@yield('page-name', 'Dashboard')</strong>
                </div>
            </div>
            <div class="admin-info d-flex align-items-center gap-3">
                @auth
                    <div>
                        <span class="text-success">●</span>
                        {{ auth()->user()->name }}
                        <small class="text-muted">
                            ({{ auth()->user()->role->role_name ?? 'Chưa phân quyền' }})
                        </small>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="btn btn-outline-primary btn-sm">
                        Đăng nhập
                    </a>
                @endauth
            </div>
        </nav>
        <main class="content-area">
            @yield('content')
        </main>
        <footer class="page-footer">
            © {{ date('Y') }} Library Management
            - Hệ thống quản lý thư viện
        </footer>
    </div>
</div>
@stack('scripts') 
</body>
</html>