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
            if (el._ckInstance) return Promise.resolve(el._ckInstance);
            return ClassicEditor.create(el, {
                extraPlugins: [CKEditorUploadAdapterPlugin],
            }).then(editor => {
                el._ckInstance = editor;
                return editor;
            }).catch(() => null);
        };

        document.querySelectorAll('textarea.rich-editor').forEach(el => {
            if (!el.closest('.section-modal')) {
                window.initRichEditor(el);
            }
        });
    })();
    </script>

    <div id="admin-toast-container" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1095;"></div>

    <script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const urls = {
            pending: @json(route('admin.translations.pending')),
            item: @json(route('admin.translations.item')),
            fields: @json(route('admin.translations.fields')),
        };
        const targetLocales = ['en', 'zh', 'ko', 'ja'];
        const skipFields = ['slug', 'header', 'footer'];

        window.showAdminToast = function (message, variant = 'success') {
            const container = document.getElementById('admin-toast-container');
            if (!container || typeof bootstrap === 'undefined') {
                alert(message);
                return;
            }

            const bgMap = {
                success: 'text-bg-success',
                info: 'text-bg-info',
                warning: 'text-bg-warning',
                danger: 'text-bg-danger',
            };
            const iconMap = {
                success: 'ri-checkbox-circle-line',
                info: 'ri-information-line',
                warning: 'ri-alert-line',
                danger: 'ri-error-warning-line',
            };

            const toastEl = document.createElement('div');
            toastEl.className = `toast align-items-center border-0 shadow ${bgMap[variant] || bgMap.success}`;
            toastEl.setAttribute('role', 'alert');
            toastEl.setAttribute('aria-live', 'assertive');
            toastEl.setAttribute('aria-atomic', 'true');

            const bodyWrap = document.createElement('div');
            bodyWrap.className = 'd-flex';

            const toastBody = document.createElement('div');
            toastBody.className = 'toast-body d-flex align-items-center gap-2 fw-medium';
            const icon = document.createElement('i');
            icon.className = `${iconMap[variant] || iconMap.success} fs-16`;
            const textSpan = document.createElement('span');
            textSpan.textContent = message;
            toastBody.appendChild(icon);
            toastBody.appendChild(textSpan);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close btn-close-white me-2 m-auto';
            closeBtn.setAttribute('data-bs-dismiss', 'toast');
            closeBtn.setAttribute('aria-label', 'Close');

            bodyWrap.appendChild(toastBody);
            bodyWrap.appendChild(closeBtn);
            toastEl.appendChild(bodyWrap);
            container.appendChild(toastEl);

            const toast = new bootstrap.Toast(toastEl, { delay: 4200 });
            toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
            toast.show();
        };

        function getFieldValue(el) {
            if (!el) return '';
            if (el._ckInstance) {
                return el._ckInstance.getData() || '';
            }
            return el.value || '';
        }

        function setFieldValue(el, val) {
            if (!el) return;
            const nextVal = val ?? '';
            el.value = nextVal;
            if (el._ckInstance) {
                el._ckInstance.setData(nextVal);
            }
            el.dispatchEvent(new Event('input', { bubbles: true }));
        }

        function isEmptyContent(val) {
            if (val === null || val === undefined) return true;
            const str = String(val);
            if (/<(img|iframe|video|table|embed)\b/i.test(str)) return false;
            const tmp = document.createElement('div');
            tmp.innerHTML = str;
            const text = (tmp.textContent || tmp.innerText || '').replace(/[\s\u00A0]+/g, '');
            return text === '';
        }

        function updateRowBadges(model, id, hasTranslations, slugs) {
            const cell = document.querySelector(`[data-locale-badges="${model}:${id}"]`);
            let allTranslated = true;

            if (cell && hasTranslations) {
                cell.querySelectorAll('[data-locale-badge]').forEach(badge => {
                    const loc = badge.getAttribute('data-locale-badge');
                    const ok = Boolean(hasTranslations[loc]);
                    if (!ok) allTranslated = false;
                    badge.className = ok
                        ? 'badge bg-success-subtle text-success'
                        : 'badge bg-light text-muted border';
                });
            } else if (hasTranslations) {
                allTranslated = Object.values(hasTranslations).every(Boolean);
            }

            if (slugs && slugs.vi !== undefined && slugs.en !== undefined) {
                const slugCell = document.querySelector(`[data-slug-pair="${model}:${id}"]`);
                if (slugCell) {
                    slugCell.textContent = `${slugs.vi || ''} / ${slugs.en || ''}`;
                }
            }

            document.querySelectorAll(`.js-auto-translate-item[data-model="${model}"][data-id="${id}"]`).forEach(btn => {
                btn.setAttribute('data-has-all', allTranslated ? '1' : '0');
                btn.setAttribute('title', allTranslated
                    ? 'Đã đủ 5 ngôn ngữ (Bấm để dịch lại từ Tiếng Việt)'
                    : 'Tự động dịch sang EN, ZH, KO, JA');
            });
        }

        async function postJson(url, payload) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || data.success === false) {
                throw new Error(data.message || `Lỗi HTTP ${res.status}`);
            }
            return data;
        }

        function collectScopeFieldMap(scopeEl, prefixName) {
            const fieldMap = {};
            const prefixWithBracket = prefixName + '[';

            scopeEl.querySelectorAll('input[name], textarea[name]').forEach(el => {
                const name = el.getAttribute('name') || '';
                if (!name.startsWith(prefixWithBracket)) return;
                const rest = name.slice(prefixName.length);
                const m = rest.match(/^\[([a-z]+)\]\[([a-z0-9_]+)\]$/i);
                if (!m) return;
                const loc = m[1].toLowerCase();
                const field = m[2];
                if (!fieldMap[loc]) fieldMap[loc] = {};
                fieldMap[loc][field] = el;
            });

            return fieldMap;
        }

        async function translateScope(scopeEl, force = false, options = {}) {
            const prefixName = scopeEl?.getAttribute('data-translate-prefix');
            if (!prefixName) return { skipped: true };

            const fieldMap = collectScopeFieldMap(scopeEl, prefixName);
            const viMap = fieldMap.vi || {};

            const viValues = {};
            let hasAnyVi = false;
            Object.entries(viMap).forEach(([field, el]) => {
                if (skipFields.includes(field)) return;
                const val = getFieldValue(el);
                viValues[field] = val;
                if (!isEmptyContent(val)) {
                    hasAnyVi = true;
                }
            });

            if (!hasAnyVi) {
                if (!options.silentEmpty) {
                    window.showAdminToast('Vui lòng nhập nội dung Tiếng Việt (VI) trước khi dịch tự động.', 'warning');
                }
                return { skipped: true };
            }

            const activeTargets = targetLocales.filter(loc => Boolean(fieldMap[loc]));
            if (activeTargets.length === 0) return { skipped: true };

            const hasSlugField = activeTargets.some(loc => Boolean(fieldMap[loc]?.slug)) && Boolean(viMap.name);

            let effectiveForce = force;
            let localesToFetch = [];
            let fieldsToSend = {};

            if (effectiveForce) {
                localesToFetch = [...activeTargets];
                fieldsToSend = { ...viValues };
            } else {
                const localesSet = new Set();
                const fieldsSet = new Set();

                activeTargets.forEach(loc => {
                    const locMap = fieldMap[loc] || {};
                    Object.entries(viValues).forEach(([field, viVal]) => {
                        if (isEmptyContent(viVal)) return;
                        const targetEl = locMap[field];
                        if (targetEl && isEmptyContent(getFieldValue(targetEl))) {
                            localesSet.add(loc);
                            fieldsSet.add(field);
                        }
                    });
                    if (hasSlugField && !isEmptyContent(viValues.name) && locMap.slug && isEmptyContent(getFieldValue(locMap.slug))) {
                        localesSet.add(loc);
                        fieldsSet.add('name');
                    }
                });

                if (localesSet.size === 0) {
                    if (options.askOverwriteIfFull !== false) {
                        const ok = confirm('Các ngôn ngữ EN, ZH, KO, JA đều đã có nội dung.\nBạn có muốn dịch lại từ Tiếng Việt và ghi đè tất cả không?');
                        if (!ok) return { cancelled: true };
                        effectiveForce = true;
                        localesToFetch = [...activeTargets];
                        fieldsToSend = { ...viValues };
                    } else {
                        return { skipped: true };
                    }
                } else {
                    localesToFetch = Array.from(localesSet);
                    fieldsSet.forEach(f => {
                        fieldsToSend[f] = viValues[f];
                    });
                }
            }

            const data = await postJson(urls.fields, {
                fields: fieldsToSend,
                locales: localesToFetch,
                slug_source: hasSlugField ? 'name' : null,
            });

            const translations = data.translations || {};
            Object.entries(translations).forEach(([loc, fieldsObj]) => {
                const locMap = fieldMap[loc];
                if (!locMap || !fieldsObj) return;

                Object.entries(fieldsObj).forEach(([field, translatedVal]) => {
                    const targetEl = locMap[field];
                    if (!targetEl) return;
                    if (!effectiveForce && !isEmptyContent(getFieldValue(targetEl))) return;
                    if (translatedVal !== '' && translatedVal !== null && translatedVal !== undefined) {
                        setFieldValue(targetEl, translatedVal);
                    }
                });
            });

            return { translated: true };
        }

        document.addEventListener('click', async function (e) {
            // 1. Per-row translate button on list tables
            const itemBtn = e.target.closest('.js-auto-translate-item');
            if (itemBtn) {
                e.preventDefault();
                if (itemBtn.disabled) return;

                const model = itemBtn.getAttribute('data-model');
                const id = Number(itemBtn.getAttribute('data-id'));
                const hasAll = itemBtn.getAttribute('data-has-all') === '1';
                let force = false;

                if (hasAll) {
                    const ok = confirm(`Mục #${id} đã có đủ 5 ngôn ngữ.\nBạn có muốn dịch lại từ Tiếng Việt và ghi đè bản dịch hiện tại không?`);
                    if (!ok) return;
                    force = true;
                }

                const origHtml = itemBtn.innerHTML;
                itemBtn.disabled = true;
                itemBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> <span>Đang dịch...</span>';

                try {
                    const res = await postJson(urls.item, { model, id, force });
                    updateRowBadges(model, id, res.has_translations, res.slugs);
                    window.showAdminToast(`Đã dịch tự động thành công #${id} sang EN, ZH, KO, JA!`, 'success');
                } catch (err) {
                    window.showAdminToast(err.message || 'Không thể dịch tự động. Vui lòng thử lại.', 'danger');
                } finally {
                    itemBtn.disabled = false;
                    itemBtn.innerHTML = origHtml;
                }
                return;
            }

            // 2. Topbar bulk translate button on list pages
            const bulkBtn = e.target.closest('.js-auto-translate-bulk');
            if (bulkBtn) {
                e.preventDefault();
                if (bulkBtn.disabled) return;

                const model = bulkBtn.getAttribute('data-model');
                const type = bulkBtn.getAttribute('data-type') || '';
                const label = bulkBtn.getAttribute('data-label') || 'bản ghi';
                const origHtml = bulkBtn.innerHTML;

                bulkBtn.disabled = true;
                bulkBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> <span>Đang kiểm tra...</span>';

                try {
                    const qs = new URLSearchParams({ model });
                    if (type) qs.set('type', type);
                    const checkRes = await fetch(`${urls.pending}?${qs.toString()}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    const checkData = await checkRes.json().catch(() => ({}));
                    if (!checkRes.ok) {
                        throw new Error(checkData.message || 'Không thể kiểm tra danh sách cần dịch.');
                    }

                    const ids = checkData.ids || [];
                    if (ids.length === 0) {
                        window.showAdminToast(`Tất cả ${label} đều đã có đủ 5 ngôn ngữ! (Bấm nút "Dịch" ở từng dòng nếu muốn dịch ghi đè).`, 'info');
                        return;
                    }

                    const ok = confirm(`Tìm thấy ${ids.length} ${label} chưa đủ 5 ngôn ngữ.\nBắt đầu tự động dịch từ Tiếng Việt sang EN, ZH, KO, JA?`);
                    if (!ok) return;

                    let doneCount = 0;
                    for (let i = 0; i < ids.length; i++) {
                        const curId = ids[i];
                        bulkBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span> <span>Đang dịch ${i + 1}/${ids.length}...</span>`;
                        try {
                            const itemRes = await postJson(urls.item, { model, id: curId, force: false });
                            updateRowBadges(model, curId, itemRes.has_translations, itemRes.slugs);
                            doneCount++;
                        } catch (itemErr) {
                            console.error(`Auto-translate error on ${model} #${curId}:`, itemErr);
                        }
                    }

                    window.showAdminToast(`Hoàn tất! Đã dịch tự động ${doneCount}/${ids.length} ${label}.`, doneCount > 0 ? 'success' : 'warning');
                } catch (err) {
                    window.showAdminToast(err.message || 'Có lỗi xảy ra khi dịch hàng loạt.', 'danger');
                } finally {
                    bulkBtn.disabled = false;
                    bulkBtn.innerHTML = origHtml;
                }
                return;
            }

            // 3. In-form scope translate button (main form or single Section modal)
            const formBtn = e.target.closest('.js-auto-translate-form');
            if (formBtn) {
                e.preventDefault();
                const scopeEl = formBtn.closest('.js-lang-tabs-scope');
                if (!scopeEl) return;

                const force = formBtn.getAttribute('data-force') === '1';
                if (force) {
                    const ok = confirm('Dịch lại từ Tiếng Việt và ghi đè toàn bộ nội dung EN, ZH, KO, JA hiện có trong khung này?');
                    if (!ok) return;
                }

                const btnGroup = formBtn.closest('.btn-group');
                const mainTrigger = btnGroup?.querySelector('button.js-auto-translate-form') || formBtn;
                const toggleTrigger = btnGroup?.querySelector('.dropdown-toggle-split');
                const origHtml = mainTrigger.innerHTML;

                mainTrigger.disabled = true;
                if (toggleTrigger) toggleTrigger.disabled = true;
                mainTrigger.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> <span>Đang dịch...</span>';

                try {
                    const result = await translateScope(scopeEl, force, { askOverwriteIfFull: !force });
                    if (result.translated) {
                        window.showAdminToast('Đã dịch tự động sang EN, ZH, KO, JA! Nhớ bấm "Lưu lại" để lưu thay đổi.', 'success');
                    }
                } catch (err) {
                    window.showAdminToast(err.message || 'Không thể dịch tự động. Vui lòng thử lại.', 'danger');
                } finally {
                    mainTrigger.disabled = false;
                    if (toggleTrigger) toggleTrigger.disabled = false;
                    mainTrigger.innerHTML = origHtml;
                }
                return;
            }

            // 4. Translate ALL Sections button on Project form
            const allSecBtn = e.target.closest('.js-auto-translate-all-sections');
            if (allSecBtn) {
                e.preventDefault();
                const scopes = Array.from(document.querySelectorAll('#sections-list .js-lang-tabs-scope, #new-sections-container .js-lang-tabs-scope'));
                if (scopes.length === 0) {
                    window.showAdminToast('Chưa có Section nào để dịch.', 'info');
                    return;
                }

                const force = allSecBtn.getAttribute('data-force') === '1';
                if (force) {
                    const ok = confirm(`Dịch lại từ Tiếng Việt và ghi đè toàn bộ ${scopes.length} Section sang EN, ZH, KO, JA?`);
                    if (!ok) return;
                }

                const btnGroup = allSecBtn.closest('.btn-group');
                const mainTrigger = btnGroup?.querySelector('button.js-auto-translate-all-sections') || allSecBtn;
                const toggleTrigger = btnGroup?.querySelector('.dropdown-toggle-split');
                const origHtml = mainTrigger.innerHTML;

                mainTrigger.disabled = true;
                if (toggleTrigger) toggleTrigger.disabled = true;

                let translatedCount = 0;
                try {
                    for (let i = 0; i < scopes.length; i++) {
                        mainTrigger.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span> <span>Đang dịch Section ${i + 1}/${scopes.length}...</span>`;
                        const res = await translateScope(scopes[i], force, {
                            silentEmpty: true,
                            askOverwriteIfFull: false,
                        });
                        if (res.translated) translatedCount++;
                    }

                    if (translatedCount > 0) {
                        window.showAdminToast(`Đã dịch tự động ${translatedCount} Section! Nhớ bấm "Lưu lại" ở góc trên để lưu.`, 'success');
                    } else {
                        window.showAdminToast('Các Section đều đã có đủ nội dung 5 ngôn ngữ (chọn "Dịch lại & ghi đè" ở mũi tên ▾ nếu muốn dịch đè).', 'info');
                    }
                } catch (err) {
                    window.showAdminToast(err.message || 'Có lỗi xảy ra khi dịch các Section.', 'danger');
                } finally {
                    mainTrigger.disabled = false;
                    if (toggleTrigger) toggleTrigger.disabled = false;
                    mainTrigger.innerHTML = origHtml;
                }
            }
        });
    })();
    </script>
    @stack('js')
    @stack('scripts')
</body>
</html>
