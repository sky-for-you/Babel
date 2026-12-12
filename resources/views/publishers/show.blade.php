@extends('layouts.app')

@section('title', 'Chi tiết nhà xuất bản')
@section('page-name', 'Chi tiết nhà xuất bản')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Chi tiết nhà xuất bản</h3>
        <a href="{{ route('publishers.index') }}"
           class="btn btn-secondary">
            Quay lại
        </a>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="text-muted">Mã nhà xuất bản</label>
                <h5>{{ $publisher->id }}</h5>
            </div>
            <hr>
            <div class="mb-3">
                <label class="text-muted">Tên nhà xuất bản</label>
                <h5>{{ $publisher->publisher_name }}</h5>
            </div>
            <hr>
            <div class="mb-3">
                <label class="text-muted">Địa chỉ</label>
                <p>{{ $publisher->address ?: 'Chưa có địa chỉ' }}</p>
            </div>
            <hr>
            <div class="mb-3">
                <label class="text-muted">Số điện thoại</label>
                <p>{{ $publisher->phone ?: 'Chưa có số điện thoại' }}</p>
            </div>
            <hr>
            <div class="mb-3">
                <label class="text-muted">Email</label>
                <p>{{ $publisher->email ?: 'Chưa có email' }}</p>
            </div>
            <hr>
            <a href="{{ route('publishers.edit', $publisher->id) }}"
               class="btn btn-warning">
                Chỉnh sửa
            </a>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <strong>
                Sách của nhà xuất bản
            </strong>
            <span>
                {{ $publisher->books->count() }} cuốn
            </span>
        </div>
        <div class="card-body p-0">
            @if($publisher->books->isEmpty())
                <div class="text-center text-muted py-5">
                    Nhà xuất bản này hiện chưa có sách nào.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" width="60">STT</th>
                                <th width="70">Ảnh</th>
                                <th>Tên sách</th>
                                <th>Tác giả</th>
                                <th>Danh mục</th>
                                <th>Ngày xuất bản</th>
                                <th class="text-center">Còn lại</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($publisher->books->sortBy('book_name') as $i => $book)
                                <tr>
                                    <td class="ps-3">{{ $i + 1 }}</td>
                                    <td>
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                                 alt="{{ $book->book_name }}"
                                                 class="rounded border"
                                                 style="height: 56px; width: 42px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                                                 style="height: 56px; width: 42px;">
                                                <i class="bi bi-book text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('books.show', $book->id) }}"
                                           class="text-decoration-none text-dark link-hover fw-semibold">
                                            {{ $book->book_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('authors.show', $book->author_id) }}"
                                           class="text-decoration-none text-dark link-hover fw-semibold">
                                            {{ $book->author->author_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('categories.show', $book->category_id) }}"
                                           class="text-decoration-none text-dark link-hover fw-semibold">
                                            {{ $book->category->category_name ?? '—' }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $book->published_date?->format('d/m/Y') ?? '—' }}
                                    </td>
                                    <td class="text-center">
                                        <span>
                                            {{ $book->available_quantity }} / {{ $book->total_quantity }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('books.show', $book->id) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="Chi tiết sách">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection