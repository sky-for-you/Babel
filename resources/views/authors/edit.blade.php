@extends('layouts.app')

@section('title', 'Sửa tác giả')
@section('page-name', 'Sửa tác giả')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3>Cập nhật tác giả</h3>
        <p class="text-muted">Chỉnh sửa thông tin tác giả</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('authors.update', $author->id) }}"
                  method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tên tác giả <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="author_name"
                           class="form-control @error('author_name') is-invalid @enderror"
                           value="{{ old('author_name', $author->author_name) }}">
                    @error('author_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Mô tả
                    </label>
                    <textarea name="description"
                              rows="5"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $author->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Cập nhật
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
