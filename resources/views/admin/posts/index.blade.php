@extends('admin.layouts.app')
@section('page_title', $type === 'Product' ? 'Quản lý Dự án BĐS' : 'Quản lý Tin tức')

@section('topbar_actions')
    <button type="button"
            class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 js-auto-translate-bulk"
            data-model="post"
            data-type="{{ $type }}"
            data-label="{{ $type === 'Product' ? 'dự án' : 'tin tức' }}"
            title="Tự động dịch tất cả {{ $type === 'Product' ? 'dự án' : 'tin tức' }} chưa đủ 5 ngôn ngữ">
        <i class="ri-translate-2"></i>
        <span>Dịch tự động</span>
    </button>
    @if($type === 'Product')
        <button type="button"
                class="btn btn-success btn-sm d-inline-flex align-items-center gap-1"
                data-bs-toggle="modal"
                data-bs-target="#quickCreatePostModal">
            <i class="ri-add-circle-line"></i>
            <span>Thêm Dự án</span>
        </button>
    @else
        <a href="{{ route('admin.posts.create', ['type' => $type]) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
            <i class="ri-add-circle-line"></i>
            <span>Thêm Tin tức</span>
        </a>
    @endif
@endsection

@section('content')
@php
    $defaultStatus = $type === 'Product' ? 'true' : '';
    $hasFilters = $q !== '' || ($categoryId ?? '') !== '' || ($status ?? '') !== $defaultStatus || ($hot ?? '') !== '';
@endphp

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <form id="postsFilterForm" method="GET" action="{{ route('admin.posts.index') }}" class="row g-2 align-items-center">
            <input type="hidden" name="type" value="{{ $type }}">

            <div class="col-12 col-md-4 col-lg-3">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text"
                           id="filterSearchInput"
                           name="q"
                           value="{{ $q }}"
                           class="form-control border-start-0 ps-0"
                           placeholder="Tìm theo tên {{ $type === 'Product' ? 'dự án' : 'tin tức' }}...">
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-3">
                <select name="category_id" class="form-select js-ajax-filter">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)($categoryId ?? '') === (string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->tree_prefix ?? '' }}{{ $cat->translate('vi')?->name ?? ('#' . $cat->id) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2 col-lg-2">
                <select name="status" class="form-select js-ajax-filter">
                    <option value="">-- Trạng thái --</option>
                    <option value="true" {{ ($status ?? '') === 'true' ? 'selected' : '' }}>Hiển thị</option>
                    <option value="false" {{ ($status ?? '') === 'false' ? 'selected' : '' }}>Đang ẩn</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <select name="hot" class="form-select js-ajax-filter">
                    <option value="">-- Độ ưu tiên --</option>
                    <option value="true" {{ ($hot ?? '') === 'true' ? 'selected' : '' }}>Nổi bật (Hot)</option>
                </select>
            </div>

            <div class="col-12 col-lg-2 d-flex flex-wrap justify-content-lg-end gap-2">
                <button type="button"
                        id="btnResetFilter"
                        class="btn btn-soft-secondary d-inline-flex align-items-center gap-1 {{ $hasFilters ? '' : 'd-none' }}"
                        title="Xóa bộ lọc">
                    <i class="ri-refresh-line"></i>
                    <span>Đặt lại</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div id="postsTableContainer" class="position-relative">
    @include('admin.posts._table')
</div>

@if($type === 'Product')
<div class="modal fade" id="quickCreatePostModal" tabindex="-1" aria-labelledby="quickCreatePostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="quickCreatePostForm" action="{{ route('admin.posts.quick-create') }}" method="POST">
                @csrf
                <input type="hidden" name="project_id" id="quick_create_project_id">
                <input type="hidden" name="project_name" id="quick_create_project_name">

                <div class="modal-header">
                    <h5 class="modal-title" id="quickCreatePostModalLabel">
                        <i class="ri-building-2-line me-1 text-primary"></i> Thêm mới dự án
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Nếu muốn thêm mới một dự án, hãy tìm kiếm trước xem dự án đó đã tồn tại trong hệ thống hay chưa.
                    </p>

                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="ri-search-line"></i>
                        </span>
                        <input type="text"
                               id="quickCreateProjectKeyword"
                               class="form-control border-start-0 ps-0"
                               placeholder="Nhập tên dự án để kiểm tra hoặc tạo mới..."
                               autocomplete="off">
                    </div>

                    <div id="quickCreateProjectSuggestions" class="list-group mt-2" style="max-height: 260px; overflow-y: auto;"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" id="btnSubmitQuickCreate" class="btn btn-success d-inline-flex align-items-center gap-1">
                        <i class="ri-arrow-right-line"></i>
                        <span>Tiếp tục</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('postsFilterForm');
    const searchInput = document.getElementById('filterSearchInput');
    const resetBtn = document.getElementById('btnResetFilter');
    const container = document.getElementById('postsTableContainer');
    if (!form || !container) return;

    let debounceTimer = null;
    let activeController = null;

    const defaultStatus = @json($type === 'Product' ? 'true' : '');

    function updateResetVisibility() {
        const statusSel = form.querySelector('select[name="status"]');
        const hasVal = (searchInput?.value.trim() || '') !== '' ||
            (form.querySelector('select[name="category_id"]')?.value || '') !== '' ||
            (statusSel?.value ?? '') !== defaultStatus ||
            (form.querySelector('select[name="hot"]')?.value || '') !== '';
        if (resetBtn) {
            resetBtn.classList.toggle('d-none', !hasVal);
        }
    }

    async function fetchPosts(targetUrl = null) {
        updateResetVisibility();

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        const url = targetUrl || (form.action + '?' + new URLSearchParams(new FormData(form)).toString());
        container.style.opacity = '0.6';

        try {
            const res = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                signal: activeController.signal
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            container.innerHTML = data.html;
            window.history.replaceState({}, '', url);
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('AJAX filter error:', err);
            }
        } finally {
            container.style.opacity = '1';
        }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        fetchPosts();
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fetchPosts(), 300);
        });
    }

    form.querySelectorAll('select.js-ajax-filter').forEach(function (sel) {
        sel.addEventListener('change', function () {
            fetchPosts();
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            form.querySelectorAll('select.js-ajax-filter').forEach(s => {
                s.value = s.name === 'status' ? defaultStatus : '';
            });
            fetchPosts();
        });
    }

    container.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.pagination a');
        if (pageLink && pageLink.href) {
            e.preventDefault();
            fetchPosts(pageLink.href);
        }
    });

    // Quick-create project 1-step existence check
    const qcModalEl = document.getElementById('quickCreatePostModal');
    const qcForm = document.getElementById('quickCreatePostForm');
    const qcKeyword = document.getElementById('quickCreateProjectKeyword');
    const qcSuggestions = document.getElementById('quickCreateProjectSuggestions');
    const qcProjectId = document.getElementById('quick_create_project_id');
    const qcProjectName = document.getElementById('quick_create_project_name');
    let qcTimer = null;

    async function searchExistingProjects(keyword) {
        if (!qcSuggestions) return;
        try {
            const url = "{{ route('admin.posts.search-projects') }}?q=" + encodeURIComponent(keyword);
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            const items = data.results || [];

            qcSuggestions.innerHTML = '';

            if (items.length > 0) {
                items.forEach(function (item) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center';
                    btn.innerHTML = `<span><i class="ri-building-line me-1 text-primary"></i> ${escapeHtml(item.text)}</span>
                                     <span class="badge bg-info-subtle text-info">Đã có - Mở sửa</span>`;
                    btn.addEventListener('click', function () {
                        qcProjectId.value = item.id;
                        qcProjectName.value = item.text;
                        qcForm.submit();
                    });
                    qcSuggestions.appendChild(btn);
                });
            }

            const trimmed = keyword.trim();
            if (trimmed !== '') {
                const exact = items.some(i => i.text.trim().toLowerCase() === trimmed.toLowerCase());
                if (!exact) {
                    const createBtn = document.createElement('button');
                    createBtn.type = 'button';
                    createBtn.className = 'list-group-item list-group-item-action list-group-item-success d-flex justify-content-between align-items-center fw-semibold';
                    createBtn.innerHTML = `<span><i class="ri-add-circle-line me-1"></i> Tạo dự án mới: "${escapeHtml(trimmed)}"</span>
                                           <span class="badge bg-success text-white">Tạo mới</span>`;
                    createBtn.addEventListener('click', function () {
                        qcProjectId.value = '';
                        qcProjectName.value = trimmed;
                        qcForm.submit();
                    });
                    qcSuggestions.appendChild(createBtn);
                }
            } else if (items.length === 0) {
                qcSuggestions.innerHTML = '<div class="text-muted small py-2 px-1">Chưa có dự án nào. Nhập tên để tạo mới.</div>';
            }
        } catch (err) {
            console.error('Search projects error:', err);
        }
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    if (qcModalEl) {
        qcModalEl.addEventListener('shown.bs.modal', function () {
            qcProjectId.value = '';
            qcProjectName.value = '';
            if (qcKeyword) {
                qcKeyword.value = '';
                qcKeyword.focus();
            }
            searchExistingProjects('');
        });
    }

    if (qcKeyword) {
        qcKeyword.addEventListener('input', function () {
            qcProjectId.value = '';
            qcProjectName.value = qcKeyword.value.trim();
            clearTimeout(qcTimer);
            qcTimer = setTimeout(() => searchExistingProjects(qcKeyword.value.trim()), 250);
        });
    }

    if (qcForm) {
        qcForm.addEventListener('submit', function (e) {
            const nameVal = (qcKeyword?.value || '').trim();
            if (!qcProjectId.value && !nameVal) {
                e.preventDefault();
                qcKeyword?.focus();
                return;
            }
            if (!qcProjectId.value) {
                qcProjectName.value = nameVal;
            }
        });
    }
});
</script>
@endpush
