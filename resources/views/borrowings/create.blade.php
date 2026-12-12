@extends('layouts.app')

@section('title', 'Tạo phiếu mượn')
@section('page-name', 'Tạo phiếu mượn')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Lập phiếu mượn sách</h3>
            <p class="text-muted mb-0">Chọn độc giả, sau đó chọn sách cần mượn</p>
        </div>
        <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong><i class="bi bi-exclamation-triangle-fill me-1"></i>Vui lòng kiểm tra lại:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($readers->isEmpty())
        <div class="alert alert-warning">
            <i class="bi bi-info-circle me-1"></i>
            Chưa có độc giả nào đang hoạt động. Vui lòng thêm hoặc kích hoạt độc giả trước.
        </div>
    @endif
    @if($books->isEmpty())
        <div class="alert alert-warning">
            <i class="bi bi-info-circle me-1"></i>
            Hiện không có sách nào còn số lượng trong kho.
        </div>
    @endif
    <form action="{{ route('borrowings.store') }}" method="POST" id="borrowForm">
        @csrf
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <strong>
                    <i class="bi bi-file-earmark-text me-1 text-primary"></i>
                    Thông tin phiếu mượn
                </strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Độc giả <span class="text-danger">*</span>
                        </label>
                        <select name="reader_id" id="readerSelect"
                                class="form-select @error('reader_id') is-invalid @enderror"
                                required>
                            <option value="">-- Tìm độc giả theo tên / mã / SĐT --</option>
                            @foreach($readers as $reader)
                                <option value="{{ $reader->id }}"
                                    data-code="{{ $reader->reader_code }}"
                                    data-phone="{{ $reader->phone ?? '' }}"
                                    data-email="{{ $reader->email ?? '' }}"
                                    {{ old('reader_id') == $reader->id ? 'selected' : '' }}>
                                    {{ $reader->reader_code }} — {{ $reader->reader_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('reader_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="readerInfo" class="alert alert-info d-none mt-3 mb-0 py-2">
                            <div class="row small">
                                <div class="col-md-4">
                                    <i class="bi bi-person-badge me-1"></i>
                                    <strong id="infoCode">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <i class="bi bi-telephone me-1"></i>
                                    <span id="infoPhone">—</span>
                                </div>
                                <div class="col-md-4">
                                    <i class="bi bi-envelope me-1"></i>
                                    <span id="infoEmail">—</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nhân viên lập phiếu</label>
                        <input type="text" class="form-control bg-light"
                               value="{{ auth()->user()->name }}" disabled>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Ngày mượn <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="borrow_date" id="borrowDate"
                               class="form-control @error('borrow_date') is-invalid @enderror"
                               value="{{ old('borrow_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               required>
                        @error('borrow_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Hạn trả <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="due_date" id="dueDate"
                               class="form-control @error('due_date') is-invalid @enderror"
                               value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}"
                               min="{{ date('Y-m-d') }}"
                               required>
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Mặc định 14 ngày kể từ ngày mượn</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Ghi chú</label>
                        <input type="text" name="note" class="form-control"
                               placeholder="Ghi chú (nếu có)..." value="{{ old('note') }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <strong><i class="bi bi-book me-1 text-primary"></i>Danh sách sách mượn</strong>
                    <span class="badge bg-secondary ms-2" id="totalRows">0</span>
                </div>
                <button type="button" id="addBook"
                        class="btn btn-sm btn-outline-primary"
                        {{ $books->isEmpty() ? 'disabled' : '' }}>
                    <i class="bi bi-plus-circle me-1"></i> Thêm sách
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0" id="bookTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px">Ảnh</th>
                                <th>Tên sách</th>
                                <th style="width:180px">Số lượng</th>
                                <th style="width:80px" class="text-center">Xoá</th>
                            </tr>
                        </thead>
                        <tbody id="bookList">
                            @php
                                $oldItems = old('items', [['book_id' => '', 'quantity' => 1]]);
                            @endphp
                            @foreach($oldItems as $index => $item)
                                <tr class="book-row">
                                    <td>
                                        <img src=""
                                             alt="Ảnh bìa"
                                             class="book-cover rounded border d-none"
                                             style="width: 45px; height: 60px; object-fit: cover;">
                                        <div class="book-cover-placeholder bg-light rounded border d-flex align-items-center justify-content-center text-muted"
                                             style="width: 45px; height: 60px;">
                                            <i class="bi bi-book"></i>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="items[{{ $index }}][book_id]"
                                                class="form-select book-select @error('items.'.$index.'.book_id') is-invalid @enderror"
                                                required>
                                            <option value="">-- Chọn sách --</option>
                                            @foreach($books as $book)
                                                <option value="{{ $book->id }}"
                                                    data-stock="{{ $book->available_quantity }}"
                                                    data-cover="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}"
                                                    data-author="{{ $book->author->author_name ?? '' }}"
                                                    data-category="{{ $book->category->category_name ?? '' }}"
                                                    {{ ($item['book_id'] ?? '') == $book->id ? 'selected' : '' }}>
                                                    {{ $book->book_name }}
                                                    @if($book->author)
                                                        ({{ $book->author->author_name }})
                                                    @endif
                                                    — Còn {{ $book->available_quantity }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="book-meta text-muted d-none"></small>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <button type="button" class="btn btn-outline-secondary btn-minus">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number"
                                                   name="items[{{ $index }}][quantity]"
                                                   class="form-control text-center quantity-input"
                                                   min="0"
                                                   value="{{ $item['quantity'] ?? 1 }}"
                                                   required>
                                            <button type="button" class="btn btn-outline-secondary btn-plus">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                        <small class="text-muted stock-info"></small>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger remove-book">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="alert alert-light border mt-3 mb-0 small">
                    <i class="bi bi-lightbulb me-1 text-warning"></i>
                    Lưu ý: Không chọn trùng sách trong cùng phiếu. Hệ thống sẽ tự kiểm tra tồn kho khi lưu.
                </div>
            </div>
            <div class="card-footer bg-light py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Tổng cộng <strong id="totalBooks">0</strong> loại sách
                    </span>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mb-4">
            <button type="submit"
                    class="btn btn-primary px-4"
                    {{ $readers->isEmpty() || $books->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-save me-1"></i> Lưu phiếu mượn
            </button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle me-1"></i> Hủy
            </a>
        </div>
    </form>
</div>
<template id="bookRowTemplate">
    <tr class="book-row">
        <td>
            <img src="" alt="Ảnh bìa" class="book-cover rounded border d-none"
                 style="width: 45px; height: 60px; object-fit: cover;">
            <div class="book-cover-placeholder bg-light rounded border d-flex align-items-center justify-content-center text-muted"
                 style="width: 45px; height: 60px;">
                <i class="bi bi-book"></i>
            </div>
        </td>
        <td>
            <select name="items[__INDEX__][book_id]" class="form-select book-select" required>
                <option value="">-- Chọn sách --</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}"
                        data-stock="{{ $book->available_quantity }}"
                        data-cover="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}"
                        data-author="{{ $book->author->author_name ?? '' }}"
                        data-category="{{ $book->category->category_name ?? '' }}">
                        {{ $book->book_name }}
                        @if($book->author)
                            ({{ $book->author->author_name }})
                        @endif
                        — Còn {{ $book->available_quantity }}
                    </option>
                @endforeach
            </select>
            <small class="book-meta text-muted d-none"></small>
        </td>
        <td>
            <div class="input-group">
                <button type="button" class="btn btn-outline-secondary btn-minus">
                    <i class="bi bi-dash"></i>
                </button>
                <input type="number" name="items[__INDEX__][quantity]"
                       class="form-control text-center quantity-input"
                       min="1" value="1" required>
                <button type="button" class="btn btn-outline-secondary btn-plus">
                    <i class="bi bi-plus"></i>
                </button>
            </div>
            <small class="text-muted stock-info"></small>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger remove-book">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    </tr>
</template>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('js/borrows-create.js') }}"></script>
@endsection