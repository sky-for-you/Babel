@extends('layouts.app')

@section('title', 'Chi tiết phiếu trả')
@section('page-name', 'Chi tiết phiếu trả')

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
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div class="print-header">
        <h4 class="fw-bold mb-1">Thư viện Babel</h4>
        <h5 class="mb-1">Phiếu trả sách</h5>
        <p class="mb-0 small">Mã phiếu: <strong>{{ $return->return_code }}</strong></p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Chi tiết phiếu trả</h3>
            <p class="text-muted mb-0">
                Mã phiếu: <strong class="text-success">{{ $return->return_code }}</strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-dark" onclick="window.print()">
                In phiếu
            </button>
            <a href="{{ route('returns.index') }}" class="btn btn-secondary">
                Quay lại
            </a>
        </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong>Thông tin phiếu trả</strong>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted">Mã phiếu trả</small>
                    <div class="fw-semibold">{{ $return->return_code }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Mã phiếu mượn</small>
                    <div class="fw-semibold">{{ $return->borrowing->borrowing_code }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Độc giả</small>
                    <div>{{ $return->borrowing->reader->reader_name }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Nhân viên nhận trả</small>
                    <div>{{ $return->user->name ?? 'Không xác định' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Ngày trả</small>
                    <div class="fw-semibold text-success">
                        {{ \Carbon\Carbon::parse($return->return_date)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Trạng thái phiếu mượn</small>
                    <div>
                        @if($return->borrowing->status === 'Completed')
                            <span>Đã hoàn thành</span>
                        @elseif($return->borrowing->status === 'PartiallyReturned')
                            <span>Trả một phần</span>
                        @else
                            <span>Đang mượn</span>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <small class="text-muted">Ghi chú</small>
                    <div>{{ $return->note ?: 'Không có ghi chú' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <strong>Chi tiết sách trả</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">STT</th>
                            <th>Tên sách</th>
                            <th class="text-center">Số lượng trả</th>
                            <th>Tình trạng</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($return->details as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($detail->borrowingDetail && $detail->borrowingDetail->book)
                                        <a href="{{ route('books.show', $detail->borrowingDetail->book->id) }}"
                                           class="text-decoration-none fw-semibold text-dark link-hover">
                                            {{ $detail->borrowingDetail->book->book_name }}
                                        </a>
                                    @else
                                        <span class="text-muted">Không xác định</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span>{{ $detail->quantity_returned }}</span>
                                </td>
                                <td>
                                    @switch($detail->book_condition)
                                        @case('Good')
                                            <span>Tốt</span> @break
                                        @case('Damaged')
                                            <span>Hư hỏng</span> @break
                                        @case('Lost')
                                            <span>Bị mất</span> @break
                                    @endswitch
                                </td>
                                <td>{{ $detail->note ?: '---' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="2" class="text-end fw-bold">Tổng số lượng trả:</td>
                            <td class="text-center fw-bold">
                                {{ $return->details->sum('quantity_returned') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection