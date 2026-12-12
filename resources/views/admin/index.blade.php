@extends('layouts.app')

@section('title', 'Quản lý người dùng')
@section('page-name', 'Quản lý người dùng')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Quản lý người dùng</h3>
            <p class="text-muted">Quản lý tài khoản Admin và Thủ thư</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            Thêm tài khoản
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.users.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Nhập tên hoặc email cần tìm..."
                               value="{{ request('keyword') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="role_id" class="form-select">
                            <option value="">Tất cả vai trò</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    @selected(request('role_id') == $role->id)>
                                    {{ $role->role_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            <option value="Active"
                                @selected(request('status') == 'Active')>
                                Hoạt động
                            </option>
                            <option value="Inactive"
                                @selected(request('status') == 'Inactive')>
                                Đã khóa
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Tìm kiếm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th width="180">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td>
                                    <span>{{ $user->name }}</span>
                                    @if(auth()->id() === $user->id)
                                        <span>(Bạn)</span>
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role?->role_name === 'Admin')
                                        <span>Admin</span>
                                    @elseif($user->role?->role_name === 'Thủ Thư')
                                        <span>Thủ Thư</span>
                                    @else
                                        <span>Chưa phân quyền</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->status === 'Active')
                                        <span>Hoạt động</span>
                                    @else
                                        <span>Đã khóa</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                           class="btn btn-outline-info btn-sm"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                           class="btn btn-outline-warning btn-sm"
                                           title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('admin.users.toggleStatus', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Bạn có chắc chắn muốn thay đổi trạng thái tài khoản này?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-outline-secondary btn-sm"
                                                        title="{{ $user->status === 'Active' ? 'Khóa' : 'Mở khóa' }}">
                                                    <i class="bi {{ $user->status === 'Active' ? 'bi-lock' : 'bi-unlock' }}"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm"
                                                        title="Xóa">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Không tìm thấy tài khoản nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection