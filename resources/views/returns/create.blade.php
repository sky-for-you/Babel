@extends('layouts.app')

@section('title', 'Tạo phiếu trả')
@section('page-name', 'Tạo phiếu trả')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Tiếp nhận trả sách</h3>
            <p class="text-muted mb-0">Ghi nhận sách độc giả trả lại thư viện</p>
        </div>
        <a href="{{ route('returns.index') }}" class="btn btn-secondary">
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

    @if($borrowings->isEmpty())
        <div class="alert alert-info d-flex align-items-center">
            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
            <div>
                <strong>Không có phiếu mượn nào cần trả.</strong>
                <div class="small">Tất cả sách đã được trả lại thư viện hoặc chưa có ai mượn.</div>
            </div>
        </div>
        <a href="{{ route('returns.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    @else
    <form action="{{ route('returns.store') }}" method="POST" id="returnForm">
        @csrf
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <strong><i class="bi bi-file-earmark-text me-1 text-primary"></i>Thông tin phiếu trả</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Phiếu mượn <span class="text-danger">*</span>
                        </label>
                        <select name="borrowing_id" id="borrowingSelect"
                                class="form-select @error('borrowing_id') is-invalid @enderror"
                                required>
                            <option value="">-- Tìm phiếu mượn theo mã / tên độc giả --</option>
                            @foreach($borrowings as $borrowing)
                                <option value="{{ $borrowing->id }}"
                                    data-borrow-date="{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('Y-m-d') }}"
                                    data-borrow-date-display="{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y') }}"
                                    data-due-date-display="{{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}"
                                    data-reader-code="{{ $borrowing->reader->reader_code }}"
                                    data-reader-name="{{ $borrowing->reader->reader_name }}"
                                    data-reader-phone="{{ $borrowing->reader->phone ?? '' }}"
                                    data-status="{{ $borrowing->status }}"
                                    {{ old('borrowing_id') == $borrowing->id ? 'selected' : '' }}>
                                    {{ $borrowing->borrowing_code }} — {{ $borrowing->reader->reader_name }}
                                    (Hạn: {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('borrowing_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="borrowingInfo" class="alert alert-info d-none mt-3 mb-0 py-2">
                            <div class="row small g-2">
                                <div class="col-md-4">
                                    <i class="bi bi-person-badge me-1"></i>
                                    <strong id="infoReader">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <i class="bi bi-calendar-check me-1"></i>
                                    Mượn: <span id="infoBorrowDate">—</span>
                                </div>
                                <div class="col-md-4">
                                    <i class="bi bi-calendar-x me-1"></i>
                                    Hạn: <span id="infoDueDate" class="fw-bold">—</span>
                                </div>
                            </div>
                            <div id="overdueWarning" class="alert alert-danger mt-2 mb-0 py-1 small d-none">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                <strong>Phiếu này đã quá hạn trả!</strong> Vui lòng kiểm tra kỹ trước khi nhận lại sách.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nhân viên nhận trả</label>
                        <input type="text" class="form-control bg-light"
                               value="{{ auth()->user()->name }}" disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Ngày trả <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               name="return_date"
                               id="returnDate"
                               class="form-control @error('return_date') is-invalid @enderror"
                               value="{{ old('return_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               required>
                        @error('return_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Ghi chú chung</label>
                        <input type="text" name="note" class="form-control"
                               placeholder="Ghi chú cho toàn phiếu trả (nếu có)..." value="{{ old('note') }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <strong><i class="bi bi-journal-check me-1 text-primary"></i>Danh sách sách cần trả</strong>
            </div>
            <div class="card-body">
                <div id="emptyMessage" class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i>
                    Vui lòng chọn phiếu mượn ở trên để hiển thị danh sách sách cần trả.
                </div>
                @foreach($borrowings as $borrowing)
                    <div class="borrowing-group" data-borrowing="{{ $borrowing->id }}" hidden>
                        <div class="alert alert-light border d-flex justify-content-between align-items-center">
                            <div>
                                <strong><i class="bi bi-file-earmark-text me-1 text-primary"></i>{{ $borrowing->borrowing_code }}</strong>
                                <span class="mx-2 text-muted">|</span>
                                <span><i class="bi bi-person me-1"></i>{{ $borrowing->reader->reader_name }}</span>
                            </div>
                            <span>{{ $borrowing->details->count() }} loại sách</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">Ảnh</th>
                                        <th>Tên sách</th>
                                        <th class="text-center" width="80">Đã mượn</th>
                                        <th class="text-center" width="80">Đã trả</th>
                                        <th class="text-center" width="100">Còn lại</th>
                                        <th style="width:200px">Số lượng trả lần này</th>
                                        <th style="width:150px">Tình trạng</th>
                                        <th>Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($borrowing->details as $detail)
                                        @php
                                            $returned = $detail->returnDetails->sum('quantity_returned');
                                            $remaining = $detail->quantity - $returned;
                                        @endphp
                                        @if($remaining > 0)
                                            <tr class="return-row">
                                                <td>
                                                    @if($detail->book && $detail->book->cover_image)
                                                        <img src="{{ asset('storage/' . $detail->book->cover_image) }}"
                                                             alt="Ảnh bìa"
                                                             class="rounded border"
                                                             style="height: 60px; width: 45px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                                                             style="height: 60px; width: 45px;">
                                                            <i class="bi bi-book text-muted"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong>{{ $detail->book->book_name ?? 'Sách không tồn tại' }}</strong>
                                                    @if($detail->book && $detail->book->author)
                                                        <div class="small text-muted">{{ $detail->book->author->author_name }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ $detail->quantity }}</td>
                                                <td class="text-center">{{ $returned }}</td>
                                                <td class="text-center">
                                                    <span>{{ $remaining }}</span>
                                                </td>
                                                <td>
                                                    <input type="hidden"
                                                           name="items[{{ $detail->id }}][borrowing_detail_id]"
                                                           value="{{ $detail->id }}"
                                                           disabled>
                                                    <div class="input-group">
                                                        <button type="button" class="btn btn-outline-secondary btn-minus" disabled>
                                                            <i class="bi bi-dash"></i>
                                                        </button>
                                                        <input type="number"
                                                               name="items[{{ $detail->id }}][quantity_returned]"
                                                               class="form-control text-center quantity-input"
                                                               min="0"
                                                               max="{{ $remaining }}"
                                                               value="{{ old('items.'.$detail->id.'.quantity_returned', $remaining) }}"
                                                               data-max="{{ $remaining }}"
                                                               disabled>
                                                        <button type="button" class="btn btn-outline-secondary btn-plus" disabled>
                                                            <i class="bi bi-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select name="items[{{ $detail->id }}][book_condition]"
                                                            class="form-select condition-select"
                                                            disabled>
                                                        <option value="Good">Tốt</option>
                                                        <option value="Damaged">Hư hỏng</option>
                                                        <option value="Lost">Bị mất</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text"
                                                           name="items[{{ $detail->id }}][note]"
                                                           class="form-control"
                                                           maxlength="500"
                                                           placeholder="VD: Rách bìa, ố vàng..."
                                                           disabled>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="card-footer bg-light py-3" id="summaryFooter" style="display: none;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Tổng cộng <strong id="totalBooks">0</strong> loại sách được trả
                    </span>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Lưu phiếu trả
            </button>
            <a href="{{ route('returns.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle me-1"></i> Hủy
            </a>
        </div>
    </form>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('js/returns-create.js') }}"></script>
@endsection