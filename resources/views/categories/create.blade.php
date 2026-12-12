@extends('layouts.app')

@section('title', 'Thêm danh mục')
@section('page-name', 'Thêm danh mục')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Thêm danh mục sách</h3>
        <p class="text-muted">Nhập thông tin danh mục mới</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('categories.store') }}"
                  method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tên danh mục <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="category_name"
                           class="form-control @error('category_name') is-invalid @enderror"
                           value="{{ old('category_name') }}"
                           placeholder="Ví dụ: Công nghệ thông tin">
                    @error('category_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Mô tả</label>
                    <textarea name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Nhập mô tả danh mục...">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Lưu danh mục
                    </button>
                    <a href="{{ route('categories.index') }}"
                       class="btn btn-secondary">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection