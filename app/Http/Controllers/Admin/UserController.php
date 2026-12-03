<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SsoAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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

        $hccEmployees = [];
        $codes = $users->getCollection()
            ->pluck('employee_code')
            ->map(fn ($c) => trim((string) $c))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (!empty($codes)) {
            try {
                $hccConn = app(SsoAuthService::class)->getHccConnection();
                $rows = $hccConn->table('employees')
                    ->whereIn('employee_code', $codes)
                    ->whereNull('deleted_at')
                    ->get(['id', 'employee_code', 'name', 'email', 'phone', 'position', 'status']);

                foreach ($rows as $row) {
                    $hccEmployees[trim((string) $row->employee_code)] = $row;
                }
            } catch (\Throwable $e) {
            }
        }

        return view('admin.users.index', compact('users', 'hccEmployees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:100', 'unique:users,employee_code'],
            'permission' => ['required', 'integer', 'min:1', 'max:10'],
        ], [
            'employee_code.required' => 'Vui lòng nhập Mã nhân viên.',
            'employee_code.unique' => 'Mã nhân viên này đã tồn tại trên hệ thống.',
        ]);

        $code = trim($validated['employee_code']);
        $hccData = $this->fetchHccEmployeeData($code);
        if (!$hccData) {
            return back()->withErrors(['employee_code' => "Không tìm thấy nhân viên có mã `{$code}` trên hệ thống HCC."]);
        }

        $email = $hccData['email'];
        if ($email === '' || User::where('email', $email)->exists()) {
            $email = strtolower($code) . '@hcc.local';
        }

        User::create([
            'employee_code' => $code,
            'name' => $hccData['name'],
            'yourname' => $hccData['name'],
            'email' => $email,
            'phone' => $hccData['phone'],
            'permission' => (int) $validated['permission'],
            'password' => Hash::make(Str::random(24)),
            'status' => $request->boolean('is_active', true) ? 'active' : 'inactive',
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Đã thêm tài khoản từ nhân viên HCC thành công.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:100', Rule::unique('users', 'employee_code')->ignore($user->id)],
            'permission' => ['required', 'integer', 'min:1', 'max:10'],
        ], [
            'employee_code.required' => 'Vui lòng nhập Mã nhân viên.',
            'employee_code.unique' => 'Mã nhân viên này đã được gắn cho tài khoản khác.',
        ]);

        $code = trim($validated['employee_code']);
        $hccData = $this->fetchHccEmployeeData($code);
        if (!$hccData) {
            return back()->withErrors(['employee_code' => "Không tìm thấy nhân viên có mã `{$code}` trên hệ thống HCC."]);
        }

        $data = [
            'employee_code' => $code,
            'name' => $hccData['name'],
            'yourname' => $hccData['name'],
            'phone' => $hccData['phone'],
            'permission' => (int) $validated['permission'],
            'status' => $request->boolean('is_active') ? 'active' : 'inactive',
        ];

        if ($hccData['email'] !== '' && !User::where('email', $hccData['email'])->where('id', '!=', $user->id)->exists()) {
            $data['email'] = $hccData['email'];
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index', $request->only(['q', 'status', 'permission']))
            ->with('success', 'Đã cập nhật Mã NV & phân quyền thành công.');
    }

    private function fetchHccEmployeeData(string $employeeCode): ?array
    {
        try {
            $hccConn = app(SsoAuthService::class)->getHccConnection();
            $emp = $hccConn->table('employees')
                ->where('employee_code', $employeeCode)
                ->whereNull('deleted_at')
                ->first(['id', 'employee_code', 'name', 'email', 'phone']);

            if (!$emp) {
                return null;
            }

            $hccUser = $hccConn->table('users')
                ->where('employee_id', $emp->id)
                ->first(['email', 'phone']);

            $email = mb_strtolower(trim((string) ($emp->email ?: ($hccUser->email ?? ''))));
            $phone = trim((string) ($emp->phone ?: ($hccUser->phone ?? ''))) ?: null;

            return [
                'name' => trim((string) ($emp->name ?: $employeeCode)),
                'email' => $email,
                'phone' => $phone,
            ];
        } catch (\Throwable $e) {
            return null;
        }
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

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $currentId = Auth::id();
        $ids = array_values(array_filter(
            array_map('intval', $validated['ids']),
            fn (int $id) => $id > 0 && $id !== $currentId
        ));

        if (empty($ids)) {
            return back()->withErrors(['user' => 'Không có tài khoản hợp lệ để xóa (không thể xóa tài khoản đang đăng nhập).']);
        }

        $deleted = User::whereIn('id', $ids)->delete();

        return redirect()
            ->route('admin.users.index', $request->only(['q', 'status', 'permission']))
            ->with('success', "Đã xóa {$deleted} tài khoản đã chọn.");
    }

    public function syncHcc(Request $request): RedirectResponse
    {
        try {
            $hccConn = app(SsoAuthService::class)->getHccConnection();
            $employees = $hccConn->table('employees')
                ->whereNull('deleted_at')
                ->get(['employee_code', 'name', 'email', 'phone', 'status']);
        } catch (\Throwable $e) {
            return back()->withErrors(['hcc' => 'Không thể kết nối tới DB HCC: ' . $e->getMessage()]);
        }

        $byCode = [];
        $byEmail = [];
        foreach ($employees as $emp) {
            $code = trim((string) ($emp->employee_code ?? ''));
            if ($code !== '') {
                $byCode[$code] = $emp;
            }
            $email = mb_strtolower(trim((string) ($emp->email ?? '')));
            if ($email !== '') {
                $byEmail[$email] = $emp;
            }
        }

        $synced = 0;
        User::query()->chunkById(200, function ($chunk) use ($byCode, $byEmail, &$synced) {
            foreach ($chunk as $user) {
                $code = trim((string) ($user->employee_code ?? ''));
                $emp = $code !== '' ? ($byCode[$code] ?? null) : null;

                if (!$emp) {
                    $email = mb_strtolower(trim((string) ($user->email ?? '')));
                    $secEmail = mb_strtolower(trim((string) ($user->secondary_email ?? '')));
                    $emp = ($email !== '' ? ($byEmail[$email] ?? null) : null)
                        ?? ($secEmail !== '' ? ($byEmail[$secEmail] ?? null) : null);
                }

                if (!$emp) {
                    continue;
                }

                $updates = [];
                if ($code === '' && !empty($emp->employee_code)) {
                    $updates['employee_code'] = trim((string) $emp->employee_code);
                }
                if (!empty($emp->name) && $user->yourname !== $emp->name) {
                    $updates['yourname'] = $emp->name;
                    $updates['name'] = $emp->name;
                }
                if (!empty($emp->phone) && empty($user->phone)) {
                    $updates['phone'] = $emp->phone;
                }

                if (!empty($updates)) {
                    $user->update($updates);
                    $synced++;
                }
            }
        });

        return redirect()
            ->route('admin.users.index', $request->only(['q', 'status', 'permission']))
            ->with('success', "Đã đồng bộ thông tin {$synced} tài khoản từ nhân viên HCC.");
    }
}
