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
    public function getHccConnection(): ConnectionInterface
    {
        try {
            $tbl = SsoSharedTable::whereIn('system_key', ['izi_employees', 'izi_users'])
                ->where('is_active', true)
                ->first();
            if ($tbl) {
                $conn = $tbl->getDbConnection();
                $conn->getPdo();
                return $conn;
            }

            $cfg = SharedDbConfig::where('code', 'hcc_izi')
                ->where('is_active', true)
                ->first();
            if ($cfg) {
                $conn = $cfg->connectSharedDb();
                $conn->getPdo();
                return $conn;
            }
        } catch (Throwable $e) {
        }

        return DB::connection('izi');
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

        $hccEmployee = $this->resolveHccEmployee(null, $lowerEmail, null);

        if (!$hccEmployee) {
            return [
                'ok' => false,
                'error' => "Email Google ({$googleEmail}) chưa được liên kết với tài khoản / Mã nhân viên nào trên hệ thống HCC.",
            ];
        }

        if (in_array($hccEmployee->status, ['resigned', 'inactive'], true)) {
            return [
                'ok' => false,
                'error' => 'Nhân sự này hiện không còn hoạt động trên hệ thống HCC.',
            ];
        }

        $hccUser = $this->getHccConnection()->table('users')
            ->where('employee_id', $hccEmployee->id)
            ->first();

        if ($hccUser && isset($hccUser->is_active) && !$hccUser->is_active) {
            return [
                'ok' => false,
                'error' => 'Tài khoản HCC của bạn đang bị khóa. Vui lòng liên hệ quản trị viên.',
            ];
        }

        $profile = $this->getOrCreateSsoProfile($hccEmployee, $hccUser);

        return [
            'ok' => true,
            'profile' => $profile,
            'hcc_employee' => $hccEmployee,
            'hcc_user' => $hccUser,
            'matched_source' => 'google',
        ];
    }

    /**
     * Attempt login strictly using HCC account (izi.users + izi.employees).
     *
     * @return array{ok: bool, error?: string, profile?: object, hcc_employee?: object, hcc_user?: object|null, matched_source?: string}
     */
    public function attemptHccLogin(string $identifier, string $password): array
    {
        $identifier = trim($identifier);
        $normalizedPhone = $this->normalizePhone($identifier);
        $lowerIdentifier = mb_strtolower($identifier);

        $matched = $this->findAndVerifyIzi($identifier, $lowerIdentifier, $normalizedPhone, $password, null);

        if (!$matched) {
            return [
                'ok' => false,
                'error' => 'Tài khoản hoặc mật khẩu HCC không chính xác.',
            ];
        }

        // Resolve canonical HCC Employee (izi.employees)
        $hccEmployee = $this->resolveHccEmployee(
            $matched['employee_code'] ?? null,
            $matched['email'] ?? null,
            $matched['phone'] ?? null
        );

        if (!$hccEmployee) {
            return [
                'ok' => false,
                'error' => 'Tài khoản của bạn chưa có Mã nhân viên trên hệ thống HCC. Vui lòng liên hệ nhân sự để cập nhật mã NV trước khi đăng nhập.',
            ];
        }

        if (in_array($hccEmployee->status, ['resigned', 'inactive'], true)) {
            return [
                'ok' => false,
                'error' => 'Nhân sự này hiện không còn hoạt động trên hệ thống HCC.',
            ];
        }

        $hccUser = $this->getHccConnection()->table('users')
            ->where('employee_id', $hccEmployee->id)
            ->first();

        if ($hccUser && isset($hccUser->is_active) && !$hccUser->is_active) {
            return [
                'ok' => false,
                'error' => 'Tài khoản HCC của bạn đang bị khóa. Vui lòng liên hệ quản trị viên.',
            ];
        }

        $profile = $this->getOrCreateSsoProfile($hccEmployee, $hccUser);

        return [
            'ok' => true,
            'profile' => $profile,
            'hcc_employee' => $hccEmployee,
            'hcc_user' => $hccUser,
            'matched_source' => 'hcc',
        ];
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

    public function getOrCreateSsoProfile(object $hccEmployee, ?object $hccUser): object
    {
        $primaryEmail = $hccEmployee->email ?: ($hccUser->email ?? null);
        $primaryPhone = $hccEmployee->phone ?: ($hccUser->phone ?? null);

        $extraEmails = [];
        if ($hccUser && !empty($hccUser->email) && mb_strtolower($hccUser->email) !== mb_strtolower((string) $primaryEmail)) {
            $extraEmails[] = $hccUser->email;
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
            DB::table('sso_profiles')->where('id', $existing->id)->update([
                'hcc_employee_id' => $hccEmployee->id,
                'hcc_user_id' => $hccUser->id ?? null,
                'name' => $hccEmployee->name ?: ($hccUser->name ?? $existing->name),
                'primary_email' => $primaryEmail ?: $existing->primary_email,
                'extra_emails' => json_encode(array_values(array_unique($extraEmails))),
                'primary_phone' => $primaryPhone ?: $existing->primary_phone,
                'extra_phones' => json_encode(array_values(array_unique($extraPhones))),
                'updated_at' => now(),
            ]);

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
            'standardized_at' => now(),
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
        $oldEmail = $profile->primary_email;
        $oldPhone = $profile->primary_phone;

        $cleanExtraEmails = array_values(array_unique(array_filter(array_map(function ($e) use ($primaryEmail) {
            $e = trim((string) $e);
            return ($e !== '' && mb_strtolower($e) !== mb_strtolower($primaryEmail)) ? $e : null;
        }, $extraEmails))));

        $cleanExtraPhones = array_values(array_unique(array_filter(array_map(function ($p) use ($primaryPhone) {
            $p = trim((string) $p);
            return ($p !== '' && $p !== $primaryPhone) ? $p : null;
        }, $extraPhones))));

        DB::table('sso_profiles')->where('id', $profile->id)->update([
            'primary_email' => $primaryEmail,
            'extra_emails' => json_encode($cleanExtraEmails),
            'primary_phone' => $primaryPhone,
            'extra_phones' => json_encode($cleanExtraPhones),
            'standardized_at' => now(),
            'updated_at' => now(),
        ]);

        $hashedPassword = $newPassword ? Hash::make($newPassword) : null;

        // 1. Update HCC (employees & users)
        try {
            $hccConn = $this->getHccConnection();
            $hccConn->table('employees')
                ->where('employee_code', $employeeCode)
                ->update([
                    'email' => $primaryEmail,
                    'phone' => $primaryPhone,
                    'updated_at' => now(),
                ]);

            $emp = $hccConn->table('employees')->where('employee_code', $employeeCode)->first();
            if ($emp) {
                $userUpdate = [
                    'email' => $primaryEmail,
                    'phone' => $primaryPhone,
                    'secondary_phone' => $cleanExtraPhones[0] ?? null,
                    'whatsapp_phone' => $cleanExtraPhones[1] ?? null,
                    'updated_at' => now(),
                ];
                if ($hashedPassword) {
                    $userUpdate['password'] = $hashedPassword;
                }
                $hccConn->table('users')
                    ->where('employee_id', $emp->id)
                    ->update($userUpdate);
            }
        } catch (Throwable $e) {
            // Keep going so other DBs still sync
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
