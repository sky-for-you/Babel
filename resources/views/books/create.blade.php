@extends('layouts.app')

@section('title', 'Thêm sách')
@section('page-name', 'Thêm sách')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Thêm sách mới</h3>
        <p class="text-muted">Nhập thông tin sách mới vào hệ thống</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('books.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tên sách <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="book_name"
                           class="form-control @error('book_name') is-invalid @enderror"
                           value="{{ old('book_name') }}"
                           placeholder="Ví dụ: Lập trình">
                    @error('book_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Danh mục <span class="text-danger">*</span>
                        </label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Tác giả <span class="text-danger">*</span>
                        </label>
                        <select name="author_id"
                                class="form-select @error('author_id') is-invalid @enderror">
                            <option value="">-- Chọn tác giả --</option>
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}"
                                    {{ old('author_id') == $author->id ? 'selected' : '' }}>
                                    {{ $author->author_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('author_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Nhà xuất bản <span class="text-danger">*</span>
                        </label>
                        <select name="publisher_id"
                                id="publisher_id"
                                class="form-select @error('publisher_id') is-invalid @enderror"
                                {{ old('is_self_published') ? 'disabled' : '' }}>
                            <option value="">-- Chọn nhà xuất bản --</option>
                            @foreach($publishers as $publisher)
                                <option value="{{ $publisher->id }}"
                                    {{ old('publisher_id') == $publisher->id ? 'selected' : '' }}>
                                    {{ $publisher->publisher_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('publisher_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox"
                               name="is_self_published"
                               id="is_self_published"
                               class="form-check-input"
                               value="1"
                               {{ old('is_self_published') ? 'checked' : '' }}
                               onchange="togglePublisher()">
                        <label class="form-check-label fw-semibold" for="is_self_published">
                            Tự xuất bản
                        </label>
                    </div>
                </div>
                <div class="row">    
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Ngày xuất bản</label>
                        <input type="date"
                               name="published_date"
                               class="form-control @error('published_date') is-invalid @enderror"
                               value="{{ old('published_date') }}"
                               max="{{ date('Y-m-d') }}">
                        @error('published_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ảnh bìa sách</label>
                    <input type="file"
                           name="cover_image"
                           id="cover_image"
                           class="form-control @error('cover_image') is-invalid @enderror"
                           accept="image/*"
                           onchange="previewCover(event)">
                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        Định dạng JPG, PNG, WEBP. Tối đa 5MB.
                    </small>
                    <div class="mt-3">
                        <img id="coverPreview" src="" alt="Xem trước ảnh bìa"
                             class="rounded border d-none"
                             style="max-height: 220px;">
                    </div>
                </div>      
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tổng số lượng <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="total_quantity"
                               class="form-control @error('total_quantity') is-invalid @enderror"
                               value="{{ old('total_quantity', 0) }}"
                               placeholder="Ví dụ: 100"
                               min="0">
                        @error('total_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Số lượng còn <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="available_quantity"
                               class="form-control @error('available_quantity') is-invalid @enderror"
                               value="{{ old('available_quantity', 0) }}"
                               placeholder="Ví dụ: 80"
                               min="0">
                        @error('available_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Mô tả</label>
                    <textarea name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Nhập nội dung mô tả sách...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Lưu sách
                    </button>
                    <a href="{{ route('books.index') }}"
                       class="btn btn-secondary">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function togglePublisher() {
    const cb = document.getElementById('is_self_published');
    const sel = document.getElementById('publisher_id');
    if (!cb || !sel) return;
    if (cb.checked) {
        sel.value = '';
        sel.disabled = true;
    } else {
        sel.disabled = false;
    }
}
function previewCover(event) {
    const file = event.target.files[0];
    const img = document.getElementById('coverPreview');
    if (file) {
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
    }
}
document.addEventListener('DOMContentLoaded', togglePublisher);
</script>
@endsection