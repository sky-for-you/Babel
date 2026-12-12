@extends('layouts.app')

@section('title', 'Quản lý sách')
@section('page-name', 'Quản lý sách')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Quản lý sách</h3>
            <p class="text-muted">Danh sách sách trong thư viện</p>
        </div>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            Thêm sách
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
            <form action="{{ route('books.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               value="{{ $keyword }}"
                               placeholder="Tìm kiếm theo tên sách">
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
                            <th width="80">Ảnh</th>
                            <th>Tên sách</th>
                            <th>Danh mục</th>
                            <th>Tác giả</th>
                            <th>Nhà xuất bản</th>
                            <th>Ngày xuất bản</th>
                            <th>Số lượng</th>
                            <th>Còn lại</th>
                            <th width="140">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $index => $book)
                            <tr>
                                <td>{{ $books->firstItem() + $index }}</td>
                                <td>
                                    @if($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                                             alt="{{ $book->book_name }}"
                                             class="rounded border"
                                             style="height: 56px; width: 42px; object-fit: cover;">
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('books.show', $book->id) }}"
                                       class="text-decoration-none text-dark link-hover fw-semibold">
                                         {{ $book->book_name }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('categories.show', $book->category_id) }}"
                                       class="text-decoration-none text-dark link-hover fw-semibold">
                                        {{ $book->category->category_name }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('authors.show', $book->author_id) }}"
                                       class="text-decoration-none text-dark link-hover fw-semibold">
                                        {{ $book->author->author_name }}
                                    </a>
                                </td>
                                <td>
                                    @if($book->is_self_published)
                                        <span class="text-muted fst-italic">
                                            Tự xuất bản
                                        </span>
                                    @else
                                        <a href="{{ route('publishers.show', $book->publisher_id) }}"
                                           class="text-decoration-none text-dark link-hover fw-semibold">
                                            {{ $book->publisher->publisher_name ?? '—' }}
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $book->published_date?->format('d/m/Y') }}</td>
                                <td>{{ $book->total_quantity }}</td>
                                <td>{{ $book->available_quantity }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('books.show', $book->id) }}"
                                           class="btn btn-outline-info btn-sm"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('books.edit', $book->id) }}"
                                           class="btn btn-outline-warning btn-sm"
                                           title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('books.destroy', $book->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa sách này không?')">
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
                                <td colspan="10" class="text-center text-muted">
                                    Không tìm thấy sách nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</div>
@endsection