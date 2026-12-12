@extends('layouts.app')

@section('title', 'Sửa người dùng')
@section('page-name', 'Sửa người dùng')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3>Cập nhật tài khoản</h3>
        <p class="text-muted">
            Chỉnh sửa thông tin người dùng
        </p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.users.update', $user->id) }}"
                  method="POST">
                @csrf
                @method('PUT')
                @include('admin.form')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Cập nhật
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
