<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('yourname', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('secondary_email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('employee_code', 'like', $like);
            });
        }

        $status = $request->query('status', '');
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $permission = $request->query('permission', '');
        if ($permission !== '' && is_numeric($permission)) {
            $query->where('permission', (int) $permission);
        }

        $users = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'yourname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'secondary_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'employee_code' => ['nullable', 'string', 'max:100'],
            'permission' => ['required', 'integer', 'min:1', 'max:10'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ]);

        User::create([
            'name' => trim($validated['yourname']),
            'yourname' => trim($validated['yourname']),
            'email' => mb_strtolower(trim($validated['email'])),
            'secondary_email' => !empty($validated['secondary_email']) ? mb_strtolower(trim($validated['secondary_email'])) : null,
            'phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
            'employee_code' => trim((string) ($validated['employee_code'] ?? '')) ?: null,
            'permission' => (int) $validated['permission'],
            'password' => Hash::make($validated['password']),
            'status' => $request->boolean('is_active', true) ? 'active' : 'inactive',
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Đã thêm tài khoản người dùng thành công.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'yourname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'secondary_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'employee_code' => ['nullable', 'string', 'max:100'],
            'permission' => ['required', 'integer', 'min:1', 'max:10'],
            'new_password' => ['nullable', 'string', 'min:6', 'max:255'],
        ]);

        $data = [
            'name' => trim($validated['yourname']),
            'yourname' => trim($validated['yourname']),
            'email' => mb_strtolower(trim($validated['email'])),
            'secondary_email' => !empty($validated['secondary_email']) ? mb_strtolower(trim($validated['secondary_email'])) : null,
            'phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
            'employee_code' => trim((string) ($validated['employee_code'] ?? '')) ?: null,
            'permission' => (int) $validated['permission'],
            'status' => $request->boolean('is_active') ? 'active' : 'inactive',
        ];

        if (!empty($validated['new_password'])) {
            $data['password'] = Hash::make($validated['new_password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index', $request->only(['q', 'status', 'permission']))
            ->with('success', 'Đã cập nhật tài khoản người dùng thành công.');
    }

    public function toggleStatus(User $user): JsonResponse
    {
        $isActive = $user->status !== 'active';
        $user->update([
            'status' => $isActive ? 'active' : 'inactive',
        ]);

        return response()->json([
            'is_active' => $isActive,
            'label' => $isActive ? 'Hoạt động' : 'Đã khóa',
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        if (Auth::id() === $user->id) {
            return back()->withErrors(['user' => 'Không thể xóa tài khoản đang đăng nhập.']);
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Đã xóa tài khoản người dùng.');
    }
}
