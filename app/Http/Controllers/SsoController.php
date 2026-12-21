<?php

namespace App\Http\Controllers;

use App\Models\SsoApp;
use App\Models\User;
use App\Services\SsoAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SsoController extends Controller
{
    private SsoAuthService $ssoService;

    public function __construct(SsoAuthService $ssoService)
    {
        $this->ssoService = $ssoService;
    }

    public function showLogin(Request $request)
    {
        $appKey = $this->resolveAppKey($request->query('app'));
        if ($appKey) {
            session(['sso_pending_app' => $appKey]);
        } else {
            session()->forget('sso_pending_app');
        }

        if ($request->filled('redirect')) {
            session(['sso_pending_redirect' => $request->query('redirect')]);
        }

        // Already logged into SSO portal (or restore from 30-day remember cookie)
        $this->restoreSessionFromCookie($request);
        if (session()->has('sso_employee_code')) {
            $employeeCode = (string) session('sso_employee_code');
            $profile = DB::table('sso_profiles')->where('employee_code', $employeeCode)->first();
            if ($profile) {
                if (session('sso_force_setup') || $this->ssoService->employeeRequiresSetup($employeeCode)) {
                    session(['sso_force_setup' => true]);
                    return redirect()->route('sso.profile');
                }
                if ($appKey) {
                    return $this->redirectToApp($appKey, $profile);
                }
                return redirect()->route('sso.apps');
            }
        }

        $targetApp = $appKey ? SsoApp::findActiveByKey($appKey) : null;
        return view('sso.login', compact('targetApp', 'appKey'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'identifier.required' => 'Vui lòng nhập Mã nhân viên, Email hoặc Số điện thoại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        if ($request->filled('app')) {
            $appKey = $this->resolveAppKey($request->input('app'));
            if ($appKey) {
                session(['sso_pending_app' => $appKey]);
            }
        }

        $result = $this->ssoService->attemptHccLogin(
            $request->input('identifier'),
            $request->input('password')
        );

        if (!$result['ok']) {
            return back()
                ->withErrors(['identifier' => $result['error']])
                ->withInput($request->only('identifier', 'app'));
        }

        $profile = $result['profile'];
        $requiresSetup = !empty($result['requires_setup']);

        session([
            'sso_employee_code' => $profile->employee_code,
            'sso_hcc_user_id' => $result['hcc_user']->id ?? null,
            'sso_hcc_employee_id' => $result['hcc_employee']->id ?? null,
            'sso_matched_source' => $result['matched_source'] ?? 'hcc',
            'sso_force_setup' => $requiresSetup,
            'sso_wants_remember' => $request->boolean('remember', true),
        ]);

        if ($requiresSetup) {
            $msg = !empty($result['is_new_account'])
                ? 'Đã khởi tạo tài khoản thành công! Vui lòng cập nhật Email, Số điện thoại và đổi mật khẩu mới (khác mật khẩu mặc định Idc@123) để hoàn tất đăng nhập lần đầu.'
                : 'Đây là lần đăng nhập đầu tiên với mật khẩu mặc định. Vui lòng cập nhật Email, Số điện thoại và đổi mật khẩu mới (khác Idc@123) để tiếp tục.';

            return redirect()->route('sso.profile')->with('info', $msg);
        }

        if ($request->boolean('remember', true)) {
            $this->queueRememberCookie($request, $profile->employee_code, $result['hcc_user']->id ?? null);
        }

        $pendingApp = session()->pull('sso_pending_app');
        if ($pendingApp) {
            return $this->redirectToApp($pendingApp, $profile);
        }

        return redirect()->route('sso.apps');
    }

    public function redirectToGoogle(Request $request)
    {
        if ($request->filled('app')) {
            $appKey = $this->resolveAppKey($request->query('app'));
            if ($appKey) {
                session(['sso_pending_app' => $appKey]);
            }
        }

        return Socialite::driver('google')
            ->redirectUrl(url('/auth/google/callback'))
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(url('/auth/google/callback'))
                ->user();
        } catch (Throwable $e) {
            return redirect()->route('sso.login')
                ->withErrors(['identifier' => 'Đăng nhập Google thất bại hoặc đã bị hủy. Vui lòng thử lại.']);
        }

        $result = $this->ssoService->attemptGoogleLogin(
            (string) $googleUser->getEmail(),
            $googleUser->getId()
        );

        if (!$result['ok']) {
            return redirect()->route('sso.login')
                ->withErrors(['identifier' => $result['error']]);
        }

        $profile = $result['profile'];
        $requiresSetup = !empty($result['requires_setup']);

        session([
            'sso_employee_code' => $profile->employee_code,
            'sso_hcc_user_id' => $result['hcc_user']->id ?? null,
            'sso_hcc_employee_id' => $result['hcc_employee']->id ?? null,
            'sso_matched_source' => 'google',
            'sso_force_setup' => $requiresSetup,
            'sso_wants_remember' => true,
        ]);

        if ($requiresSetup) {
            return redirect()->route('sso.profile')
                ->with('info', 'Vui lòng cập nhật thông tin đăng nhập và thiết lập mật khẩu mới (khác mật khẩu mặc định Idc@123) để hoàn tất kích hoạt tài khoản.');
        }

        $this->queueRememberCookie(request(), $profile->employee_code, $result['hcc_user']->id ?? null);

        $pendingApp = session()->pull('sso_pending_app');
        if ($pendingApp) {
            return $this->redirectToApp($pendingApp, $profile);
        }

        return redirect()->route('sso.apps');
    }

    public function showProfile(Request $request)
    {
        $this->restoreSessionFromCookie($request);
        $employeeCode = session('sso_employee_code');
        if (!$employeeCode) {
            return redirect()->route('sso.login');
        }

        $profile = DB::table('sso_profiles')->where('employee_code', $employeeCode)->first();
        if (!$profile) {
            session()->forget('sso_employee_code');
            return redirect()->route('sso.login');
        }

        $isForceSetup = (bool) session('sso_force_setup') || $this->ssoService->employeeRequiresSetup((string) $employeeCode);
        if ($isForceSetup) {
            session(['sso_force_setup' => true]);
        }

        $displayEmail = $this->ssoService->isPlaceholderEmail($profile->primary_email ?? null)
            ? ''
            : (string) $profile->primary_email;

        $extraEmails = json_decode($profile->extra_emails ?? '[]', true) ?: [];
        $extraPhones = json_decode($profile->extra_phones ?? '[]', true) ?: [];

        return view('sso.profile', compact('profile', 'extraEmails', 'extraPhones', 'isForceSetup', 'displayEmail'));
    }

    public function updateProfile(Request $request)
    {
        $employeeCode = session('sso_employee_code');
        if (!$employeeCode) {
            return redirect()->route('sso.login');
        }

        $request->validate([
            'primary_email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) {
                    if ($this->ssoService->isPlaceholderEmail((string) $value)) {
                        $fail('Vui lòng nhập địa chỉ Email cá nhân / công việc thực tế của bạn.');
                    }
                },
            ],
            'primary_phone' => [
                'required',
                'string',
                'max:30',
                function ($attribute, $value, $fail) {
                    $norm = $this->ssoService->normalizePhone((string) $value);
                    if (strlen($norm) < 9 || strlen($norm) > 15) {
                        $fail('Số điện thoại không hợp lệ (vui lòng nhập đúng số điện thoại từ 9 đến 15 chữ số).');
                    }
                },
            ],
            'new_password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if ($this->ssoService->isPlainDefaultPassword((string) $value)) {
                        $fail('Mật khẩu mới bắt buộc phải khác mật khẩu mặc định (Idc@123).');
                    }
                },
            ],
        ], [
            'primary_email.required' => 'Vui lòng nhập địa chỉ Email.',
            'primary_email.email' => 'Địa chỉ Email không đúng định dạng.',
            'primary_phone.required' => 'Vui lòng nhập Số điện thoại.',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới (bắt buộc đổi mật khẩu).',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $contactErrors = $this->ssoService->validateUniqueContactOnHcc(
            (string) $employeeCode,
            (string) $request->input('primary_email'),
            (string) $request->input('primary_phone')
        );

        if (!empty($contactErrors)) {
            return back()
                ->withErrors($contactErrors)
                ->withInput($request->only('primary_email', 'primary_phone'));
        }

        $profile = $this->ssoService->saveStandardizedProfile(
            (string) $employeeCode,
            trim((string) $request->input('primary_email')),
            [],
            trim((string) $request->input('primary_phone')),
            [],
            (string) $request->input('new_password')
        );

        session([
            'sso_hcc_user_id' => $profile->hcc_user_id ?? session('sso_hcc_user_id'),
            'sso_hcc_employee_id' => $profile->hcc_employee_id ?? session('sso_hcc_employee_id'),
        ]);
        session()->forget(['sso_force_setup', 'sso_pending_app']);

        if (session()->pull('sso_wants_remember', true)) {
            $this->queueRememberCookie($request, $profile->employee_code, $profile->hcc_user_id ? (int) $profile->hcc_user_id : null);
        }

        return redirect()->route('sso.apps')
            ->with(
                'login_guide_notice',
                'Cập nhật thông tin và đổi mật khẩu thành công! Từ lần sau, bạn có thể dùng 1 trong 3 thông tin: Mã nhân viên, Email hoặc Số điện thoại kết hợp với mật khẩu vừa đổi để đăng nhập vào hệ thống.'
            );
    }

    public function apps(Request $request)
    {
        $this->restoreSessionFromCookie($request);
        $employeeCode = session('sso_employee_code');
        if (!$employeeCode) {
            return redirect()->route('sso.login');
        }

        $hccEmployee = $this->ssoService->resolveHccEmployee($employeeCode, null, null);
        $hccUser = $hccEmployee
            ? $this->ssoService->getHccConnection()->table('users')->where('employee_id', $hccEmployee->id)->first()
            : null;

        if ($hccEmployee && ($hccEmployee->status ?? '') === 'resigned') {
            return $this->forceLogoutWithError($request, "Nhân viên {$hccEmployee->name} (Mã NV: {$hccEmployee->employee_code}) đang ở trạng thái Đã nghỉ việc trên hệ thống HCC.");
        }

        if ($hccUser && isset($hccUser->is_active) && !(bool) $hccUser->is_active) {
            return $this->forceLogoutWithError($request, 'Tài khoản của bạn hiện đang bị khóa trên hệ thống HCC. Vui lòng liên hệ Quản trị viên.');
        }

        $requiresSetup = (bool) session('sso_force_setup')
            || ($hccEmployee && (!$hccUser || $this->ssoService->isDefaultPassword($hccUser->password ?? null)));

        if ($requiresSetup) {
            if ($hccEmployee) {
                $this->ssoService->getOrCreateSsoProfile($hccEmployee, $hccUser, true);
            }
            session(['sso_force_setup' => true]);
            return redirect()->route('sso.profile')
                ->with('info', 'Vui lòng cập nhật thông tin đăng nhập và đổi mật khẩu mới (khác mật khẩu mặc định Idc@123) trước khi chọn phần mềm.');
        }

        if ($hccEmployee) {
            $profile = $this->ssoService->getOrCreateSsoProfile($hccEmployee, $hccUser, false);
            session([
                'sso_hcc_user_id' => $hccUser->id ?? session('sso_hcc_user_id'),
                'sso_hcc_employee_id' => $hccEmployee->id,
            ]);
        } else {
            $profile = DB::table('sso_profiles')->where('employee_code', $employeeCode)->first();
        }

        if (!$profile) {
            session()->forget('sso_employee_code');
            return redirect()->route('sso.login');
        }

        $localUser = User::where('employee_code', $employeeCode)->first();
        if (!$localUser && !empty($profile->primary_email)) {
            $localUser = User::where('email', mb_strtolower(trim($profile->primary_email)))->first();
        }
        $isAdmin = $localUser && $localUser->status === 'active' && (int) $localUser->permission === 1;

        $apps = SsoApp::getActiveApps();
        return view('sso.apps', compact('profile', 'apps', 'hccEmployee', 'hccUser', 'localUser', 'isAdmin'));
    }

    public function launch(Request $request, string $app)
    {
        $this->restoreSessionFromCookie($request);
        $employeeCode = session('sso_employee_code');
        if (!$employeeCode) {
            return redirect()->route('sso.login', ['app' => $app]);
        }

        if (session('sso_force_setup') || $this->ssoService->employeeRequiresSetup((string) $employeeCode)) {
            session(['sso_force_setup' => true]);
            return redirect()->route('sso.profile')
                ->with('info', 'Vui lòng hoàn tất cập nhật thông tin và đổi mật khẩu mới (khác mật khẩu mặc định Idc@123) trước khi truy cập phần mềm.');
        }

        $appKey = $this->resolveAppKey($app);
        if (!$appKey) {
            abort(404, 'Ứng dụng không tồn tại trong hệ thống.');
        }

        $profile = DB::table('sso_profiles')->where('employee_code', $employeeCode)->first();
        if (!$profile) {
            return redirect()->route('sso.login');
        }
        return $this->redirectToApp($appKey, $profile);
    }

    public function localLogin(Request $request)
    {
        $payload = $this->ssoService->verifySignedPayload(
            (string) $request->query('payload'),
            (string) $request->query('signature')
        );

        abort_unless($payload, 403, 'Token SSO không hợp lệ hoặc đã hết hạn.');

        $user = User::where('employee_code', $payload['employee_code'])->first();
        if (!$user && !empty($payload['email'])) {
            $user = User::where('email', $payload['email'])->first();
        }

        if (!$user) {
            $user = new User();
            $user->employee_code = $payload['employee_code'];
            $user->name = $payload['name'];
            $user->yourname = $payload['name'];
            $user->email = $payload['email'] ?: ($payload['employee_code'] . '@sso.local');
            $user->phone = $payload['phone'] ?? null;
            $user->password = Hash::make(Str::random(24));
            $user->permission = 6;
            $user->status = 'active';
            $user->save();
        } else {
            $user->employee_code = $payload['employee_code'];
            if (!empty($payload['email'])) {
                $emailLower = strtolower($payload['email']);
                if (!User::where('email', $emailLower)->where('id', '!=', $user->id)->exists()) {
                    $user->email = $emailLower;
                }
            }
            if (!empty($payload['phone'])) {
                $user->phone = $payload['phone'];
            }
            $user->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->status === 'active' && (int) $user->permission === 1) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Cookie::queue(Cookie::forget('sso_remember'));
        session()->forget([
            'sso_employee_code',
            'sso_hcc_user_id',
            'sso_hcc_employee_id',
            'sso_matched_source',
            'sso_pending_app',
            'sso_pending_redirect',
            'sso_force_setup',
            'sso_wants_remember',
        ]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('sso.login')->with('success', 'Bạn đã đăng xuất khỏi hệ thống.');
    }

    private function forceLogoutWithError(Request $request, string $errorMessage)
    {
        Cookie::queue(Cookie::forget('sso_remember'));
        session()->forget([
            'sso_employee_code',
            'sso_hcc_user_id',
            'sso_hcc_employee_id',
            'sso_matched_source',
            'sso_pending_app',
            'sso_pending_redirect',
            'sso_force_setup',
            'sso_wants_remember',
        ]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('sso.login')->withErrors(['identifier' => $errorMessage]);
    }

    private function queueRememberCookie(Request $request, string $employeeCode, ?int $hccUserId = null): void
    {
        $token = $this->ssoService->makeRememberToken($employeeCode, $hccUserId);
        Cookie::queue('sso_remember', $token, 60 * 24 * 30, '/', null, $request->isSecure(), true);
    }

    private function restoreSessionFromCookie(Request $request): void
    {
        if (session()->has('sso_employee_code')) {
            return;
        }
        $data = $this->ssoService->verifyRememberToken($request->cookie('sso_remember'));
        if ($data) {
            session([
                'sso_employee_code' => $data['employee_code'],
                'sso_hcc_user_id' => $data['hcc_user_id'] ?? null,
                'sso_matched_source' => 'remember_cookie',
            ]);
        }
    }

    private function resolveAppKey(?string $app): ?string
    {
        if (!$app) {
            return null;
        }
        $app = strtolower(trim($app));
        if ($app === 'main') {
            return 'main';
        }
        return array_key_exists($app, SsoApp::getActiveApps()) ? $app : null;
    }

    private function redirectToApp(string $appKey, object $profile)
    {
        $appConfig = $appKey === 'main'
            ? SsoApp::findByKey('main')
            : SsoApp::findActiveByKey($appKey);
        abort_unless($appConfig, 404, 'Ứng dụng không tồn tại hoặc đang tạm khóa.');

        if (!empty($appConfig['is_direct_link'])) {
            return redirect()->away($appConfig['url']);
        }

        // Keep internal CMS redirect on the current host/base path (local or server)
        if ($appKey === 'main') {
            $appConfig['url'] = rtrim(url('/'), '/');
        }
        $hccUser = null;
        if (session('sso_hcc_user_id')) {
            try {
                $hccUser = $this->ssoService->getHccConnection()->table('users')->find(session('sso_hcc_user_id'));
            } catch (Throwable $e) {
                $hccUser = null;
            }
        }

        $url = $this->ssoService->buildSignedCallbackUrl($appConfig, $profile, $hccUser);
        return redirect()->away($url);
    }
}
