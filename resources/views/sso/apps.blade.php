<!DOCTYPE html>
<html lang="vi">
<head>
    <base href="{{ asset('') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chọn phần mềm làm việc - Indochine Real Estate</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --idc-navy: #1a2c5e;
            --idc-navy-dark: #0d1838;
            --idc-navy-light: #263f82;
            --idc-gold: #c59b38;
            --idc-gold-light: #ebd089;
            --idc-bg: #eef2f7;
            --idc-surface: #ffffff;
            --idc-border: #dce3ee;
            --idc-text: #1e293b;
            --idc-muted: #52627a;
        }
        body {
            min-height: 100vh;
            background-color: var(--idc-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(26, 44, 94, 0.06) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(197, 155, 56, 0.08) 0px, transparent 50%);
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            color: var(--idc-text);
        }
        .sso-portal-wrap {
            max-width: 1180px;
        }
        .hero-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #ffffff 0%, #f4f7fc 100%);
            border-radius: 16px;
            padding: 22px 28px;
            color: var(--idc-text);
            margin-bottom: 28px;
            border: 1px solid var(--idc-border);
            box-shadow: 0 8px 24px rgba(15, 29, 69, 0.05);
        }
        .hero-banner::before {
            content: "";
            position: absolute;
            top: -70px;
            right: -70px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(26, 44, 94, 0.05) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-banner::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--idc-navy), var(--idc-gold), transparent);
            opacity: 0.85;
        }
        .hero-avatar {
            width: 108px;
            height: 108px;
            border-radius: 20px;
            background: #eef2f9;
            border: 2px solid #ffffff;
            color: var(--idc-navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 700;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 29, 69, 0.09);
        }
        .hero-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hero-eyebrow {
            font-size: 11.5px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.9px;
            color: var(--idc-muted);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .emp-badge {
            background: #fef8e7;
            border: 1px solid #ecd496;
            color: #855e10;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
            text-transform: none;
        }
        .hero-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--idc-navy);
            margin: 5px 0 10px;
            letter-spacing: -0.2px;
            line-height: 1.25;
        }
        .hero-meta-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 10px;
            font-size: 13px;
            color: #475569;
        }
        .hero-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 4px 11px;
            border-radius: 8px;
        }
        .hero-meta-item strong {
            color: var(--idc-text);
            font-weight: 600;
        }
        .hero-meta-item i {
            color: #64748b;
            font-size: 12px;
        }
        .btn-hero-admin {
            background: #fef8e7;
            color: #7c580b;
            border: 1px solid #e8ce89;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(197, 155, 56, 0.12);
            transition: all .18s ease;
        }
        .btn-hero-admin:hover {
            background: #fcefcc;
            border-color: #d9b65c;
            color: #634507;
            transform: translateY(-1px);
        }
        .btn-hero-logout {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(185, 28, 28, 0.08);
            transition: all .18s ease;
        }
        .btn-hero-logout:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
            transform: translateY(-1px);
        }
        .app-card {
            border: 1px solid var(--idc-border);
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(15, 29, 69, 0.06);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            height: 100%;
            background: var(--idc-surface);
            position: relative;
            overflow: hidden;
        }
        .app-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--app-accent, var(--idc-navy));
            opacity: 0.9;
        }
        .app-card:hover {
            transform: translateY(-5px);
            border-color: var(--idc-gold);
            box-shadow: 0 18px 36px rgba(15, 29, 69, 0.13);
        }
        .app-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 23px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(15, 29, 69, 0.16);
        }
        .app-title {
            color: var(--idc-navy);
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .app-short-badge {
            display: inline-block;
            background: #fef6e0;
            border: 1px solid #f0d794;
            color: #8a6412;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
            letter-spacing: 0.5px;
        }
        .app-desc {
            color: var(--idc-muted);
            font-size: 14px;
            line-height: 1.55;
        }
        .btn-launch {
            background: var(--idc-navy);
            border: 1px solid var(--idc-navy);
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            border-radius: 10px;
            padding: 11px 16px;
            transition: all .2s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(26, 44, 94, 0.18);
        }
        .btn-launch i {
            transition: transform .2s ease;
        }
        .app-card:hover .btn-launch {
            background: linear-gradient(135deg, var(--idc-navy-dark), var(--idc-navy));
            border-color: var(--idc-gold);
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(26, 44, 94, 0.28);
        }
        .app-card:hover .btn-launch i {
            transform: translateX(4px);
            color: var(--idc-gold-light);
        }
        .hero-user-box {
            display: flex;
            align-items: center;
            gap: 22px;
        }
        .hero-user-text {
            min-width: 0;
        }
        @media (max-width: 575.98px) {
            .container.py-4 {
                padding-top: 14px !important;
                padding-bottom: 24px !important;
            }
            .hero-banner {
                padding: 16px;
                margin-bottom: 16px;
                border-radius: 14px;
                gap: 12px !important;
            }
            .hero-user-box {
                display: grid;
                grid-template-columns: 64px 1fr;
                column-gap: 14px;
                row-gap: 2px;
                width: 100%;
                align-items: center;
            }
            .hero-user-text {
                display: contents;
            }
            .hero-avatar {
                grid-column: 1;
                grid-row: 1 / span 2;
                width: 64px;
                height: 64px;
                font-size: 22px;
                border-radius: 16px;
            }
            .hero-eyebrow {
                grid-column: 2;
                grid-row: 1;
                font-size: 10px;
                letter-spacing: 0.5px;
                gap: 6px;
            }
            .emp-badge {
                font-size: 10.5px;
                padding: 1px 8px;
            }
            .hero-title {
                grid-column: 2;
                grid-row: 2;
                font-size: 18px;
                margin: 2px 0 0;
            }
            .hero-meta-list {
                grid-column: 1 / -1;
                grid-row: 3;
                margin-top: 10px;
                padding-top: 12px;
                border-top: 1px solid #e6ecf5;
                gap: 6px;
                font-size: 12px;
            }
            .hero-meta-item {
                padding: 5px 10px;
                border-radius: 8px;
            }
            .hero-actions {
                width: 100%;
                gap: 8px !important;
            }
            .hero-actions .btn {
                flex: 1 1 0;
                padding: 9px 10px;
                font-size: 13px;
                text-align: center;
            }
            .apps-grid-row {
                --bs-gutter-x: 12px;
                --bs-gutter-y: 12px;
            }
            .app-card {
                border-radius: 14px;
            }
            .app-card::before {
                height: 3px;
            }
            .app-card .card-body {
                flex-direction: row !important;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 14px !important;
            }
            .app-card-head {
                flex-direction: row;
                align-items: center !important;
                margin-bottom: 0 !important;
                flex: 1;
                min-width: 0;
                gap: 12px;
            }
            .app-icon {
                width: 46px;
                height: 46px;
                font-size: 19px;
                border-radius: 12px;
                margin-right: 0 !important;
                margin-bottom: 0;
            }
            .app-title {
                font-size: 15px;
                line-height: 1.25;
                margin-bottom: 3px;
            }
            .app-desc {
                display: none;
            }
            .btn-launch {
                margin-top: 0 !important;
                padding: 8px 13px;
                font-size: 12.5px;
                border-radius: 9px;
                white-space: nowrap;
                flex-shrink: 0;
            }
        }
    </style>
</head>
<body>
@include('layout.header')

<div class="container sso-portal-wrap py-4 py-md-5">
    @if(session('login_guide_notice'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius: 14px; border-left: 5px solid #16a34a; background: #f0fdf4; color: #14532d;">
            <div class="d-flex align-items-start gap-2">
                <i class="fa-solid fa-circle-check mt-1" style="color: #16a34a; font-size: 18px;"></i>
                <div style="font-size: 14px; line-height: 1.55;">
                    <strong>Hoàn tất cập nhật thông tin đăng nhập!</strong><br>
                    {{ session('login_guide_notice') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $displayName = $hccEmployee->name ?? $profile->name ?? 'Nhân viên';
        $nameInitial = mb_strtoupper(mb_substr(trim($displayName), 0, 1, 'UTF-8'), 'UTF-8');
        $avatarPair = app(\App\Services\SsoAuthService::class)->resolveAvatarPair($hccUser ?? null, $hccEmployee ?? null, $localUser ?? null);
        $avatarUrl = $avatarPair['primary'];
        $fallbackAvatarUrl = $avatarPair['fallback'];
    @endphp
    <div class="hero-banner d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="hero-user-box">
            <div class="hero-avatar">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}"
                         alt="{{ $displayName }}"
                         @if($fallbackAvatarUrl) data-fallback="{{ $fallbackAvatarUrl }}" @endif
                         onerror="if(this.dataset.fallback){const fb=this.dataset.fallback;this.dataset.fallback='';this.src=fb;return;}this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                    <span class="d-none">{{ $nameInitial }}</span>
                @else
                    <span>{{ $nameInitial }}</span>
                @endif
            </div>
            <div class="hero-user-text">
                <div class="hero-eyebrow">
                    <span>Hệ sinh thái Indochine Real Estate</span>
                    <span class="emp-badge">Mã NV: {{ $profile->employee_code }}</span>
                </div>
                <h1 class="hero-title">{{ $displayName }}</h1>
                <div class="hero-meta-list">
                    <span class="hero-meta-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Tài khoản HCC: <strong>{{ $profile->primary_email ?: ($hccUser->email ?? 'Chưa cập nhật') }}</strong></span>
                    </span>
                    <span class="hero-meta-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>SĐT: <strong>{{ $profile->primary_phone ?: ($hccUser->phone ?? 'Chưa cập nhật') }}</strong></span>
                    </span>
                    @if(!empty($hccEmployee->position))
                        <span class="hero-meta-item">
                            <i class="fa-solid fa-briefcase"></i>
                            <span>Chức vụ: <strong>{{ $hccEmployee->position }}</strong></span>
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2 hero-actions">
            @if(!empty($isAdmin))
                <a href="{{ Auth::check() && (int) Auth::user()->permission === 1 ? route('admin.dashboard') : route('sso.launch', ['app' => 'main']) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="btn btn-sm btn-hero-admin">
                    <i class="fa-solid fa-gauge-high me-1"></i> Trang quản trị
                </a>
            @endif
            <a href="{{ route('sso.profile') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 10px; font-weight: 600; padding: 8px 14px;">
                <i class="fa-solid fa-user-pen me-1"></i> Thông tin &amp; Đổi MK
            </a>
            <a href="{{ route('sso.logout') }}" class="btn btn-sm btn-hero-logout">
                <i class="fa-solid fa-power-off me-1"></i> Đăng xuất
            </a>
        </div>
    </div>

    <div class="row g-4 apps-grid-row">
        @foreach($apps as $app)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card app-card" style="--app-accent: {{ $app['color'] }};">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex align-items-center mb-3 app-card-head">
                            <div class="app-icon me-3" style="background: {{ $app['color'] }}">
                                <i class="{{ $app['icon'] }}"></i>
                            </div>
                            <div>
                                <h5 class="app-title">{{ $app['name'] }}</h5>
                                <span class="app-short-badge">{{ $app['short'] }}</span>
                            </div>
                        </div>
                        <p class="flex-grow-1 mb-4 app-desc">{{ $app['description'] }}</p>
                        <a href="{{ !empty($app['is_direct_link']) ? $app['url'] : route('sso.launch', ['app' => $app['key']]) }}" target="_blank" rel="noopener noreferrer" class="btn-launch mt-auto">
                            <span>Truy cập</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if(session('login_guide_notice'))
        Swal.fire({
            icon: 'success',
            title: 'Cập nhật thành công!',
            html: `<div style="text-align:left; font-size:14.5px; line-height:1.6;">
                <p class="mb-2">Thông tin đăng nhập và mật khẩu mới của bạn đã được lưu.</p>
                <div style="background:#f8fafc; border:1px solid #cbd5e1; border-left:4px solid #1a2c5e; border-radius:8px; padding:10px 12px;">
                    <strong>Lưu ý cho các lần đăng nhập sau:</strong><br>
                    Bạn có thể sử dụng <strong>1 trong 3 thông tin: Mã nhân viên, Email hoặc Số điện thoại</strong> kết hợp với <strong>mật khẩu vừa đổi</strong> để đăng nhập vào hệ thống.
                </div>
            </div>`,
            confirmButtonColor: '#1a2c5e',
            confirmButtonText: 'Đã hiểu & Chọn phần mềm'
        });
    @elseif(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Thành công',
            text: @json(session('success')),
            confirmButtonColor: '#1a2c5e',
            confirmButtonText: 'Đóng'
        });
    @endif
});
</script>
</body>
</html>
