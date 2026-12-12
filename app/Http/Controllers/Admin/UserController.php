<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $users = $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        $roles = Role::all();
        return view('admin.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
            'role_id' => [
                'required',
                'exists:roles,id'
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive'])
            ],
        ]);
        User::create($validated);
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Thêm tài khoản thành công!');
    }

    public function show(User $user)
    {
        $user->load('role');
        return view('admin.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed'
            ],
            'role_id' => [
                'required',
                'exists:roles,id'
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive'])
            ],
        ]);
        DB::transaction(function () use ($validated, $user) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();
            if (auth()->id() === $lockedUser->id) {
                if (
                    (string) $validated['role_id'] !==
                    (string) $lockedUser->role_id ||
                    $validated['status'] !== $lockedUser->status
                ) {
                    throw ValidationException::withMessages([
                        'role_id' => 'Bạn không thể tự thay đổi vai trò hoặc trạng thái tài khoản.',
                    ]);
                }
            }
            $newRole = Role::findOrFail($validated['role_id']);
            $isLosingAdmin =
                $lockedUser->role?->role_name === 'Admin' &&
                $lockedUser->status === 'Active' &&
                (
                    $newRole->role_name !== 'Admin' ||
                    $validated['status'] !== 'Active'
                );
            if ($isLosingAdmin) {
                $activeAdmins = User::where('status', 'Active')
                    ->whereHas('role', function ($q) {
                        $q->where('role_name', 'Admin');
                    })
                    ->count();
                if ($activeAdmins <= 1) {
                    throw ValidationException::withMessages([
                        'role_id' => 'Không thể hạ quyền hoặc khóa Admin cuối cùng.',
                    ]);
                }
            }
            if (empty($validated['password'])) {
                unset($validated['password']);
            }
            $lockedUser->update($validated);
        });
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Cập nhật tài khoản thành công!');
    }

    public function toggleStatus(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with(
                'error',
                'Bạn không thể tự khóa tài khoản của mình.'
            );
        }

        DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();
            if (
                $lockedUser->role?->role_name === 'Admin' &&
                $lockedUser->status === 'Active'
            ) {
                $activeAdmins = User::where('status', 'Active')
                    ->whereHas('role', function ($q) {
                        $q->where('role_name', 'Admin');
                    })
                    ->count();
                if ($activeAdmins <= 1) {
                    throw ValidationException::withMessages([
                        'status' => 'Không thể khóa Admin cuối cùng.',
                    ]);
                }
            }
            $lockedUser->update([
                'status' => $lockedUser->status === 'Active'
                    ? 'Inactive'
                    : 'Active'
            ]);
        });
        return back()->with(
            'success',
            'Thay đổi trạng thái tài khoản thành công!'
        );
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with(
                'error',
                'Bạn không thể xóa tài khoản đang đăng nhập.'
            );
        }
        DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();
            if (
                $lockedUser->role?->role_name === 'Admin' &&
                $lockedUser->status === 'Active'
            ) {
                $activeAdmins = User::where('status', 'Active')
                    ->whereHas('role', function ($q) {
                        $q->where('role_name', 'Admin');
                    })
                    ->count();
                if ($activeAdmins <= 1) {
                    throw ValidationException::withMessages([
                        'user' => 'Không thể xóa Admin cuối cùng.',
                    ]);
                }
            }
            if (
                $lockedUser->borrowings()->exists() ||
                $lockedUser->returnReceipts()->exists()
            ) {
                throw ValidationException::withMessages([
                    'user' => 'Tài khoản đã có lịch sử mượn/trả. Hãy khóa tài khoản thay vì xóa.',
                ]);
            }
            $lockedUser->delete();
        });
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Xóa tài khoản thành công!');
    }
}
