@extends('layouts.app')

@section('title', 'Chi tiết tác giả')
@section('page-name', 'Chi tiết tác giả')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Chi tiết tác giả</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('authors.edit', $author->id) }}" class="btn btn-warning">
                Chỉnh sửa
            </a>
            <a href="{{ route('authors.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted d-block">Mã tác giả</small>
                    <span class="fw-semibold">{{ $author->id }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Tên tác giả</small>
                    <span class="fw-semibold">{{ $author->author_name }}</span>
                </div>
                <div class="col-12">
                    <small class="text-muted d-block">Mô tả</small>
                    <span style="white-space: pre-line">{{ $author->description ?: 'Chưa có mô tả' }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6>Sách của tác giả</h6>
                <div>
                    @php $selfCount = $author->books->where('is_self_published', true)->count(); @endphp
                    @if($selfCount > 0)
                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 ms-1">
                            {{ $selfCount }} Tự xuất bản
                        </span>
                    @endif
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">STT</th>
                            <th width="70">Ảnh</th>
                            <th>Tên sách</th>
                            <th>Danh mục</th>
                            <th>Nhà xuất bản</th>
                            <th>Ngày xuất bản</th>
                            <th class="text-center">Còn lại</th>
                            <th width="80" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($author->books->sortBy('book_name') as $i => $book)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    @if($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                            alt="Bìa" class="rounded border" style="height: 56px; width: 42px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="height: 56px; width: 42px;">
                                            <i class="bi bi-book text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('books.show', $book->id) }}" 
                                        class="text-decoration-none fw-semibold text-dark link-hover">
                                    {{ $book->book_name }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('categories.show', $book->category_id) }}" 
                                        class="text-decoration-none fw-semibold text-dark link-hover">
                                        {{ $book->category->category_name ?? '—' }}
                                    </a>
                                </td>
                                <td>
                                    @if($book->is_self_published)
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                            Tự xuất bản
                                        </span>
                                    @else
                                    <a href="{{ route('publishers.show', $book->publisher_id) }}" 
                                        class="text-decoration-none text-dark link-hover fw-semibold">
                                        {{ $book->publisher->publisher_name ?? '—' }}
                                    </a>
                                    @endif
                                </td>
                                <td>{{ $book->published_date?->format('d/m/Y') ?? '—' }}</td>
                                <td class="text-center">{{ $book->available_quantity }} / {{ $book->total_quantity }}</td>
                                <td class="text-center"><a href="{{ route('books.show', $book->id) }}" 
                                    class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Tác giả này chưa có sách nào trong hệ thống.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection