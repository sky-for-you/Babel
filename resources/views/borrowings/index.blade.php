@extends('layouts.app')

@section('title', 'Quản lý mượn sách')
@section('page-name', 'Quản lý mượn sách')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Quản lý mượn sách</h3>
            <p class="text-muted">Danh sách các phiếu mượn sách</p>
        </div>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
            Tạo phiếu mượn
        </a>
    </div>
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
    @if($errors->has('borrowing'))
        <div class="alert alert-danger">
            {{ $errors->first('borrowing') }}
        </div>
    @endif
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('borrowings.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Tìm mã phiếu, mã độc giả hoặc tên độc giả..."
                               value="{{ $keyword }}">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Tìm kiếm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Mã phiếu</th>
                            <th>Độc giả</th>
                            <th>Nhân viên</th>
                            <th>Ngày mượn</th>
                            <th>Hạn trả</th>
                            <th>Trạng thái</th>
                            <th width="120">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $index => $borrowing)
                            <tr>
                                <td>{{ $borrowings->firstItem() + $index }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $borrowing->borrowing_code }}</span>
                                </td>
                                <td>{{ $borrowing->reader->reader_name ?? 'Không xác định' }}</td>
                                <td>{{ $borrowing->user->name ?? 'Không xác định' }}</td>
                                <td>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y')}}</td>
                                <td>{{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}</td>
                                <td>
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
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('borrowings.show', $borrowing->id) }}"
                                           class="btn btn-outline-info btn-sm"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($borrowing->status !== 'Cancelled'
                                            && $borrowing->status !== 'Completed'
                                            && !$borrowing->returnReceipts()->exists())
                                            <form action="{{ route('borrowings.destroy', $borrowing->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Bạn có chắc chắn muốn hủy phiếu mượn này? Số lượng sách sẽ được hoàn lại kho.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm"
                                                        title="Hủy phiếu">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Chưa có phiếu mượn nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $borrowings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection