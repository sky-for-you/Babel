@extends('layouts.app')

@section('title', 'Dashboard - Quản lý thư viện')
@section('page-name', 'Dashboard')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tổng quan thư viện</h3>
        <p class="text-muted mb-0">
            Theo dõi tình hình hoạt động của thư viện
        </p>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Tổng đầu sách</p>
                            <h2 class="fw-bold text-dark mb-0">
                                {{ number_format($totalBooks) }}
                            </h2>
                            <small class="text-muted">Ấn phẩm khác nhau</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Tổng số lượng sách</p>
                            <h2 class="fw-bold text-dark mb-0">
                                {{ number_format($totalQuantity) }}
                            </h2>
                            <small class="text-muted">Ấn phẩm trong hệ thống</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Tổng độc giả</p>
                            <h2 class="fw-bold text-dark mb-0">
                                {{ number_format($totalReaders) }}
                            </h2>
                            <small class="text-muted">Độc giả trong hệ thống</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Tổng phiếu mượn</p>
                            <h2 class="fw-bold text-dark mb-0">
                                {{ number_format($totalBorrowings) }}
                            </h2>
                            <small class="text-muted">Tổng lượt lập phiếu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Sách chưa được trả</p>
                            <h2 class="fw-bold text-dark mb-0">
                                {{ number_format($borrowedBooks) }}
                            </h2>
                            <small class="text-muted">
                                Số lượng sách đang nằm ngoài thư viện
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Phiếu mượn quá hạn</p>
                            <h2 class="fw-bold text-dark mb-0">
                                {{ number_format($overdueCount) }}
                            </h2>
                            <small class="text-muted">
                                Phiếu chưa hoàn thành và đã quá hạn
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong>
                Thống kê lượt mượn trong 6 tháng gần nhất
            </strong>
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
                <div class="card-header bg-white py-3">
                    <strong>
                        Top 5 sách được mượn nhiều nhất
                    </strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">STT</th>
                                    <th>Tên sách</th>
                                    <th class="text-center">Lượt sách mượn</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topBooks as $index => $book)
                                    <tr>
                                        <td class="ps-3">
                                            {{ $index + 1 }}
                                        </td>
                                        <td>
                                            <strong>{{ $book->book_name }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span>
                                                {{ number_format($book->total_borrowed) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3"
                                            class="text-center py-4 text-muted">
                                            Chưa có dữ liệu mượn sách.
                                        </td>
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
                <div class="card-header bg-white py-3">
                    <strong>
                        Danh sách phiếu mượn quá hạn
                    </strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Mã phiếu</th>
                                    <th>Độc giả</th>
                                    <th>Hạn trả</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($overdueBorrowings as $borrowing)
                                    <tr>
                                        <td class="ps-3">
                                            <strong>
                                                {{ $borrowing->borrowing_code }}
                                            </strong>
                                        </td>
                                        <td>
                                            {{ $borrowing->reader->reader_name ?? '---' }}
                                        </td>
                                        <td>
                                            <span class="text-danger fw-semibold">
                                                {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3"
                                            class="text-center py-4 text-muted">
                                            Không có phiếu mượn quá hạn.
                                            </td>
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
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: '#0d6efd',
                borderWidth: 1,
                borderRadius: 6,
                maxBarThickness: 55
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
});
</script>
@endsection