<!doctype html>
<html lang="vi" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Admin CMS') | Indochine Real Estate</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Indochine Real Estate Admin CMS" name="description" />
    <meta content="Indochine Real Estate" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico') }}">
    <script src="{{ asset('admin-assets/js/layout.js') }}"></script>
    <link href="{{ asset('admin-assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/backend-admin.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/my-custom.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .ck-editor__editable {
            min-height: 220px;
            max-height: 420px;
            overflow-y: auto;
        }
    </style>
    @stack('css')
    @stack('styles')
</head>
<body>
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{ asset('admin-assets/images/logo-sm.png') }}" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <span class="fs-4 fw-bold text-dark">INDOCHINE</span>
                                </span>
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset('admin-assets/images/logo-sm.png') }}" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <span class="fs-4 fw-bold text-white">INDOCHINE</span>
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger material-shadow-none" id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @yield('topbar_actions')
                        <a href="{{ url('/') }}" target="_blank" class="btn btn-ghost-secondary btn-sm d-none d-sm-inline-flex align-items-center gap-1">
                            <i class="ri-external-link-line"></i>
                            <span>Xem trang chủ</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="app-menu navbar-menu">
            <div class="navbar-brand-box">
                <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('admin-assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <span class="fs-2 fw-bold text-white">INDOCHINE</span>
                    </span>
                </a>
                <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('admin-assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <span class="fs-2 fw-bold text-white">INDOCHINE</span>
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">
                    <div id="two-column-menu"></div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span>TỔNG QUAN</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="ri-dashboard-2-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="menu-title"><span>NỘI DUNG ĐA NGÔN NGỮ</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.posts.*') && request('type', $type ?? 'Product') === 'Product' ? 'active' : '' }}" href="{{ route('admin.posts.index', ['type' => 'Product']) }}">
                                <i class="ri-building-2-line"></i>
                                <span>Dự án</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.posts.*') && request('type', $type ?? '') === 'News' ? 'active' : '' }}" href="{{ route('admin.posts.index', ['type' => 'News']) }}">
                                <i class="ri-newspaper-line"></i>
                                <span>Tin tức</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                                <i class="ri-folder-open-line"></i>
                                <span>Danh mục</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">
                                <i class="ri-list-check-2"></i>
                                <span>Menu</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
                                <i class="ri-image-2-line"></i>
                                <span>Sliders</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.provinces.*') ? 'active' : '' }}" href="{{ route('admin.provinces.index') }}">
                                <i class="ri-map-pin-line"></i>
                                <span>Tỉnh / Thành phố</span>
                            </a>
                        </li>

                        <li class="menu-title"><span>HỆ THỐNG</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                                <i class="ri-team-line"></i>
                                <span>Khách hàng</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                                <i class="ri-settings-3-line"></i>
                                <span>Cấu hình</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.shared-db-configs.*') ? 'active' : '' }}" href="{{ route('admin.shared-db-configs.index') }}">
                                <i class="ri-database-2-line"></i>
                                <span>DB dùng chung</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.sso-apps.*') ? 'active' : '' }}" href="{{ route('admin.sso-apps.index') }}">
                                <i class="ri-apps-2-line"></i>
                                <span>Cấu hình SSO</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                <i class="ri-user-settings-line"></i>
                                <span>Tài khoản</span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </div>

            <div class="sidebar-user-box dropup">
                <button type="button" class="btn w-100 text-start sidebar-user-toggle" id="sidebar-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-flex align-items-center gap-2">
                        <img class="rounded-circle header-profile-user flex-shrink-0" src="{{ asset('admin-assets/images/users/avatar-1.jpg') }}" alt="User Avatar" style="object-fit: cover;">
                        <span class="sidebar-user-info overflow-hidden">
                            <span class="d-block fw-medium text-white text-truncate">{{ Auth::user()->yourname ?: Auth::user()->name }}</span>
                            <span class="d-block fs-12 sidebar-user-email text-lowercase text-truncate">{{ Auth::user()->email ?? 'Administrator' }}</span>
                        </span>
                    </span>
                </button>
                <div class="dropdown-menu w-100">
                    <h6 class="dropdown-header">Xin chào {{ Auth::user()->yourname ?: Auth::user()->name }}!</h6>
                    <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
                        <i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Cấu hình website</span>
                    </a>
                    <a class="dropdown-item" href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                        <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Đăng xuất</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-background"></div>
        </div>

        <div class="vertical-overlay"></div>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">@yield('page_title', 'Dashboard')</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                                        <li class="breadcrumb-item active">@yield('page_title', 'Dashboard')</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('admin.partials.alert')
                    @yield('content')
                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            {{ now()->year }} © Indochine Real Estate.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Indochine CMS
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>

    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('admin-assets/js/app.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
    (function () {
        const uploadUrl = @json(route('admin.upload-image'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function CKEditorUploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                let controller = null;
                return {
                    upload: () => {
                        return loader.file.then(file => {
                            controller = new AbortController();
                            const data = new FormData();
                            data.append('upload', file);

                            return fetch(uploadUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json',
                                },
                                body: data,
                                signal: controller.signal,
                            }).then(async res => {
                                const json = await res.json().catch(() => ({}));
                                if (!res.ok || !json.url) {
                                    const msg = json.errors?.upload?.[0] || json.error?.message || json.message || 'Upload ảnh thất bại.';
                                    throw new Error(msg);
                                }
                                return { default: json.url };
                            });
                        });
                    },
                    abort: () => {
                        if (controller) controller.abort();
                    },
                };
            };
        }

        window.initRichEditor = function (el) {
            if (!el || typeof ClassicEditor === 'undefined') return Promise.resolve(null);
            return ClassicEditor.create(el, {
                extraPlugins: [CKEditorUploadAdapterPlugin],
            }).catch(() => null);
        };

        document.querySelectorAll('textarea.rich-editor').forEach(el => {
            if (!el.closest('.section-modal')) {
                window.initRichEditor(el);
            }
        });
    })();
    </script>
    @stack('js')
    @stack('scripts')
</body>
</html>
