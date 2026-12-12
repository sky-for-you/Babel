<div class="mb-3">
    <label class="form-label">
        Họ và tên <span class="text-danger">*</span>
    </label>
    <input type="text"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}"
           placeholder="Nhập họ và tên">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">
        Email <span class="text-danger">*</span>
    </label>
    <input type="email"
           name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}"
           placeholder="example@gmail.com">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">
        Mật khẩu
        @if(!isset($user))
            <span class="text-danger">*</span>
        @endif
    </label>
    <input type="password"
           name="password"
           class="form-control @error('password') is-invalid @enderror"
           placeholder="{{ isset($user) ? 'Để trống nếu không đổi mật khẩu' : 'Nhập mật khẩu' }}"
           autocomplete="new-password">
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">
        Xác nhận mật khẩu
        @if(!isset($user))
            <span class="text-danger">*</span>
        @endif
    </label>
    <input type="password"
           name="password_confirmation"
           class="form-control"
           placeholder="Nhập lại mật khẩu"
           autocomplete="new-password">

</div>
<div class="mb-3">
    <label class="form-label fw-semibold">
        Vai trò <span class="text-danger">*</span>
    </label>
    <select name="role_id"
            class="form-select @error('role_id') is-invalid @enderror">
        <option value="">-- Chọn vai trò --</option>
        @foreach($roles as $role)
            <option value="{{ $role->id }}"
                @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                {{ $role->role_name }}
            </option>
        @endforeach
    </select>
    @error('role_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-4">
    <label class="form-label">
        Trạng thái <span class="text-danger">*</span>
    </label>
    <select name="status"
            class="form-select @error('status') is-invalid @enderror">
        <option value="Active"
            @selected(old('status', $user->status ?? 'Active') === 'Active')>
            Hoạt động
        </option>
        <option value="Inactive"
            @selected(old('status', $user->status ?? 'Active') === 'Inactive')>
            Đã khóa
        </option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
