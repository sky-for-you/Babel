@extends('layouts.app')

@section('title', 'Quản lý tác giả')
@section('page-name', 'Quản lý tác giả')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Quản lý tác giả</h3>
            <p class="text-muted">Quản lý thông tin các tác giả trong thư viện</p>
        </div>
        <a href="{{ route('authors.create') }}" class="btn btn-primary">
            Thêm tác giả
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
            <form action="{{ route('authors.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Nhập tên tác giả cần tìm..."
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
                            <th>Tên tác giả</th>
                            <th>Mô tả</th>
                            <th>Ngày tạo</th>
                            <th width="140">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($authors as $index => $author)
                            <tr>
                                <td>{{ $authors->firstItem() + $index }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $author->author_name }}</span>
                                </td>
                                <td>
                                    {{ $author->description
                                        ? \Illuminate\Support\Str::limit($author->description, 80)
                                        : 'Chưa có mô tả' }}
                                </td>
                                <td>
                                    {{ $author->created_at?->format('d/m/Y') }}
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('authors.show', $author->id) }}"
                                           class="btn btn-outline-info btn-sm"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('authors.edit', $author->id) }}"
                                           class="btn btn-outline-warning btn-sm"
                                           title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('authors.destroy', $author->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa tác giả này?')">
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
                                <td colspan="5" class="text-center text-muted py-4">
                                    Không tìm thấy tác giả nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $authors->links() }}
            </div>
        </div>
    </div>
</div>
@endsection