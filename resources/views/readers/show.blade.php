@extends('layouts.app')

@section('title', 'Chi tiết độc giả')
@section('page-name', 'Chi tiết độc giả')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Chi tiết độc giả</h3>
            <p class="text-muted mb-0">
                Thông tin và lịch sử mượn sách
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('readers.edit', $reader->id) }}"
               class="btn btn-warning">
                Chỉnh sửa
            </a>
            <a href="{{ route('readers.index') }}"
               class="btn btn-secondary">
                Quay lại
            </a>
        </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong>Thông tin độc giả</strong>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted">Mã độc giả</small>
                    <div class="fw-semibold">{{ $reader->reader_code }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Họ và tên</small>
                    <div class="fw-semibold">{{ $reader->reader_name }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Ngày sinh</small>
                    <div>
                        {{ $reader->date_of_birth?->format('d/m/Y') ?? 'Chưa cập nhật' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Giới tính</small>
                    <div>{{ $reader->gender ?: 'Chưa cập nhật' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Số điện thoại</small>
                    <div>{{ $reader->phone ?: 'Chưa cập nhật' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Email</small>
                    <div>{{ $reader->email ?: 'Chưa cập nhật' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Địa chỉ</small>
                    <div>{{ $reader->address ?: 'Chưa cập nhật' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Trạng thái</small>
                    <div>
                        @if($reader->status === 'Active')
                            <span>Hoạt động</span>
                        @else
                            <span>Ngừng hoạt động</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Ngày tạo</small>
                    <div>{{ $reader->created_at?->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <strong>Lịch sử mượn sách</strong>
            <span class="badge bg-primary ms-2">
                {{ $reader->borrowings->count() }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Mã phiếu mượn</th>
                            <th>Ngày mượn</th>
                            <th>Hạn trả</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reader->borrowings as $borrowing)
                            <tr>
                                <td class="ps-3">
                                    {{ $borrowing->borrowing_code }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y') }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}
                                </td>
                                <td>
                                    @switch($borrowing->status)
                                        @case('Borrowing')
                                            <span>Đang mượn</span>
                                            @break
                                        @case('PartiallyReturned')
                                            <span>Trả một phần</span>
                                            @break
                                        @case('Completed')
                                            <span>Đã hoàn thành</span>
                                            @break
                                        @case('Cancelled')
                                            <span>Đã hủy</span>
                                            @break
                                        @default
                                            {{ $borrowing->status }}
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="text-center py-4 text-muted">
                                    Độc giả chưa có lịch sử mượn sách.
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
