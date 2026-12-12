@extends('layouts.app')

@section('title', 'Quản lý trả sách')
@section('page-name', 'Quản lý trả sách')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Quản lý trả sách</h3>
            <p class="text-muted">Danh sách các phiếu trả sách</p>
        </div>
        <a href="{{ route('returns.create') }}" class="btn btn-primary">
            Tạo phiếu trả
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
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('returns.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Tìm mã phiếu trả, mã phiếu mượn hoặc độc giả..."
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
                            <th>Mã phiếu trả</th>
                            <th>Mã phiếu mượn</th>
                            <th>Độc giả</th>
                            <th>Nhân viên</th>
                            <th>Ngày trả</th>
                            <th>Số dòng sách</th>
                            <th width="100">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $index => $receipt)
                            <tr>
                                <td>{{ $returns->firstItem() + $index }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $receipt->return_code }}</span>
                                </td>
                                <td>{{ $receipt->borrowing->borrowing_code ?? '---' }}</td>
                                <td>{{ $receipt->borrowing->reader->reader_name ?? '---' }}</td>
                                <td>{{ $receipt->user->name ?? '---' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($receipt->return_date)->format('d/m/Y') }}
                                </td>
                                <td>{{ $receipt->details->count() }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('returns.show', $receipt->id) }}"
                                           class="btn btn-outline-info btn-sm"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Chưa có phiếu trả sách nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $returns->links() }}
            </div>
        </div>
    </div>
</div>
@endsection