@extends('layouts.app')

@section('title', 'Chi tiết người dùng')
@section('page-name', 'Chi tiết người dùng')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Chi tiết tài khoản</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
                <i></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                Quay lại
            </a>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted d-block">Mã tài khoản</small>
                    <span>{{ $user->id }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Họ và tên</small>
                    <span>{{ $user->name }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Email</small>
                    <span>{{ $user->email }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Vai trò</small>
                    @if($user->role?->role_name === 'Admin')
                        <span>Admin</span>
                    @elseif($user->role?->role_name === 'Thủ Thư')
                        <span>Thủ Thư</span>
                    @else
                        <span>Chưa phân quyền</span>
                    @endif
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Trạng thái</small>
                    @if($user->status === 'Active')
                        <span>Hoạt động</span>
                    @else
                        <span>Đã khóa</span>
                    @endif
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Ngày tạo</small>
                    <span>{{ $user->created_at?->format('d/m/Y H:i') }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Cập nhật lần cuối</small>
                    <span>{{ $user->updated_at?->format('d/m/Y H:i') ?? 'Chưa cập nhật' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection