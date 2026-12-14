@extends('layouts.app')

@section('title', 'Chi tiết phiếu mượn')
@section('page-name', 'Chi tiết phiếu mượn')

@push('styles')
<style>
@media print {
    .sidebar, .sidebar-overlay, .top-navbar, .page-footer,
    .btn, .alert, .no-print { display: none !important; }
    .main-panel { margin-left: 0 !important; width: 100% !important; }
    .content-area { padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ccc !important; }
    body { background: #fff !important; font-size: 13px; }
    .print-header { display: block !important; text-align: center; margin-bottom: 16px; }
}
.print-header { display: none; }
</style>
@endpush

@section('content')

<div class="container-fluid">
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

    {{-- Header chỉ hiện khi in --}}
    <div class="print-header">
        <h4 class="fw-bold mb-1">THƯ VIỆN VKU</h4>
        <h5 class="mb-1">PHIẾU MƯỢN SÁCH</h5>
        <p class="mb-0 small">Mã phiếu: <strong>{{ $borrowing->borrowing_code }}</strong></p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Chi tiết phiếu mượn</h3>
            <p class="text-muted mb-0">
                Mã phiếu: <strong class="text-primary">{{ $borrowing->borrowing_code }}</strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-dark" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> In phiếu
            </button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong>Thông tin phiếu mượn</strong>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted">Mã phiếu mượn</small>
                    <div class="fw-semibold">{{ $borrowing->borrowing_code }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Độc giả</small>
                    <div class="fw-semibold">
                        {{ $borrowing->reader->reader_name }}
                        ({{ $borrowing->reader->reader_code }})
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Nhân viên lập phiếu</small>
                    <div>{{ $borrowing->user->name ?? 'Không xác định' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Ngày mượn</small>
                    <div>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y') }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Hạn trả</small>
                    <div class="fw-semibold text-danger">
                        {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Trạng thái</small>
                    <div>
                        @switch($borrowing->status)
                            @case('Borrowing')
                                <span class="badge bg-primary">Đang mượn</span> @break
                            @case('PartiallyReturned')
                                <span class="badge bg-warning text-dark">Trả một phần</span> @break
                            @case('Completed')
                                <span class="badge bg-success">Đã hoàn trả</span> @break
                            @case('Cancelled')
                                <span class="badge bg-secondary">Đã hủy</span> @break
                        @endswitch
                    </div>
                </div>
                <div class="col-12">
                    <small class="text-muted">Ghi chú</small>
                    <div>{{ $borrowing->note ?: 'Không có ghi chú' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <strong>Danh sách sách trong phiếu mượn</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">STT</th>
                            <th>Tên sách</th>
                            <th class="text-center">Số lượng mượn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowing->details as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($detail->book)
                                        <a href="{{ route('books.show', $detail->book->id) }}"
                                           class="text-decoration-none fw-semibold text-dark link-hover">
                                            {{ $detail->book->book_name }}
                                        </a>
                                    @else
                                        <span class="text-muted">Sách không tồn tại</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $detail->quantity }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    Không có chi tiết sách.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="2" class="text-end fw-bold">Tổng số lượng:</td>
                            <td class="text-center fw-bold">
                                {{ $borrowing->details->sum('quantity') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection