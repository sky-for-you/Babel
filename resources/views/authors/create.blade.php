@extends('layouts.app')

@section('title', 'Thêm tác giả')
@section('page-name', 'Thêm tác giả')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3>Thêm tác giả</h3>
        <p class="text-muted">Nhập thông tin tác giả mới</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('authors.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">
                        Tên tác giả <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="author_name"
                           class="form-control @error('author_name') is-invalid @enderror"
                           value="{{ old('author_name') }}"
                           placeholder="Nhập tên tác giả...">
                    @error('author_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">
                        Mô tả
                    </label>
                    <textarea name="description"
                              rows="5"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Nhập mô tả về tác giả...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Lưu tác giả
                    </button>
                    <a href="{{ route('authors.index') }}"
                       class="btn btn-secondary">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
