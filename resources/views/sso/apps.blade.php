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
            background: linear-gradient(135deg, var(--idc-navy-dark) 0%, var(--idc-navy) 58%, var(--idc-navy-light) 100%);
            border-radius: 18px;
            padding: 28px 32px;
            color: #ffffff;
            margin-bottom: 32px;
            border: 1px solid rgba(235, 208, 137, 0.28);
            box-shadow: 0 16px 38px rgba(13, 24, 56, 0.18);
        }
        .hero-banner::before {
            content: "";
            position: absolute;
            top: -60px;
            right: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(197, 155, 56, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-banner::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--idc-gold), var(--idc-gold-light), transparent);
        }
        .hero-avatar {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(197, 155, 56, 0.28), rgba(197, 155, 56, 0.12));
            border: 1.5px solid rgba(235, 208, 137, 0.6);
            color: var(--idc-gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
        }
        .hero-eyebrow {
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1.1px;
            color: var(--idc-gold-light);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .emp-badge {
            background: rgba(197, 155, 56, 0.22);
            border: 1px solid rgba(235, 208, 137, 0.55);
            color: #fff5d6;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .hero-title {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
            margin: 6px 0 10px;
            letter-spacing: -0.2px;
        }
        .hero-meta-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.88);
        }
        .hero-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 4px 11px;
            border-radius: 8px;
        }
        .hero-meta-item i {
            color: var(--idc-gold-light);
            font-size: 12px;
        }
        .btn-hero-admin {
            background: linear-gradient(135deg, #d4ab46, #b88c28);
            color: #0d1838;
            border: none;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(197, 155, 56, 0.35);
            transition: all .18s ease;
        }
        .btn-hero-admin:hover {
            background: linear-gradient(135deg, #e0b956, #c59b38);
            color: #0d1838;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(197, 155, 56, 0.45);
        }
        .btn-hero-logout {
            background: rgba(220, 38, 38, 0.9);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.18);
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.28);
            transition: all .18s ease;
        }
        .btn-hero-logout:hover {
            background: #b91c1c;
            color: #ffffff;
            transform: translateY(-1px);
        }
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .section-heading-title {
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--idc-navy);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-heading-title::before {
            content: "";
            width: 4px;
            height: 18px;
            border-radius: 4px;
            background: var(--idc-gold);
            display: inline-block;
        }
        .section-count-pill {
            background: #ffffff;
            border: 1px solid var(--idc-border);
            color: var(--idc-navy);
            font-size: 12.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
            box-shadow: 0 2px 6px rgba(13, 24, 56, 0.04);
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
        @media (max-width: 575.98px) {
            .container.py-4 {
                padding-top: 14px !important;
                padding-bottom: 20px !important;
            }
            .hero-banner {
                padding: 18px 16px;
                margin-bottom: 18px;
                border-radius: 14px;
            }
            .hero-avatar {
                display: none;
            }
            .hero-title {
                font-size: 19px;
                margin: 4px 0 8px;
            }
            .hero-meta-list {
                gap: 6px;
                font-size: 12px;
            }
            .hero-meta-item {
                padding: 3px 8px;
            }
            .apps-grid-row {
                --bs-gutter-x: 10px;
                --bs-gutter-y: 10px;
            }
            .app-card {
                border-radius: 12px;
            }
            .app-card .card-body {
                padding: 14px !important;
            }
            .app-card-head {
                flex-direction: column;
                align-items: flex-start !important;
                margin-bottom: 12px !important;
            }
            .app-icon {
                width: 42px;
                height: 42px;
                font-size: 17px;
                border-radius: 10px;
                margin-right: 0 !important;
                margin-bottom: 10px;
            }
            .app-title {
                font-size: 14.5px;
                line-height: 1.25;
            }
            .app-desc {
                display: none;
            }
            .btn-launch {
                padding: 8px 10px;
                font-size: 13px;
                border-radius: 8px;
            }
        }
    </style>
</head>
<body>
@include('layout.header')

<div class="container sso-portal-wrap py-4 py-md-5">
    @php
        $displayName = $hccEmployee->name ?? $profile->name ?? 'Nhân viên';
        $nameInitial = mb_strtoupper(mb_substr(trim($displayName), 0, 1, 'UTF-8'), 'UTF-8');
    @endphp
    <div class="hero-banner d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-start align-items-md-center gap-3">
            <div class="hero-avatar">{{ $nameInitial }}</div>
            <div>
                <div class="hero-eyebrow">
                    <span>Hệ sinh thái Indochine Real Estate &bull; {{ $displayName }}</span>
                    <span class="emp-badge">Mã NV: {{ $profile->employee_code }}</span>
                </div>
                <h3 class="hero-title">Chọn phần mềm làm việc</h3>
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
        <div class="d-flex flex-wrap gap-2">
            @if(!empty($isAdmin))
                <a href="{{ Auth::check() && (int) Auth::user()->permission === 1 ? route('admin.dashboard') : route('sso.launch', ['app' => 'main']) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="btn btn-sm btn-hero-admin">
                    <i class="fa-solid fa-gauge-high me-1"></i> Trang quản trị
                </a>
            @endif
            <a href="{{ route('sso.logout') }}" class="btn btn-sm btn-hero-logout">
                <i class="fa-solid fa-power-off me-1"></i> Đăng xuất
            </a>
        </div>
    </div>

    <div class="section-heading">
        <div class="section-heading-title">Ứng dụng được phân quyền</div>
        <span class="section-count-pill">{{ count($apps) }} phần mềm</span>
    </div>

    <div class="row g-4 apps-grid-row">
        @foreach($apps as $app)
            <div class="col-6 col-md-6 col-lg-4">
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
                        <a href="{{ route('sso.launch', ['app' => $app['key']]) }}" target="_blank" rel="noopener noreferrer" class="btn-launch mt-auto">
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
    @if(session('success'))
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
