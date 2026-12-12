@extends('layouts.app')

@section('title', 'Chi tiết sách')
@section('page-name', 'Chi tiết sách')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Chi tiết sách</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
                Chỉnh sửa
            </a>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
    
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @if($book->cover_image)
                <div class="text-center mb-4">
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Ảnh bìa" class="img-fluid rounded shadow-sm border" style="max-height: 360px;">
                </div>
            @endif
            
            <div class="row g-4 mt-2">
                <div class="col-md-6">
                    <small class="text-muted d-block">Mã sách</small>
                    <span class="fw-semibold">{{ $book->id }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Tên sách</small>
                    <span class="fw-semibold">{{ $book->book_name }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Danh mục</small>
                    <a href="{{ route('categories.show', $book->category_id) }}" class="text-decoration-none text-dark link-hover fw-semibold">
                        {{ $book->category->category_name }}
                    </a>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Tác giả</small>
                    <a href="{{ route('authors.show', $book->author_id) }}" class="text-decoration-none text-dark link-hover fw-semibold">
                        {{ $book->author->author_name }}
                    </a>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Nhà xuất bản</small>
                    @if($book->is_self_published)
                        <span>
                            Tự xuất bản
                        </span>
                    @else
                        <a href="{{ route('publishers.show', $book->publisher_id) }}" class="text-decoration-none text-dark link-hover fw-semibold">
                            {{ $book->publisher->publisher_name ?? '—' }}
                        </a>
                    @endif
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Ngày xuất bản</small>
                    <span class="fw-semibold">{{ $book->published_date?->format('d/m/Y') ?: 'Chưa có thông tin' }}</span>
                </div>
                
                <div class="col-12">
                    <div class="p-3 bg-light rounded border d-flex justify-content-around text-center mt-2">
                        <div>
                            <small class="text-muted d-block mb-1">Tổng số lượng</small>
                            <h4 class="fw-bold text-dark mb-0">{{ $book->total_quantity }}</h4>
                        </div>
                        <div class="border-start"></div>
                        <div>
                            <small class="text-muted d-block mb-1">Số lượng còn lại</small>
                            <h4 class="fw-bold text-dark mb-0">{{ $book->available_quantity }}</h4>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 mt-3">
                    <small class="text-muted d-block mb-2">Mô tả</small>
                    <div class="p-3 bg-light rounded border" style="white-space: pre-line;">{{ $book->description ?: 'Chưa có mô tả' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection