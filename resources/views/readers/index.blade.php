@extends('layouts.app')

@section('title', 'Quản lý độc giả')
@section('page-name', 'Quản lý độc giả')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Quản lý độc giả</h3>
            <p class="text-muted">Quản lý thông tin độc giả thư viện</p>
        </div>
        <a href="{{ route('readers.create') }}" class="btn btn-primary">
            Thêm độc giả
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
            <form action="{{ route('readers.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Tìm theo mã, tên, số điện thoại hoặc email..."
                               value="{{ $keyword }}">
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
                            <th>Mã độc giả</th>
                            <th>Họ tên</th>
                            <th>Giới tính</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <th>Trạng thái</th>
                            <th width="140">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($readers as $index => $reader)
                            <tr>
                                <td>{{ $readers->firstItem() + $index }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $reader->reader_code }}</span>
                                </td>
                                <td>{{ $reader->reader_name }}</td>
                                <td>{{ $reader->gender ?: 'Chưa cập nhật' }}</td>
                                <td>{{ $reader->phone ?: '---' }}</td>
                                <td>{{ $reader->email ?: '---' }}</td>
                                <td>
                                    @if($reader->status === 'Active')
                                        <span>Hoạt động</span>
                                    @else
                                        <span>Ngừng hoạt động</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('readers.show', $reader->id) }}"
                                           class="btn btn-outline-info btn-sm"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('readers.edit', $reader->id) }}"
                                           class="btn btn-outline-warning btn-sm"
                                           title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('readers.destroy', $reader->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa độc giả này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm"
                                                    title="Xóa">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Không tìm thấy độc giả nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $readers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection