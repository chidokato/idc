<?php

namespace App\Services;

use App\Models\SharedDbConfig;
use App\Models\SsoSharedTable;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SsoAuthService
{
    public const DEFAULT_FIRST_PASSWORD = 'Idc@123';

    private ?ConnectionInterface $hccConnection = null;

    public function getHccConnection(): ConnectionInterface
    {
        if ($this->hccConnection !== null) {
            return $this->hccConnection;
        }

        try {
            $tbl = SsoSharedTable::whereIn('system_key', ['izi_employees', 'izi_users'])
                ->where('is_active', true)
                ->first();
            if ($tbl) {
                $conn = $tbl->getDbConnection();
                $conn->getPdo();
                return $this->hccConnection = $conn;
            }
        } catch (Throwable $e) {
        }

        try {
            $cfg = SharedDbConfig::where('code', 'hcc_izi')
                ->where('is_active', true)
                ->first();
            if ($cfg) {
                $conn = $cfg->connectSharedDb();
                $conn->getPdo();
                return $this->hccConnection = $conn;
            }
        } catch (Throwable $e) {
        }

        return $this->hccConnection = DB::connection('izi');
    }

    public function isDefaultPassword(?string $hashedPassword): bool
    {
        if (empty($hashedPassword)) {
            return true;
        }

        return Hash::check(self::DEFAULT_FIRST_PASSWORD, $hashedPassword)
            || Hash::check('idc@123', $hashedPassword);
    }

    public function isPlainDefaultPassword(string $plainPassword): bool
    {
        return mb_strtolower(trim($plainPassword)) === 'idc@123';
    }

    public function isPlaceholderEmail(?string $email): bool
    {
        $lower = mb_strtolower(trim((string) $email));
        if ($lower === '') {
            return true;
        }

        return Str::endsWith($lower, ['@hcc.local', '@sso.local']);
    }

    public function employeeRequiresSetup(string $employeeCode): bool
    {
        $code = trim($employeeCode);
        if ($code === '') {
            return false;
        }

        try {
            $db = $this->getHccConnection();
            $emp = $db->table('employees')
                ->whereRaw('LOWER(TRIM(employee_code)) = ?', [mb_strtolower($code)])
                ->whereNull('deleted_at')
                ->first();

            if (!$emp) {
                return false;
            }

            $user = $db->table('users')->where('employee_id', $emp->id)->first();
            if (!$user) {
                return true;
            }

            return $this->isDefaultPassword($user->password ?? null);
        } catch (Throwable $e) {
            return (bool) session('sso_force_setup', false);
        }
    }

    private function getSystemConnection(string $systemKey, string $fallbackConnection): ConnectionInterface
    {
        try {
            $tbl = SsoSharedTable::where('system_key', $systemKey)
                ->where('is_active', true)
                ->first();
            if ($tbl) {
                $conn = $tbl->getDbConnection();
                $conn->getPdo();
                return $conn;
            }
        } catch (Throwable $e) {
        }

        return DB::connection($fallbackConnection);
    }

    public function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }
        if (Str::startsWith($digits, '84') && strlen($digits) >= 11) {
            return '0' . substr($digits, 2);
        }
        return $digits;
    }

    /**
     * Attempt login via Google OAuth email strictly against HCC (izi.employees & izi.users).
     */
    public function attemptGoogleLogin(string $googleEmail, ?string $googleId = null): array
    {
        $lowerEmail = mb_strtolower(trim($googleEmail));
        if ($lowerEmail === '') {
            return [
                'ok' => false,
                'error' => 'Không lấy được địa chỉ email từ tài khoản Google.',
            ];
        }

        try {
            $hccConn = $this->getHccConnection();
            $hccConn->getPdo();
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'error' => 'Không thể kết nối tới hệ thống dữ liệu nhân sự HCC. Vui lòng thử lại sau.',
            ];
        }

        $lookup = $this->findHccEmployeeAndUserByIdentifier($lowerEmail);
        $hccEmployee = $lookup['employee'];
        $hccUser = $lookup['user'];

        if (!$hccEmployee) {
            return [
                'ok' => false,
                'error' => "Người dùng không tồn tại trong hệ thống (Email Google {$googleEmail} chưa có trong danh sách nhân viên HCC).",
            ];
        }

        if (!empty($hccEmployee->deleted_at)) {
            return [
                'ok' => false,
                'error' => "Hồ sơ nhân viên {$hccEmployee->name} (Mã NV: {$hccEmployee->employee_code}) đã bị xóa hoặc tạm ẩn trên hệ thống HCC. Vui lòng liên hệ bộ phận Nhân sự hoặc Quản trị viên.",
            ];
        }

        if (($hccEmployee->status ?? '') === 'resigned') {
            return [
                'ok' => false,
                'error' => "Nhân viên {$hccEmployee->name} (Mã NV: {$hccEmployee->employee_code}) đã nghỉ việc trên hệ thống HCC nên không thể đăng nhập.",
            ];
        }

        if ($hccUser && isset($hccUser->is_active) && !(bool) $hccUser->is_active) {
            return [
                'ok' => false,
                'error' => "Tài khoản của bạn ({$hccEmployee->employee_code} - {$hccEmployee->name}) hiện đang bị khóa trên hệ thống HCC. Vui lòng liên hệ Quản trị viên để được hỗ trợ.",
            ];
        }

        $isNewAccount = false;
        if (!$hccUser) {
            $hccUser = $this->createInitialHccUser($hccEmployee);
            $isNewAccount = true;
        } elseif (empty($hccUser->employee_id)) {
            $hccConn->table('users')->where('id', $hccUser->id)->update([
                'employee_id' => $hccEmployee->id,
                'updated_at' => now(),
            ]);
            $hccUser->employee_id = $hccEmployee->id;
        }

        $requiresSetup = $isNewAccount || $this->isDefaultPassword($hccUser->password ?? null);
        $profile = $this->getOrCreateSsoProfile($hccEmployee, $hccUser, $requiresSetup);

        return [
            'ok' => true,
            'requires_setup' => $requiresSetup,
            'is_new_account' => $isNewAccount,
            'profile' => $profile,
            'hcc_employee' => $hccEmployee,
            'hcc_user' => $hccUser,
            'matched_source' => 'google',
        ];
    }

    /**
     * Attempt login strictly using HCC (izi.employees + izi.users):
     * - If not in izi.employees -> inform user does not exist in system.
     * - If soft-deleted / resigned / locked -> inform exact reason clearly.
     * - If in izi.employees bit not yet in izi.users -> verify employee_code + Idc@123, create izi.users account, and require first-time setup & password change.
     * - If in izi.users -> allow login via employee_code, email, or phone; if still on default password, require password change.
     *
     * @return array{ok: bool, error?: string, requires_setup?: bool, is_new_account?: bool, profile?: object, hcc_employee?: object, hcc_user?: object|null, matched_source?: string}
     */
    public function attemptHccLogin(string $identifier, string $password): array
    {
        $identifier = trim($identifier);
        if ($identifier === '') {
            return [
                'ok' => false,
                'error' => 'Vui lòng nhập Mã nhân viên, Email hoặc Số điện thoại.',
            ];
        }

        try {
            $hccConn = $this->getHccConnection();
            $hccConn->getPdo();
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'error' => 'Không thể kết nối tới hệ thống dữ liệu nhân sự HCC. Vui lòng thử lại sau hoặc liên hệ bộ phận Kỹ thuật.',
            ];
        }

        $lookup = $this->findHccEmployeeAndUserByIdentifier($identifier);
        $hccEmployee = $lookup['employee'];
        $hccUser = $lookup['user'];
        $matchedBy = $lookup['matched_by'];

        // 1. Not in HCC employees table
        if (!$hccEmployee) {
            return [
                'ok' => false,
                'error' => 'Người dùng không tồn tại trong hệ thống (chưa có hồ sơ trong bảng nhân viên HCC). Vui lòng kiểm tra lại thông tin hoặc liên hệ bộ phận Nhân sự.',
            ];
        }

        // 2. Check HCC employee status (soft-deleted or resigned)
        if (!empty($hccEmployee->deleted_at)) {
            return [
                'ok' => false,
                'error' => "Hồ sơ nhân viên {$hccEmployee->name} (Mã NV: {$hccEmployee->employee_code}) đã bị xóa hoặc tạm ẩn trên hệ thống HCC. Vui lòng liên hệ bộ phận Nhân sự hoặc Quản trị viên.",
            ];
        }

        if (($hccEmployee->status ?? '') === 'resigned') {
            return [
                'ok' => false,
                'error' => "Nhân viên {$hccEmployee->name} (Mã NV: {$hccEmployee->employee_code}) đang ở trạng thái Đã nghỉ việc trên hệ thống HCC nên không thể đăng nhập.",
            ];
        }

        // 3. Employee exists in HCC employees bit has NO account in HCC users table yet (First-time login)
        if (!$hccUser) {
            $empCodeClean = trim((string) $hccEmployee->employee_code);
            if ($matchedBy !== 'employee_code' || mb_strtolower($identifier) !== mb_strtolower($empCodeClean)) {
                return [
                    'ok' => false,
                    'error' => "Nhân viên {$hccEmployee->name} (Mã NV: {$empCodeClean}) chưa kích hoạt tài khoản đăng nhập lần đầu. Vui lòng sử dụng Mã nhân viên ({$empCodeClean}) và mật khẩu mặc định Idc@123 để đăng nhập lần đầu.",
                ];
            }

            if ($password !== self::DEFAULT_FIRST_PASSWORD) {
                return [
                    'ok' => false,
                    'error' => 'Mật khẩu không chính xác. Đối với lần đăng nhập đầu tiên, vui lòng nhập Mã nhân viên và mật khẩu mặc định: Idc@123.',
                ];
            }

            $hccUser = $this->createInitialHccUser($hccEmployee);
            $profile = $this->getOrCreateSsoProfile($hccEmployee, $hccUser, true);

            return [
                'ok' => true,
                'requires_setup' => true,
                'is_new_account' => true,
                'profile' => $profile,
                'hcc_employee' => $hccEmployee,
                'hcc_user' => $hccUser,
                'matched_source' => 'hcc_first_time',
            ];
        }

        // 4. Account exists in HCC users -> check lock status clearly first
        if (isset($hccUser->is_active) && !(bool) $hccUser->is_active) {
            return [
                'ok' => false,
                'error' => "Tài khoản của bạn ({$hccEmployee->employee_code} - {$hccEmployee->name}) hiện đang bị khóa trên hệ thống HCC. Vui lòng liên hệ Quản trị viên để được hỗ trợ mở khóa.",
            ];
        }

        if (empty($hccUser->employee_id)) {
            $hccConn->table('users')->where('id', $hccUser->id)->update([
                'employee_id' => $hccEmployee->id,
                'updated_at' => now(),
            ]);
            $hccUser->employee_id = $hccEmployee->id;
        }

        // 5. Verify password
        $isStillDefault = $this->isDefaultPassword($hccUser->password ?? null);
        $passwordMatched = !empty($hccUser->password) && Hash::check($password, $hccUser->password);

        // Allow Idc@123 if account was previously seeded with legacy lowercase idc@123
        if (!$passwordMatched && $password === self::DEFAULT_FIRST_PASSWORD && !empty($hccUser->password) && Hash::check('idc@123', $hccUser->password)) {
            $passwordMatched = true;
        }

        if (!$passwordMatched) {
            if ($isStillDefault) {
                return [
                    'ok' => false,
                    'error' => 'Mật khẩu không chính xác. Tài khoản của bạn chưa đổi mật khẩu lần đầu, vui lòng đăng nhập bằng mật khẩu mặc định: Idc@123.',
                ];
            }

            return [
                'ok' => false,
                'error' => 'Mật khẩu đăng nhập không chính xác. Vui lòng kiểm tra lại.',
            ];
        }

        $profile = $this->getOrCreateSsoProfile($hccEmployee, $hccUser, $isStillDefault);

        return [
            'ok' => true,
            'requires_setup' => $isStillDefault,
            'is_new_account' => false,
            'profile' => $profile,
            'hcc_employee' => $hccEmployee,
            'hcc_user' => $hccUser,
            'matched_source' => $isStillDefault ? 'hcc_first_time' : 'hcc',
        ];
    }

    /**
     * Find HCC employee and user by employee_code, email, or phone (including soft-deleted employees for clear status reporting).
     *
     * @return array{employee: object|null, user: object|null, matched_by: string|null}
     */
    private function findHccEmployeeAndUserByIdentifier(string $identifier): array
    {
        $db = $this->getHccConnection();
        $raw = trim($identifier);
        $lower = mb_strtolower($raw);
        $normPhone = $this->normalizePhone($raw);

        // 1. Priority: Exact match on employee_code
        $empByCode = $db->table('employees')
            ->whereRaw('LOWER(TRIM(employee_code)) = ?', [$lower])
            ->orderByRaw('deleted_at IS NOT NULL ASC')
            ->first();

        if ($empByCode) {
            $user = $db->table('users')->where('employee_id', $empByCode->id)->first();
            if (!$user && !empty($empByCode->email) && !$this->isPlaceholderEmail($empByCode->email)) {
                $user = $db->table('users')
                    ->whereRaw('LOWER(TRIM(email)) = ?', [mb_strtolower(trim($empByCode->email))])
                    ->whereNull('employee_id')
                    ->first();
            }

            return [
                'employee' => $empByCode,
                'user' => $user,
                'matched_by' => 'employee_code',
            ];
        }

        // 2. Match by Email (ignore internal placeholder domains unless explicitly typed with @hcc.local / @sso.local)
        if (str_contains($raw, '@')) {
            $userByEmail = $db->table('users')
                ->whereRaw('LOWER(TRIM(email)) = ?', [$lower])
                ->first();

            if ($userByEmail) {
                $emp = null;
                if (!empty($userByEmail->employee_id)) {
                    $emp = $db->table('employees')->where('id', $userByEmail->employee_id)->first();
                }
                if (!$emp) {
                    $emp = $db->table('employees')
                        ->whereRaw('LOWER(TRIM(email)) = ?', [$lower])
                        ->orderByRaw('deleted_at IS NOT NULL ASC')
                        ->first();
                }

                return [
                    'employee' => $emp,
                    'user' => $userByEmail,
                    'matched_by' => 'email',
                ];
            }

            $empByEmail = $db->table('employees')
                ->whereRaw('LOWER(TRIM(email)) = ?', [$lower])
                ->orderByRaw('deleted_at IS NOT NULL ASC')
                ->first();

            if ($empByEmail) {
                $user = $db->table('users')->where('employee_id', $empByEmail->id)->first();
                return [
                    'employee' => $empByEmail,
                    'user' => $user,
                    'matched_by' => 'email',
                ];
            }
        }

        // 3. Match by Phone (raw or normalized Vietnamese phone)
        if ($normPhone !== '' && strlen($normPhone) >= 8 && !str_contains($raw, '@')) {
            $applyPhoneMatch = function ($query, array $columns) use ($raw, $normPhone) {
                $query->where(function ($q) use ($columns, $raw, $normPhone) {
                    foreach ($columns as $idx => $col) {
                        $method = $idx === 0 ? 'where' : 'orWhere';
                        $q->{$method}(function ($sub) use ($col, $raw, $normPhone) {
                            $sub->whereNotNull($col)
                                ->whereRaw("TRIM({$col}) != ''")
                                ->where(function ($inner) use ($col, $raw, $normPhone) {
                                    $inner->where($col, $raw)
                                        ->orWhere($col, $normPhone)
                                        ->orWhereRaw(
                                            "REPLACE(REPLACE(REPLACE(REPLACE(TRIM({$col}), ' ', ''), '.', ''), '-', ''), '+84', '0') = ?",
                                            [$normPhone]
                                        );
                                });
                        });
                    }
                });
            };

            $userQuery = $db->table('users');
            $applyPhoneMatch($userQuery, ['phone', 'secondary_phone', 'whatsapp_phone']);
            $userByPhone = $userQuery->first();

            if ($userByPhone) {
                $emp = null;
                if (!empty($userByPhone->employee_id)) {
                    $emp = $db->table('employees')->where('id', $userByPhone->employee_id)->first();
                }
                if (!$emp) {
                    $empPhoneQuery = $db->table('employees');
                    $applyPhoneMatch($empPhoneQuery, ['phone']);
                    $emp = $empPhoneQuery->orderByRaw('deleted_at IS NOT NULL ASC')->first();
                }

                return [
                    'employee' => $emp,
                    'user' => $userByPhone,
                    'matched_by' => 'phone',
                ];
            }

            $empQuery = $db->table('employees');
            $applyPhoneMatch($empQuery, ['phone']);
            $empByPhone = $empQuery->orderByRaw('deleted_at IS NOT NULL ASC')->first();

            if ($empByPhone) {
                $user = $db->table('users')->where('employee_id', $empByPhone->id)->first();
                return [
                    'employee' => $empByPhone,
                    'user' => $user,
                    'matched_by' => 'phone',
                ];
            }
        }

        return [
            'employee' => null,
            'user' => null,
            'matched_by' => null,
        ];
    }

    /**
     * Create an initial active HCC user account linked to the given HCC employee with default password Idc@123.
     */
    public function createInitialHccUser(object $hccEmployee): object
    {
        $db = $this->getHccConnection();

        $existing = $db->table('users')->where('employee_id', $hccEmployee->id)->first();
        if ($existing) {
            return $existing;
        }

        $empCodeLower = mb_strtolower(preg_replace('/\s+/', '', trim((string) $hccEmployee->employee_code)));
        $email = '';
        if (!empty($hccEmployee->email)) {
            $candidate = mb_strtolower(trim((string) $hccEmployee->email));
            if (!$db->table('users')->whereRaw('LOWER(TRIM(email)) = ?', [$candidate])->exists()) {
                $email = $candidate;
            }
        }

        if ($email === '') {
            $email = $empCodeLower . '@hcc.local';
            if ($db->table('users')->whereRaw('LOWER(TRIM(email)) = ?', [$email])->exists()) {
                $email = $empCodeLower . '_' . $hccEmployee->id . '@hcc.local';
            }
        }

        $cols = $db->getSchemaBuilder()->getColumnListing('users');
        $insertData = [
            'employee_id' => $hccEmployee->id,
            'name' => trim((string) ($hccEmployee->name ?: $hccEmployee->employee_code)),
            'email' => $email,
            'password' => Hash::make(self::DEFAULT_FIRST_PASSWORD),
            'permission' => 3,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (in_array('phone', $cols, true)) {
            $insertData['phone'] = !empty($hccEmployee->phone) ? trim((string) $hccEmployee->phone) : null;
        }
        if (in_array('job_title', $cols, true) && !empty($hccEmployee->position)) {
            $insertData['job_title'] = $hccEmployee->position;
        }

        $newUserId = $db->table('users')->insertGetId($insertData);
        return $db->table('users')->where('id', $newUserId)->first();
    }

    /**
     * Validate that primaryEmail and primaryPhone do not collide with another employee/user on HCC.
     *
     * @return array<string, string> Field => error message
     */
    public function validateUniqueContactOnHcc(string $employeeCode, string $primaryEmail, string $primaryPhone): array
    {
        $errors = [];
        $cleanCode = mb_strtolower(trim($employeeCode));
        $cleanEmail = mb_strtolower(trim($primaryEmail));
        $cleanPhone = trim($primaryPhone);
        $normPhone = $this->normalizePhone($cleanPhone);

        try {
            $db = $this->getHccConnection();
            $emp = $db->table('employees')
                ->whereRaw('LOWER(TRIM(employee_code)) = ?', [$cleanCode])
                ->whereNull('deleted_at')
                ->first();

            $empId = $emp->id ?? 0;
            $currentUser = $emp ? $db->table('users')->where('employee_id', $emp->id)->first() : null;
            $currentUserId = $currentUser->id ?? 0;

            if ($cleanEmail !== '') {
                $emailInUsers = $db->table('users')
                    ->whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])
                    ->when($currentUserId > 0, fn ($q) => $q->where('id', '!=', $currentUserId))
                    ->exists();

                $emailInEmployees = $db->table('employees')
                    ->whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])
                    ->whereNull('deleted_at')
                    ->when($empId > 0, fn ($q) => $q->where('id', '!=', $empId))
                    ->exists();

                if ($emailInUsers || $emailInEmployees) {
                    $errors['primary_email'] = 'Email này đã được sử dụng bởi một tài khoản nhân sự khác trên hệ thống.';
                }
            }

            if ($normPhone !== '') {
                $phoneInUsers = $db->table('users')
                    ->when($currentUserId > 0, fn ($q) => $q->where('id', '!=', $currentUserId))
                    ->whereNotNull('phone')
                    ->whereRaw("TRIM(phone) != ''")
                    ->where(function ($q) use ($cleanPhone, $normPhone) {
                        $q->where('phone', $cleanPhone)
                            ->orWhere('phone', $normPhone)
                            ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(TRIM(phone), ' ', ''), '.', ''), '-', ''), '+84', '0') = ?", [$normPhone]);
                    })
                    ->exists();

                $phoneInEmployees = $db->table('employees')
                    ->whereNull('deleted_at')
                    ->when($empId > 0, fn ($q) => $q->where('id', '!=', $empId))
                    ->whereNotNull('phone')
                    ->whereRaw("TRIM(phone) != ''")
                    ->where(function ($q) use ($cleanPhone, $normPhone) {
                        $q->where('phone', $cleanPhone)
                            ->orWhere('phone', $normPhone)
                            ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(TRIM(phone), ' ', ''), '.', ''), '-', ''), '+84', '0') = ?", [$normPhone]);
                    })
                    ->exists();

                if ($phoneInUsers || $phoneInEmployees) {
                    $errors['primary_phone'] = 'Số điện thoại này đã được sử dụng bởi một tài khoản nhân sự khác trên hệ thống.';
                }
            }
        } catch (Throwable $e) {
            $errors['primary_email'] = 'Không thể kiểm tra dữ liệu tài khoản trên hệ thống HCC. Vui lòng thử lại.';
        }

        return $errors;
    }

    /**
     * Backward-compatible alias for attemptHccLogin.
     *
     * @return array{ok: bool, error?: string, profile?: object, hcc_employee?: object, hcc_user?: object|null, matched_source?: string}
     */
    public function attemptMultiSystemLogin(string $identifier, string $password): array
    {
        return $this->attemptHccLogin($identifier, $password);
    }

    private function findAndVerifyConfiguredTable(
        SsoSharedTable $tbl,
        string $raw,
        string $lower,
        string $normPhone,
        string $password,
        ?string $hintCode
    ): ?array {
        if ($tbl->system_key === 'izi_users') {
            return $this->findAndVerifyIzi($raw, $lower, $normPhone, $password, $hintCode);
        }

        if (empty($tbl->password_col)) {
            return null;
        }

        try {
            $conn = $tbl->getDbConnection();
            $query = $conn->table($tbl->table_name);
            $query->where(function ($q) use ($tbl, $raw, $lower, $normPhone, $hintCode) {
                $hasCondition = false;
                if ($tbl->email_col) {
                    $q->whereRaw("LOWER({$tbl->email_col}) = ?", [$lower]);
                    $hasCondition = true;
                }
                if ($tbl->secondary_email_col) {
                    $hasCondition ? $q->orWhereRaw("LOWER({$tbl->secondary_email_col}) = ?", [$lower]) : $q->whereRaw("LOWER({$tbl->secondary_email_col}) = ?", [$lower]);
                    $hasCondition = true;
                }
                if ($tbl->username_col) {
                    $hasCondition ? $q->orWhere($tbl->username_col, $raw) : $q->where($tbl->username_col, $raw);
                    $hasCondition = true;
                }
                if ($tbl->phone_col) {
                    $hasCondition ? $q->orWhere($tbl->phone_col, $raw) : $q->where($tbl->phone_col, $raw);
                    if ($normPhone !== '') {
                        $q->orWhere($tbl->phone_col, $normPhone);
                    }
                    $hasCondition = true;
                }
                if ($tbl->secondary_phone_col) {
                    $hasCondition ? $q->orWhere($tbl->secondary_phone_col, $raw) : $q->where($tbl->secondary_phone_col, $raw);
                    if ($normPhone !== '') {
                        $q->orWhere($tbl->secondary_phone_col, $normPhone);
                    }
                    $hasCondition = true;
                }
                if ($tbl->employee_code_col) {
                    $hasCondition ? $q->orWhere($tbl->employee_code_col, $raw) : $q->where($tbl->employee_code_col, $raw);
                    if ($hintCode) {
                        $q->orWhere($tbl->employee_code_col, $hintCode);
                    }
                }
            });

            $pwCol = $tbl->password_col;
            foreach ($query->get() as $row) {
                if (!empty($row->{$pwCol}) && Hash::check($password, $row->{$pwCol})) {
                    return [
                        'employee_code' => $tbl->employee_code_col ? ($row->{$tbl->employee_code_col} ?? null) : null,
                        'email' => $tbl->email_col ? ($row->{$tbl->email_col} ?? null) : null,
                        'phone' => $tbl->phone_col ? ($row->{$tbl->phone_col} ?? null) : null,
                        'name' => $tbl->name_col ? ($row->{$tbl->name_col} ?? null) : null,
                    ];
                }
            }
        } catch (Throwable $e) {
            return null;
        }

        return null;
    }

    private function findAndVerifyIzi(string $raw, string $lower, string $normPhone, string $password, ?string $hintCode): ?array
    {
        try {
            $query = $this->getHccConnection()->table('users as u')
                ->leftJoin('employees as e', 'u.employee_id', '=', 'e.id')
                ->select('u.*', 'e.employee_code', 'e.email as emp_email', 'e.phone as emp_phone', 'e.name as emp_name');

            $query->where(function ($q) use ($raw, $lower, $normPhone, $hintCode) {
                $q->whereRaw('LOWER(u.email) = ?', [$lower])
                    ->orWhere('u.phone', $raw)
                    ->orWhere('u.secondary_phone', $raw)
                    ->orWhere('u.whatsapp_phone', $raw)
                    ->orWhere('e.employee_code', $raw)
                    ->orWhereRaw('LOWER(e.email) = ?', [$lower])
                    ->orWhere('e.phone', $raw);
                if ($normPhone !== '') {
                    $q->orWhere('u.phone', $normPhone)
                        ->orWhere('u.secondary_phone', $normPhone)
                        ->orWhere('e.phone', $normPhone);
                }
                if ($hintCode) {
                    $q->orWhere('e.employee_code', $hintCode);
                }
            });

            foreach ($query->get() as $row) {
                if (!empty($row->password) && Hash::check($password, $row->password)) {
                    return [
                        'employee_code' => $row->employee_code,
                        'email' => $row->emp_email ?: $row->email,
                        'phone' => $row->emp_phone ?: $row->phone,
                        'name' => $row->emp_name ?: $row->name,
                    ];
                }
            }
        } catch (Throwable $e) {
            return null;
        }
        return null;
    }

    private function findAndVerifyIdc(string $raw, string $lower, string $normPhone, string $password, ?string $hintCode): ?array
    {
        try {
            $query = DB::connection('mysql')->table('users')
                ->where(function ($q) use ($raw, $lower, $normPhone, $hintCode) {
                    $q->whereRaw('LOWER(email) = ?', [$lower])
                        ->orWhereRaw('LOWER(secondary_email) = ?', [$lower])
                        ->orWhere('phone', $raw)
                        ->orWhere('employee_code', $raw);
                    if ($normPhone !== '') {
                        $q->orWhere('phone', $normPhone);
                    }
                    if ($hintCode) {
                        $q->orWhere('employee_code', $hintCode);
                    }
                });

            foreach ($query->get() as $row) {
                if (!empty($row->password) && Hash::check($password, $row->password)) {
                    return [
                        'employee_code' => $row->employee_code,
                        'email' => $row->email,
                        'phone' => $row->phone,
                        'name' => $row->yourname ?: $row->name,
                    ];
                }
            }
        } catch (Throwable $e) {
            return null;
        }
        return null;
    }

    private function findAndVerifyLearning(string $raw, string $lower, string $normPhone, string $password, ?string $hintCode): ?array
    {
        try {
            $query = DB::connection('learning')->table('users')
                ->where(function ($q) use ($raw, $lower, $normPhone, $hintCode) {
                    $q->whereRaw('LOWER(email) = ?', [$lower])
                        ->orWhere('username', $raw)
                        ->orWhere('phone', $raw)
                        ->orWhere('secondary_phone', $raw)
                        ->orWhere('whatsapp_phone', $raw)
                        ->orWhere('employee_code', $raw);
                    if ($normPhone !== '') {
                        $q->orWhere('phone', $normPhone)
                            ->orWhere('secondary_phone', $normPhone);
                    }
                    if ($hintCode) {
                        $q->orWhere('employee_code', $hintCode);
                    }
                });

            foreach ($query->get() as $row) {
                if (!empty($row->password) && Hash::check($password, $row->password)) {
                    return [
                        'employee_code' => $row->employee_code,
                        'email' => $row->email,
                        'phone' => $row->phone,
                        'name' => $row->name,
                    ];
                }
            }
        } catch (Throwable $e) {
            return null;
        }
        return null;
    }

    private function findAndVerifyCrm(string $raw, string $lower, string $normPhone, string $password): ?array
    {
        try {
            $query = DB::connection('bds_crm')->table('users')
                ->where(function ($q) use ($raw, $lower, $normPhone) {
                    $q->whereRaw('LOWER(email) = ?', [$lower])
                        ->orWhere('phone', $raw);
                    if ($normPhone !== '') {
                        $q->orWhere('phone', $normPhone);
                    }
                });

            foreach ($query->get() as $row) {
                if (!empty($row->password_hash) && Hash::check($password, $row->password_hash)) {
                    return [
                        'employee_code' => $row->employee_code ?? null,
                        'email' => $row->email,
                        'phone' => $row->phone,
                        'name' => $row->full_name,
                    ];
                }
            }
        } catch (Throwable $e) {
            return null;
        }
        return null;
    }

    private function findAndVerifyIdcTool(string $raw, string $lower, string $normPhone, string $password): ?array
    {
        try {
            $query = DB::connection('idc_tool')->table('users')
                ->where(function ($q) use ($raw, $lower, $normPhone) {
                    $q->whereRaw('LOWER(email) = ?', [$lower])
                        ->orWhere('phone', $raw);
                    if ($normPhone !== '') {
                        $q->orWhere('phone', $normPhone);
                    }
                });

            foreach ($query->get() as $row) {
                if (!empty($row->password) && Hash::check($password, $row->password)) {
                    return [
                        'employee_code' => $row->employee_code ?? null,
                        'email' => $row->email,
                        'phone' => $row->phone,
                        'name' => $row->name,
                    ];
                }
            }
        } catch (Throwable $e) {
            return null;
        }
        return null;
    }

    public function resolveHccEmployee(?string $employeeCode, ?string $email, ?string $phone): ?object
    {
        $db = $this->getHccConnection();

        if (!empty($employeeCode)) {
            $emp = $db->table('employees')->where('employee_code', trim($employeeCode))->whereNull('deleted_at')->first();
            if ($emp) {
                return $emp;
            }
        }

        if (!empty($email)) {
            $lower = mb_strtolower(trim($email));
            $emp = $db->table('employees')->whereRaw('LOWER(email) = ?', [$lower])->whereNull('deleted_at')->first();
            if ($emp) {
                return $emp;
            }
            $user = $db->table('users')->whereRaw('LOWER(email) = ?', [$lower])->first();
            if ($user && $user->employee_id) {
                $emp = $db->table('employees')->where('id', $user->employee_id)->whereNull('deleted_at')->first();
                if ($emp) {
                    return $emp;
                }
            }
        }

        if (!empty($phone)) {
            $norm = $this->normalizePhone($phone);
            $emp = $db->table('employees')
                ->where(function ($q) use ($phone, $norm) {
                    $q->where('phone', $phone);
                    if ($norm !== '') {
                        $q->orWhere('phone', $norm);
                    }
                })
                ->whereNull('deleted_at')
                ->first();
            if ($emp) {
                return $emp;
            }
        }

        return null;
    }

    public function getOrCreateSsoProfile(object $hccEmployee, ?object $hccUser, bool $requiresSetup = false): object
    {
        $rawEmpEmail = !$this->isPlaceholderEmail($hccEmployee->email ?? null) ? trim((string) $hccEmployee->email) : null;
        $rawUserEmail = ($hccUser && !$this->isPlaceholderEmail($hccUser->email ?? null)) ? trim((string) $hccUser->email) : null;
        $primaryEmail = $rawEmpEmail ?: $rawUserEmail;
        $primaryPhone = $hccEmployee->phone ?: ($hccUser->phone ?? null);

        $extraEmails = [];
        if ($rawUserEmail && $primaryEmail && mb_strtolower($rawUserEmail) !== mb_strtolower($primaryEmail)) {
            $extraEmails[] = $rawUserEmail;
        }

        $extraPhones = [];
        if ($hccUser) {
            foreach ([$hccUser->secondary_phone ?? null, $hccUser->whatsapp_phone ?? null] as $p) {
                if (!empty($p) && $p !== $primaryPhone && !in_array($p, $extraPhones, true)) {
                    $extraPhones[] = $p;
                }
            }
        }

        $existing = DB::table('sso_profiles')->where('employee_code', $hccEmployee->employee_code)->first();
        if ($existing) {
            $existingEmail = !$this->isPlaceholderEmail($existing->primary_email ?? null) ? $existing->primary_email : null;
            $updatePayload = [
                'hcc_employee_id' => $hccEmployee->id,
                'hcc_user_id' => $hccUser->id ?? null,
                'name' => $hccEmployee->name ?: ($hccUser->name ?? $existing->name),
                'primary_email' => $primaryEmail ?: $existingEmail,
                'extra_emails' => json_encode(array_values(array_unique($extraEmails))),
                'primary_phone' => $primaryPhone ?: $existing->primary_phone,
                'extra_phones' => json_encode(array_values(array_unique($extraPhones))),
                'updated_at' => now(),
            ];
            if ($requiresSetup) {
                $updatePayload['standardized_at'] = null;
            }

            DB::table('sso_profiles')->where('id', $existing->id)->update($updatePayload);

            return DB::table('sso_profiles')->find($existing->id);
        }

        $id = DB::table('sso_profiles')->insertGetId([
            'employee_code' => $hccEmployee->employee_code,
            'hcc_employee_id' => $hccEmployee->id,
            'hcc_user_id' => $hccUser->id ?? null,
            'name' => $hccEmployee->name ?: ($hccUser->name ?? $hccEmployee->employee_code),
            'primary_email' => $primaryEmail,
            'extra_emails' => json_encode(array_values(array_unique($extraEmails))),
            'primary_phone' => $primaryPhone,
            'extra_phones' => json_encode(array_values(array_unique($extraPhones))),
            'standardized_at' => $requiresSetup ? null : now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('sso_profiles')->find($id);
    }

    /**
     * Save standardized profile and sync to HCC (izi) + all connected systems.
     */
    public function saveStandardizedProfile(
        string $employeeCode,
        string $primaryEmail,
        array $extraEmails,
        string $primaryPhone,
        array $extraPhones,
        ?string $newPassword = null
    ): object {
        $profile = DB::table('sso_profiles')->where('employee_code', $employeeCode)->first();
        abort_unless($profile, 404, 'Không tìm thấy hồ sơ SSO.');

        $primaryEmail = mb_strtolower(trim($primaryEmail));
        $normalizedPhone = $this->normalizePhone($primaryPhone);
        $primaryPhone = $normalizedPhone !== '' ? $normalizedPhone : trim($primaryPhone);

        $cleanExtraEmails = array_values(array_unique(array_filter(array_map(function ($e) use ($primaryEmail) {
            $e = mb_strtolower(trim((string) $e));
            return ($e !== '' && $e !== $primaryEmail) ? $e : null;
        }, $extraEmails))));

        $cleanExtraPhones = array_values(array_unique(array_filter(array_map(function ($p) use ($primaryPhone) {
            $p = trim((string) $p);
            return ($p !== '' && $p !== $primaryPhone) ? $p : null;
        }, $extraPhones))));

        $hashedPassword = $newPassword ? Hash::make($newPassword) : null;
        $hccUserId = $profile->hcc_user_id ?? null;

        // 1. Primary source of truth: Update HCC (employees & users)
        $hccConn = $this->getHccConnection();
        $emp = $hccConn->table('employees')
            ->whereRaw('LOWER(TRIM(employee_code)) = ?', [mb_strtolower(trim($employeeCode))])
            ->whereNull('deleted_at')
            ->first();

        if ($emp) {
            $hccConn->table('employees')
                ->where('id', $emp->id)
                ->update([
                    'email' => $primaryEmail,
                    'phone' => $primaryPhone,
                    'updated_at' => now(),
                ]);

            $existingUser = $hccConn->table('users')->where('employee_id', $emp->id)->first();
            if (!$existingUser) {
                $existingUser = $this->createInitialHccUser($emp);
            }

            $userCols = $hccConn->getSchemaBuilder()->getColumnListing('users');
            $userUpdate = [
                'email' => $primaryEmail,
                'updated_at' => now(),
            ];
            if (in_array('phone', $userCols, true)) {
                $userUpdate['phone'] = $primaryPhone;
            }
            if (in_array('secondary_phone', $userCols, true)) {
                $userUpdate['secondary_phone'] = $cleanExtraPhones[0] ?? null;
            }
            if (in_array('whatsapp_phone', $userCols, true)) {
                $userUpdate['whatsapp_phone'] = $cleanExtraPhones[1] ?? null;
            }
            if (in_array('is_active', $userCols, true)) {
                $userUpdate['is_active'] = 1;
            }
            if ($hashedPassword) {
                $userUpdate['password'] = $hashedPassword;
            }

            $hccConn->table('users')
                ->where('id', $existingUser->id)
                ->update($userUpdate);

            $hccUserId = $existingUser->id;
        }

        // 2. Update SSO profile record
        DB::table('sso_profiles')->where('id', $profile->id)->update([
            'hcc_employee_id' => $emp->id ?? $profile->hcc_employee_id,
            'hcc_user_id' => $hccUserId,
            'primary_email' => $primaryEmail,
            'extra_emails' => json_encode($cleanExtraEmails),
            'primary_phone' => $primaryPhone,
            'extra_phones' => json_encode($cleanExtraPhones),
            'standardized_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Best-effort sync to local CMS users & other connected target DBs
        try {
            $localUser = DB::connection('mysql')->table('users')->where('employee_code', $employeeCode)->first();
            if ($localUser) {
                $localEmailTaken = DB::connection('mysql')->table('users')
                    ->whereRaw('LOWER(email) = ?', [$primaryEmail])
                    ->where('id', '!=', $localUser->id)
                    ->exists();
                $localUpdate = [
                    'phone' => $primaryPhone,
                    'updated_at' => now(),
                ];
                if (!$localEmailTaken) {
                    $localUpdate['email'] = $primaryEmail;
                }
                if ($hashedPassword) {
                    $localUpdate['password'] = $hashedPassword;
                }
                DB::connection('mysql')->table('users')->where('id', $localUser->id)->update($localUpdate);
            }
        } catch (Throwable $e) {
        }

        try {
            $targets = SsoSharedTable::getActiveTables()
                ->where('role_type', 'sync_target')
                ->where('can_sync', true);

            foreach ($targets as $tbl) {
                if ($tbl->system_key === 'idc_users' || empty($tbl->employee_code_col)) {
                    continue;
                }
                try {
                    $conn = $tbl->getDbConnection();
                    $targetRow = $conn->table($tbl->table_name)
                        ->where($tbl->employee_code_col, $employeeCode)
                        ->first();
                    if (!$targetRow) {
                        continue;
                    }
                    $upd = [];
                    if ($tbl->email_col) {
                        $emailTaken = $conn->table($tbl->table_name)
                            ->whereRaw("LOWER({$tbl->email_col}) = ?", [$primaryEmail])
                            ->where('id', '!=', $targetRow->id)
                            ->exists();
                        if (!$emailTaken) {
                            $upd[$tbl->email_col] = $primaryEmail;
                        }
                    }
                    if ($tbl->phone_col) {
                        $upd[$tbl->phone_col] = $primaryPhone;
                    }
                    if ($hashedPassword && $tbl->password_col) {
                        $upd[$tbl->password_col] = $hashedPassword;
                    }
                    if (!empty($upd)) {
                        $conn->table($tbl->table_name)->where('id', $targetRow->id)->update($upd);
                    }
                } catch (Throwable $e) {
                }
            }
        } catch (Throwable $e) {
        }

        return DB::table('sso_profiles')->where('id', $profile->id)->first();
    }

    public function buildSignedCallbackUrl(array $appConfig, object $profile, ?object $hccUser = null): string
    {
        $payload = [
            'employee_code' => $profile->employee_code,
            'name' => $profile->name,
            'email' => $profile->primary_email,
            'phone' => $profile->primary_phone,
            'permission' => $hccUser->permission ?? 3,
            'avatar' => $hccUser->avatar ?? null,
            'timestamp' => now()->timestamp,
            'nonce' => Str::random(16),
        ];

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $encoded = rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        $signature = hash_hmac('sha256', $encoded, (string) config('sso.secret'));

        $base = rtrim($appConfig['url'], '/') . '/' . ltrim($appConfig['callback_path'], '/');
        return $base . '?payload=' . urlencode($encoded) . '&signature=' . $signature;
    }

    public function verifySignedPayload(string $encodedPayload, string $signature): ?array
    {
        $secret = (string) config('sso.secret');
        if ($secret === '' || $encodedPayload === '' || $signature === '') {
            return null;
        }

        $expected = hash_hmac('sha256', $encodedPayload, $secret);
        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $json = base64_decode(strtr($encodedPayload, '-_', '+/'), true);
        if ($json === false) {
            return null;
        }

        $payload = json_decode($json, true);
        if (!is_array($payload) || empty($payload['timestamp'])) {
            return null;
        }

        $ttl = (int) config('sso.token_ttl', 300);
        if (abs(now()->timestamp - (int) $payload['timestamp']) > $ttl) {
            return null;
        }

        return $payload;
    }

    public function makeRememberToken(string $employeeCode, ?int $hccUserId = null): string
    {
        $payload = [
            'employee_code' => $employeeCode,
            'hcc_user_id' => $hccUserId,
            'exp' => now()->addDays(30)->timestamp,
        ];
        $encoded = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $encoded, (string) config('sso.secret'));
        return $encoded . '.' . $sig;
    }

    public function verifyRememberToken(?string $token): ?array
    {
        if (!$token || !str_contains($token, '.')) {
            return null;
        }
        [$encoded, $sig] = explode('.', $token, 2);
        $secret = (string) config('sso.secret');
        if ($secret === '' || !hash_equals(hash_hmac('sha256', $encoded, $secret), $sig)) {
            return null;
        }
        $json = base64_decode(strtr($encoded, '-_', '+/'), true);
        $data = $json !== false ? json_decode($json, true) : null;
        if (!is_array($data) || empty($data['employee_code']) || empty($data['exp'])) {
            return null;
        }
        if (now()->timestamp > (int) $data['exp']) {
            return null;
        }
        return $data;
    }

    public function resolveAvatarUrl(?string $raw): ?string
    {
        if (empty($raw)) {
            return null;
        }
        $trimmed = trim($raw);
        if (Str::startsWith($trimmed, ['http://', 'https://', 'data:', '//'])) {
            return $trimmed;
        }
        $rel = ltrim($trimmed, '/');
        if (file_exists(public_path($rel))) {
            return asset($rel);
        }
        $siblingIziFile = base_path('../izi/public/' . $rel);
        if (is_file($siblingIziFile) && is_readable($siblingIziFile)) {
            $mime = @mime_content_type($siblingIziFile) ?: 'image/jpeg';
            $data = @file_get_contents($siblingIziFile);
            if ($data !== false) {
                return 'data:' . $mime . ';base64,' . base64_encode($data);
            }
        }
        $hccBaseUrl = rtrim((string) config('sso.apps.izi.url', 'https://hcc.indochinerealestate.vn'), '/');
        return $hccBaseUrl . '/' . $rel;
    }

    public function resolveAvatarPair(?object $hccUser = null, ?object $hccEmployee = null, ?object $localUser = null): array
    {
        $hccUrl = $this->resolveAvatarUrl($hccUser->avatar ?? ($hccEmployee->avatar ?? null));
        $authAvatar = \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->avatar : null;
        $localUrl = $this->resolveAvatarUrl($localUser->avatar ?? $authAvatar);
        $primary = $hccUrl ?: $localUrl;
        $fallback = ($hccUrl && $localUrl && $hccUrl !== $localUrl) ? $localUrl : null;

        return [
            'primary' => $primary,
            'fallback' => $fallback,
        ];
    }

    public function getHeaderAvatar(?object $hccUser = null, ?object $hccEmployee = null, ?object $localUser = null): array
    {
        try {
            if ($hccUser === null && $localUser === null) {
                $empCode = session('sso_employee_code');
                if (!$empCode && request()->hasCookie('sso_remember')) {
                    $tokenData = $this->verifyRememberToken(request()->cookie('sso_remember'));
                    $empCode = $tokenData['employee_code'] ?? null;
                }
                if ($empCode) {
                    $localUser = \App\Models\User::where('employee_code', $empCode)->first();
                    $hccEmployee = $this->resolveHccEmployee($empCode, null, null);
                    if ($hccEmployee) {
                        $hccUser = $this->getHccConnection()->table('users')
                            ->where('employee_id', $hccEmployee->id)
                            ->first();
                    }
                }
            }
            return $this->resolveAvatarPair($hccUser, $hccEmployee, $localUser);
        } catch (Throwable $e) {
            return ['primary' => null, 'fallback' => null];
        }
    }
}
