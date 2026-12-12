@extends('layouts.app')

@section('title', 'Quản lý nhà xuất bản')
@section('page-name', 'Quản lý nhà xuất bản')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Quản lý nhà xuất bản</h3>
            <p class="text-muted">Quản lý thông tin các nhà xuất bản</p>
        </div>
        <a href="{{ route('publishers.create') }}" class="btn btn-primary">
            Thêm nhà xuất bản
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
            <form action="{{ route('publishers.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Nhập tên, email hoặc số điện thoại..."
                               value="{{ request('keyword') }}">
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
                            <th>Tên nhà xuất bản</th>
                            <th>Địa chỉ</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <th width="140">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($publishers as $index => $publisher)
                            <tr>
                                <td>{{ $publishers->firstItem() + $index }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $publisher->publisher_name }}</span>
                                </td>
                                <td>{{ $publisher->address ?? '---' }}</td>
                                <td>{{ $publisher->phone ?? '---' }}</td>
                                <td>{{ $publisher->email ?? '---' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('publishers.show', $publisher->id) }}"
                                           class="btn btn-outline-info btn-sm"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('publishers.edit', $publisher->id) }}"
                                           class="btn btn-outline-warning btn-sm"
                                           title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('publishers.destroy', $publisher->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa nhà xuất bản này?')">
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
                                <td colspan="6" class="text-center text-muted py-4">
                                    Không tìm thấy nhà xuất bản nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $publishers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection