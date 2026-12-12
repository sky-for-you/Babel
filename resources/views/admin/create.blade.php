@extends('layouts.app')

@section('title', 'Thêm người dùng')
@section('page-name', 'Thêm người dùng')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3>Thêm tài khoản mới</h3>
        <p class="text-muted">
            Nhập thông tin tài khoản người dùng
        </p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.users.store') }}"
                  method="POST">
                @csrf
                @include('admin.form')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Lưu tài khoản
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-secondary">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
