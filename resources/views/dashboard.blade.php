@extends('layouts.app')

@section('title', 'Dashboard - Quản lý thư viện')
@section('page-name', 'Dashboard')
@section('content')

<div class="container-fluid">    
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%); color: #fff; border-radius: 16px;">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h4 class="fw-bold mb-1 text-white">Xin chào, {{ auth()->user()->name ?? 'Thủ thư' }} 👋</h4>
                <p class="mb-0 text-white opacity-75">Chúc bạn một ngày làm việc hiệu quả. Dưới đây là tình hình thư viện hôm nay.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('borrowings.create') }}" class="btn btn-light text-primary fw-semibold shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Lập phiếu mượn
                </a>
                <a href="{{ route('returns.create') }}" class="btn btn-outline-light fw-semibold">
                    <i class="bi bi-journal-check me-1"></i> Nhận trả sách
                </a>
                <a href="{{ route('books.create') }}" class="btn btn-outline-light fw-semibold">
                    <i class="bi bi-book me-1"></i> Thêm sách
                </a>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2 fw-semibold">Tổng đầu sách</p>
                        <h2 class="fw-bold text-dark mb-0">{{ number_format($totalBooks) }}</h2>
                        <small class="text-muted">Ấn phẩm khác nhau</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-book-half fs-4 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2 fw-semibold">Tổng số lượng sách</p>
                        <h2 class="fw-bold text-dark mb-0">{{ number_format($totalQuantity) }}</h2>
                        <small class="text-muted">Ấn phẩm trong kho</small>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-collection fs-4 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2 fw-semibold">Tổng độc giả</p>
                        <h2 class="fw-bold text-dark mb-0">{{ number_format($totalReaders) }}</h2>
                        <small class="text-muted">Độc giả đăng ký</small>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-people fs-4 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2 fw-semibold">Tổng phiếu mượn</p>
                        <h2 class="fw-bold text-dark mb-0">{{ number_format($totalBorrowings) }}</h2>
                        <small class="text-muted">Tất cả giao dịch</small>
                    </div>
                    <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-journal-text fs-4 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 fw-semibold">Sách chưa được trả</p>
                        <h2 class="fw-bold text-warning mb-0">{{ number_format($borrowedBooks) }}</h2>
                        <small class="text-muted">Đang nằm ngoài thư viện</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-arrow-up-right-circle fs-4 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 fw-semibold">Phiếu mượn quá hạn</p>
                        <h2 class="fw-bold text-danger mb-0">{{ number_format($overdueCount) }}</h2>
                        <small class="text-muted">Cần xử lý gấp</small>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-bar-chart-line me-2"></i> Thống kê lượt mượn 6 tháng gần nhất</h6>
        </div>
        <div class="card-body">
            <div style="height: 320px;">
                <canvas id="borrowingChart"></canvas>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-trophy me-2"></i> Top 5 sách mượn nhiều nhất</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">STT</th>
                                    <th>Tên sách</th>
                                    <th class="text-center">Lượt mượn</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topBooks as $index => $book)
                                    <tr>
                                        <td class="ps-4">{{ $index + 1 }}</td>
                                        <td><span class="fw-semibold text-dark">{{ $book->book_name }}</span></td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ number_format($book->total_borrowed) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Chưa có dữ liệu mượn sách.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold text-danger mb-0"><i class="bi bi-clock-history me-2"></i> Phiếu mượn quá hạn</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Mã phiếu</th>
                                    <th>Độc giả</th>
                                    <th>Hạn trả</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($overdueBorrowings as $borrowing)
                                    <tr>
                                        <td class="ps-4"><span class="fw-semibold text-dark">{{ $borrowing->borrowing_code }}</span></td>
                                        <td>{{ $borrowing->reader->reader_name ?? '---' }}</td>
                                        <td>
                                            <span class="text-danger fw-semibold">
                                                {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Không có phiếu mượn quá hạn.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('borrowingChart');
    if (!canvas) return;
    const labels = @json($chartLabels);
    const data = @json($chartData);
    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số phiếu mượn',
                data: data,
                backgroundColor: 'rgba(13, 110, 253, 0.8)',
                borderColor: '#0d6efd',
                borderWidth: 0,
                borderRadius: 6,
                maxBarThickness: 45
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection