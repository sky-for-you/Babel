@extends('layouts.app')

@section('title', 'Sửa nhà xuất bản')
@section('page-name', 'Sửa nhà xuất bản')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Cập nhật nhà xuất bản</h3>
        <p class="text-muted">
            Chỉnh sửa thông tin nhà xuất bản
        </p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('publishers.update', $publisher->id) }}"
                  method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tên nhà xuất bản <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="publisher_name"
                           class="form-control @error('publisher_name') is-invalid @enderror"
                           value="{{ old('publisher_name', $publisher->publisher_name) }}"
                           placeholder="Nhập tên nhà xuất bản...">
                    @error('publisher_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Địa chỉ
                    </label>
                    <input type="text"
                           name="address"
                           class="form-control @error('address') is-invalid @enderror"
                           value="{{ old('address', $publisher->address) }}"
                           placeholder="Nhập địa chỉ nhà xuất bản...">
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Số điện thoại
                    </label>
                    <input type="text"
                           name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $publisher->phone) }}"
                           placeholder="Nhập số điện thoại...">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $publisher->email) }}"
                           placeholder="Nhập email nhà xuất bản...">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Cập nhật
                    </button>
                    <a href="{{ route('publishers.index') }}"
                       class="btn btn-secondary">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
