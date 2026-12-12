@extends('layouts.app')

@section('title', 'Chi tiết phiếu mượn')
@section('page-name', 'Chi tiết phiếu mượn')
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Chi tiết phiếu mượn</h3>
            <p class="text-muted mb-0">Mã phiếu: 
                <strong>
                {{ $borrowing->borrowing_code }}
                </strong>
            </p>
        </div>
        <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <small class="text-muted d-block">Độc giả</small>
                    <a href="{{ route('readers.show', $borrowing->reader_id) }}"
                       class="text-decoration-none fw-semibold text-dark link-hover">
                        {{ $borrowing->reader->reader_name }}
                        <span class="text-muted fw-normal">({{ $borrowing->reader->reader_code }})</span>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <small class="text-muted d-block">Nhân viên lập phiếu</small>
                    <div class="fw-semibold text-dark">
                        {{ $borrowing->user->name ?? 'Không xác định' }}
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <small class="text-muted d-block">Trạng thái</small>
                    @switch($borrowing->status)
                        @case('Borrowing')
                            <span>Đang mượn</span>
                            @break
                        @case('PartiallyReturned')
                            <span>Trả một phần</span>
                            @break
                        @case('Completed')
                            <span>Đã hoàn trả</span>
                            @break
                        @case('Cancelled')
                            <span>Đã hủy</span>
                            @break
                    @endswitch
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Ngày mượn</small>
                    <div class="fw-semibold text-dark">
                        {{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Hạn trả</small>
                    <div>
                        {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="col-12">
                    <small class="text-muted d-block">Ghi chú</small>
                    <div class="text-dark">{{ $borrowing->note ?: 'Không có ghi chú' }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6>
                Danh sách sách trong phiếu mượn
            </h6>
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
                                    <span>
                                        {{ $detail->quantity }}
                                    </span>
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
                </table>
            </div>
        </div>
    </div>
</div>
@endsection