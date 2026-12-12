<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập - Quản lý thư viện</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
     @vite(['resources/css/login.css'])   
</head>
<body>
<div class="login-wrapper">
    <div class="login-left">
        <div class="login-form">
            <h2>Đăng nhập</h2>
            <p class="login-subtitle">
                Chào mừng bạn đến với hệ thống quản lý thư viện!
            </p>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Nhập địa chỉ email"
                           required
                           autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Nhập mật khẩu"
                           required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox"
                        name="remember"
                        id="remember"
                        class="form-check-input"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                        Ghi nhớ đăng nhập
                        </label>
                    </div>
                </div>  
                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Đăng nhập
                </button>
            </form>
            <div class="text-center mt-4">
            </div>
        </div>
    </div>
    <div class="login-right">
        <div class="library-info">
            <h3>
                <i class="bi bi-book-half me-2"></i>
                Quản lý thư viện
            </h3>
            <p>
                Copyright © 2026 Hệ thống quản lý thư viện
            </p>
        </div>
    </div>
</div>
</body>
</html>
