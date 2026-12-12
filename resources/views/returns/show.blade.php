@extends('layouts.app')

@section('title', 'Chi tiết phiếu trả')
@section('page-name', 'Chi tiết phiếu trả')
@section('content')

<div class="container-fluid">
    @if(session('success')) <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Chi tiết phiếu trả</h3>
            <p>Mã phiếu: 
                <strong>
                {{ $return->return_code }}
                </strong>
            </p>
        </div>
        <a href="{{ route('returns.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <small class="text-muted d-block">Mã phiếu mượn</small>
                    <a href="{{ route('borrowings.show', $return->borrowing_id) }}"
                       class="text-decoration-none fw-semibold text-dark link-hover">
                        {{ $return->borrowing->borrowing_code }}
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <small class="text-muted d-block">Độc giả</small>
                    <a href="{{ route('readers.show', $return->borrowing->reader_id) }}"
                       class="text-decoration-none fw-semibold text-dark link-hover">
                        {{ $return->borrowing->reader->reader_name }}
                        <span class="text-muted fw-normal">
                            ({{ $return->borrowing->reader->reader_code }})
                        </span>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <small class="text-muted d-block">Nhân viên nhận trả</small>
                    <div class="fw-semibold text-dark">
                        {{ $return->user->name ?? 'Không xác định' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Ngày trả</small>
                    <div>
                        {{ \Carbon\Carbon::parse($return->return_date)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Trạng thái phiếu mượn</small>
                    @if($return->borrowing->status === 'Completed')
                        <span>Đã hoàn thành</span>
                    @elseif($return->borrowing->status === 'PartiallyReturned')
                        <span>Trả một phần</span>
                    @elseif($return->borrowing->status === 'Cancelled')
                        <span>Đã hủy</span>
                    @else
                        <span>Đang mượn</span>
                    @endif
                </div>
                <div class="col-12">
                    <small class="text-muted d-block">Ghi chú</small>
                    <div class="text-dark">{{ $return->note ?: 'Không có ghi chú' }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6>Chi tiết sách trả</h6>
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
                                            <span>Tốt</span>
                                            @break
                                        @case('Damaged')
                                            <span>Hư hỏng</span>
                                            @break
                                        @case('Lost')
                                            <span>Bị mất</span>
                                            @break
                                    @endswitch
                                </td>
                                <td class="text-dark">{{ $detail->note ?: '---' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection