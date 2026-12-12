@extends('layouts.app')

@section('title', 'Sửa độc giả')
@section('page-name', 'Sửa độc giả')
@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Cập nhật độc giả</h3>
        <p class="text-muted">Chỉnh sửa thông tin độc giả</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('readers.update', $reader->id) }}"
                  method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Mã độc giả <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="reader_code"
                               class="form-control @error('reader_code') is-invalid @enderror"
                               value="{{ old('reader_code', $reader->reader_code) }}">
                        @error('reader_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Họ và tên <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="reader_name"
                               class="form-control @error('reader_name') is-invalid @enderror"
                               value="{{ old('reader_name', $reader->reader_name) }}">
                        @error('reader_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Ngày sinh</label>
                        <input type="date" name="date_of_birth"
                               class="form-control @error('date_of_birth') is-invalid @enderror"
                               value="{{ old('date_of_birth', $reader->date_of_birth?->format('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}">
                        @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Giới tính</label>
                        <select name="gender"
                                class="form-select @error('gender') is-invalid @enderror">
                            <option value="">-- Chọn giới tính --</option>
                            @foreach(['Nam', 'Nữ', 'Khác'] as $gender)
                                <option value="{{ $gender }}"
                                    {{ old('gender', $reader->gender) == $gender ? 'selected' : '' }}>
                                    {{ $gender }}
                                </option>
                            @endforeach
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Số điện thoại</label>
                        <input type="text" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $reader->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $reader->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Địa chỉ</label>
                        <textarea name="address" rows="3"
                                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $reader->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="Active"
                                {{ old('status', $reader->status) == 'Active' ? 'selected' : '' }}>
                                Hoạt động
                            </option>
                            <option value="Inactive"
                                {{ old('status', $reader->status) == 'Inactive' ? 'selected' : '' }}>
                                Ngừng hoạt động
                            </option>
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Cập nhật
                    </button>
                    <a href="{{ route('readers.index') }}"
                       class="btn btn-secondary">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
