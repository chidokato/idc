@extends('admin.layouts.app')
@section('page_title', $item->exists ? 'Chỉnh sửa ' . ($type === 'Product' ? 'Dự án' : 'Tin tức') : 'Thêm mới ' . ($type === 'Product' ? 'Dự án' : 'Tin tức'))

@push('styles')
<link href="{{ asset('admin-assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    .select2-container--default .select2-selection--single {
        position: relative;
        height: 38px;
        border: 1px solid var(--vz-input-border-custom, #ced4da);
        border-radius: var(--vz-border-radius, 0.25rem);
        display: flex;
        align-items: center;
        background-color: var(--vz-input-bg-custom, #fff);
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #405189;
        box-shadow: 0 0 0 0.18rem rgba(64, 81, 137, 0.15);
        outline: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        width: 100%;
        line-height: 36px;
        padding-left: 12px;
        padding-right: 46px;
        color: var(--vz-body-color, #212529);
        font-size: 0.875rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #878a99;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 8px;
        top: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute;
        right: 26px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        line-height: 16px;
        text-align: center;
        border-radius: 50%;
        font-size: 14px;
        font-weight: 600;
        color: #878a99;
        background: transparent;
        margin: 0;
        transition: all 0.15s ease;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #f06548;
        background: rgba(240, 101, 72, 0.12);
    }
    .select2-dropdown {
        border: 1px solid #d8e0ea;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
        overflow: hidden;
        margin-top: 4px;
    }
    .select2-container--default .select2-search--dropdown {
        padding: 8px;
        background: #f8fafc;
        border-bottom: 1px solid #eef2f7;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 0.85rem;
        outline: none;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #405189;
        box-shadow: 0 0 0 2px rgba(64, 81, 137, 0.12);
    }
    .select2-container--default .select2-results__option {
        padding: 7px 12px;
        font-size: 0.86rem;
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #405189;
        color: #fff;
    }
    .select2-container--default .select2-results__option--selected {
        background-color: #eef2ff;
        color: #405189;
        font-weight: 600;
    }
    .media-dropzone {
        position: relative;
        border: 2px dashed #cfd8e3;
        border-radius: 12px;
        background: #f8fafc;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        overflow: hidden;
    }
    .media-dropzone:hover {
        border-color: #405189;
        background: #f3f6fb;
    }
    .media-dropzone.is-dragover {
        border-color: #0ab39c;
        background: rgba(10, 179, 156, 0.08);
        transform: scale(1.01);
        box-shadow: 0 0 0 4px rgba(10, 179, 156, 0.12);
    }
    .featured-preview-box {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        background: #eef2f7;
    }
    .featured-preview-box img {
        width: 100%;
        height: 185px;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .featured-preview-box:hover img {
        transform: scale(1.04);
    }
    .featured-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.72), rgba(15, 23, 42, 0.15));
        opacity: 0;
        transition: opacity 0.25s ease;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 10px 12px;
    }
    .featured-preview-box:hover .featured-overlay {
        opacity: 1;
    }
    .gallery-thumb-card {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        transition: transform 0.22s ease, box-shadow 0.22s ease, opacity 0.25s ease;
    }
    .gallery-thumb-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.12);
    }
    .gallery-thumb-card.is-removing {
        opacity: 0;
        transform: scale(0.85);
    }
    .gallery-thumb-card img {
        width: 100%;
        height: 82px;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .gallery-thumb-card:hover img {
        transform: scale(1.08);
    }
    .gallery-thumb-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.48);
        opacity: 0;
        transition: opacity 0.22s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .gallery-thumb-card:hover .gallery-thumb-overlay {
        opacity: 1;
    }
    .gallery-action-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #fff;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        transition: transform 0.15s ease, background-color 0.15s ease;
        cursor: pointer;
    }
    .gallery-action-btn:hover {
        transform: scale(1.12);
    }
    .gallery-action-btn.btn-zoom:hover {
        background: #405189;
    }
    .gallery-action-btn.btn-del:hover {
        background: #f06548;
    }
    .dropzone-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(64, 81, 137, 0.1);
        color: #405189;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: transform 0.25s ease;
    }
    .media-dropzone:hover .dropzone-icon {
        transform: translateY(-2px);
    }
    .section-list-row {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        padding: 12px 16px;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .section-list-row:hover {
        border-color: #405189;
        background: #f8faff;
        box-shadow: 0 4px 12px rgba(64, 81, 137, 0.08);
        transform: translateY(-1px);
    }
    .section-stt-pill {
        min-width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #eef2ff;
        color: #405189;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    #image-lightbox-modal {
        z-index: 1080;
    }
    .section-modal .modal-dialog {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        margin: 0;
        width: min(1420px, 97vw);
        max-width: 100%;
        height: 100vh;
        transform: translate3d(100%, 0, 0) !important;
        transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1) !important;
    }
    .section-modal.show .modal-dialog {
        transform: translate3d(0, 0, 0) !important;
    }
    .section-modal .modal-content {
        height: 100%;
        border: 0;
        border-radius: 0;
        box-shadow: -8px 0 32px rgba(15, 23, 42, 0.16);
    }
    .section-modal .modal-body {
        overflow-y: auto;
    }
    .section-modal .ck-editor__editable {
        max-height: 520px;
    }
    .section-locale-pill {
        border: 1px solid #dbe2ea;
        background: #fff;
        color: #475569;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .section-locale-pill:hover {
        border-color: #405189;
        color: #405189;
    }
    .section-locale-pill.active {
        background: #405189;
        border-color: #405189;
        color: #fff;
    }
</style>
@endpush

@section('topbar_actions')
    <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-arrow-left-line"></i>
        <span>Quay lại</span>
    </a>
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Lưu lại</span>
    </button>
    @if($item->exists && $item->Category?->slug && $item->slug)
        <a href="{{ locale_url($item->Category->slug . '/' . $item->slug) }}" target="_blank" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
            <i class="ri-external-link-line"></i>
            <span>{{ $type === 'Product' ? 'Xem dự án' : 'Xem bài viết' }}</span>
        </a>
    @endif
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ $item->exists ? route('admin.posts.update', $item) : route('admin.posts.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <input type="hidden" name="sort_by" value="{{ $type }}">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                @if($type === 'Product')
                    <div class="js-lang-tabs-scope" data-translate-prefix="translations">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <h6 class="fw-bold m-0">Nội dung chính (5 ngôn ngữ)</h6>
                            <div class="btn-group btn-group-sm">
                                <button type="button"
                                        class="btn btn-soft-info d-inline-flex align-items-center gap-1 js-auto-translate-form"
                                        data-force="0"
                                        title="Tự động dịch nội dung chính từ Tiếng Việt (VI) sang EN, ZH, KO, JA">
                                    <i class="ri-translate-2"></i>
                                    <span>Dịch tự động từ VI</span>
                                </button>
                                <button type="button"
                                        class="btn btn-soft-info dropdown-toggle dropdown-toggle-split"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <span class="visually-hidden">Tùy chọn dịch</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 js-auto-translate-form" data-force="0">
                                            <i class="ri-magic-line text-info"></i>
                                            <span>Dịch bù các ô còn trống</span>
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 js-auto-translate-form" data-force="1">
                                            <i class="ri-refresh-line text-warning"></i>
                                            <span>Dịch lại &amp; ghi đè tất cả từ VI</span>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @php $postLocales = supported_locales(); @endphp
                    <ul class="nav nav-tabs mb-3" id="post-main-lang-tabs" role="tablist">
                        @foreach($postLocales as $locCode => $locMeta)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                        data-post-locale="{{ $locCode }}"
                                        type="button"
                                        role="tab">
                                    <strong>{{ $locMeta['short'] }}</strong> <span class="text-muted small">({{ $locMeta['native'] }})</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mb-3">
                        @foreach($postLocales as $locCode => $locMeta)
                            @php $trans = $item->exists ? $item->translate($locCode) : null; @endphp
                            <div class="post-main-pane {{ $loop->first ? '' : 'd-none' }}" data-locale="{{ $locCode }}">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="post_main_{{ $locCode }}_name" class="form-label fw-semibold">
                                            Tiêu đề / Tên <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                                        </label>
                                        <input id="post_main_{{ $locCode }}_name" type="text" name="translations[{{ $locCode }}][name]" value="{{ old("translations.{$locCode}.name", $trans?->name ?? '') }}" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label for="post_main_{{ $locCode }}_slug" class="form-label fw-semibold">
                                            Slug URL <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                                        </label>
                                        <input id="post_main_{{ $locCode }}_slug" type="text" name="translations[{{ $locCode }}][slug]" value="{{ old("translations.{$locCode}.slug", $trans?->slug ?? '') }}" class="form-control">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            @foreach($postLocales as $locCode => $locMeta)
                                @php $trans = $item->exists ? $item->translate($locCode) : null; @endphp
                                <div class="post-main-pane {{ $loop->first ? '' : 'd-none' }}" data-locale="{{ $locCode }}">
                                    <label for="post_main_{{ $locCode }}_address" class="form-label fw-semibold">
                                        Địa chỉ <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                                    </label>
                                    <input id="post_main_{{ $locCode }}_address" type="text" name="translations[{{ $locCode }}][address]" value="{{ old("translations.{$locCode}.address", $trans?->address ?? '') }}" class="form-control" placeholder="Số nhà, tên đường, dự án...">
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-3">
                            <label for="post-province-select" class="form-label fw-semibold">Tỉnh / Thành phố</label>
                            <select name="province_id" id="post-province-select" class="form-select">
                                <option value="">-- Chọn tỉnh thành --</option>
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov->id }}" {{ old('province_id', $item->province_id) == $prov->id ? 'selected' : '' }}>{{ $prov->translate('vi')?->name ?: $prov->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="post-ward-select" class="form-label fw-semibold">Phường / Xã</label>
                            <select name="ward_id" id="post-ward-select" class="form-select">
                                <option value="">-- Chọn phường xã --</option>
                                @foreach($wards ?? [] as $w)
                                    <option value="{{ $w->id }}" {{ old('ward_id', $item->ward_id) == $w->id ? 'selected' : '' }}>{{ trim(($w->prefix ? $w->prefix . ' ' : '') . $w->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        @foreach($postLocales as $locCode => $locMeta)
                            @php $trans = $item->exists ? $item->translate($locCode) : null; @endphp
                            <div class="post-main-pane {{ $loop->first ? '' : 'd-none' }}" data-locale="{{ $locCode }}">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="post_main_{{ $locCode }}_detail" class="form-label fw-semibold">
                                            Mô tả ngắn <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                                        </label>
                                        <textarea id="post_main_{{ $locCode }}_detail" name="translations[{{ $locCode }}][detail]" class="form-control" rows="3">{{ old("translations.{$locCode}.detail", $trans?->detail ?? '') }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="post_main_{{ $locCode }}_content" class="form-label fw-semibold">
                                            Nội dung chi tiết <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                                        </label>
                                        <textarea id="post_main_{{ $locCode }}_content" name="translations[{{ $locCode }}][content]" class="form-control rich-editor" rows="6">{{ old("translations.{$locCode}.content", $trans?->content ?? '') }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="post_main_{{ $locCode }}_title" class="form-label fw-semibold">
                                            SEO Title <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                                        </label>
                                        <input id="post_main_{{ $locCode }}_title" type="text" name="translations[{{ $locCode }}][title]" value="{{ old("translations.{$locCode}.title", $trans?->title ?? '') }}" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label for="post_main_{{ $locCode }}_description" class="form-label fw-semibold">
                                            SEO Description <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                                        </label>
                                        <textarea id="post_main_{{ $locCode }}_description" name="translations[{{ $locCode }}][description]" class="form-control" rows="2">{{ old("translations.{$locCode}.description", $trans?->description ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    </div>
                @else
                    <h6 class="fw-bold mb-3">Nội dung chính (5 ngôn ngữ)</h6>
                    @include('admin.partials.lang_tabs', [
                        'tabPrefix' => 'post_main',
                        'model' => $item,
                        'fields' => [
                            ['name' => 'name', 'label' => 'Tiêu đề / Tên', 'type' => 'text'],
                            ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text'],
                            ['name' => 'detail', 'label' => 'Mô tả ngắn', 'type' => 'textarea', 'rows' => 3],
                            ['name' => 'content', 'label' => 'Nội dung chi tiết', 'type' => 'textarea', 'class' => 'rich-editor', 'rows' => 6],
                            ['name' => 'title', 'label' => 'SEO Title', 'type' => 'text'],
                            ['name' => 'description', 'label' => 'SEO Description', 'type' => 'textarea', 'rows' => 2],
                        ],
                    ])
                @endif
            </div>

            @if($type === 'Product')
                <div class="card p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h6 class="fw-bold m-0">Các mục nội dung (Sections - 5 ngôn ngữ)</h6>
                        <div class="btn-group btn-group-sm">
                            <button type="button"
                                    class="btn btn-soft-info d-inline-flex align-items-center gap-1 js-auto-translate-all-sections"
                                    data-force="0"
                                    title="Tự động dịch tất cả các Section bên dưới từ Tiếng Việt sang EN, ZH, KO, JA">
                                <i class="ri-translate-2"></i>
                                <span>Dịch tất cả Sections</span>
                            </button>
                            <button type="button"
                                    class="btn btn-soft-info dropdown-toggle dropdown-toggle-split"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <span class="visually-hidden">Tùy chọn dịch Sections</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 js-auto-translate-all-sections" data-force="0">
                                        <i class="ri-magic-line text-info"></i>
                                        <span>Dịch bù các ô Section còn trống</span>
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 js-auto-translate-all-sections" data-force="1">
                                        <i class="ri-refresh-line text-warning"></i>
                                        <span>Dịch lại &amp; ghi đè toàn bộ Sections</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div id="sections-list" class="d-flex flex-column gap-2">
                        @if($item->exists)
                            @php
                                $statusLabels = [1 => 'Kiểu 1', 2 => 'Kiểu 2', 3 => 'Mặt bằng', 0 => 'Ẩn'];
                            @endphp
                            @foreach($item->Section->sortBy('stt') as $sec)
                                @php
                                    $viTrans = $sec->translate('vi');
                                    $tabTitle = $viTrans?->tab ?: ('Section #' . $sec->id);
                                    $headingPreview = $viTrans?->heading ?: '';
                                    $secStatus = (int) $sec->status;
                                @endphp
                                <div class="section-item" data-section-id="{{ $sec->id }}">
                                    <div class="section-list-row d-flex align-items-center justify-content-between gap-3"
                                         data-modal-target="#section-modal-{{ $sec->id }}">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <span class="section-stt-pill section-row-stt">{{ $sec->stt }}</span>
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-dark text-truncate section-row-title">
                                                    {{ $tabTitle }}
                                                    <span class="text-muted fw-normal small ms-1">#{{ $sec->id }}</span>
                                                </div>
                                                <div class="text-muted small text-truncate section-row-heading {{ $headingPreview ? '' : 'd-none' }}">
                                                    {{ $headingPreview }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            <span class="badge {{ $secStatus === 0 ? 'bg-secondary-subtle text-secondary' : 'bg-info-subtle text-info' }} section-row-status">
                                                {{ $statusLabels[$secStatus] ?? 'Kiểu 1' }}
                                            </span>
                                            <span class="badge bg-light text-dark border section-row-img-count">
                                                <i class="ri-image-line me-1"></i>{{ $sec->Images->count() }}
                                            </span>
                                            <button type="button"
                                                    class="btn btn-outline-primary btn-sm px-2 py-1 btn-edit-section"
                                                    title="Chỉnh sửa">
                                                <i class="ri-edit-line"></i> Sửa
                                            </button>
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm px-2 py-1 btn-delete-section"
                                                    data-url="{{ route('admin.posts.sections.destroy', $sec->id) }}"
                                                    title="Xóa section">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="modal fade section-modal" id="section-modal-{{ $sec->id }}" tabindex="-1" data-bs-focus="false" aria-hidden="true">
                                        <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title fw-bold">
                                                        <i class="ri-layout-line me-1 text-primary"></i>
                                                        Chỉnh sửa Section #{{ $sec->id }}
                                                        @if($viTrans?->tab)
                                                            — <span class="text-primary modal-section-title-text">{{ $viTrans->tab }}</span>
                                                        @endif
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="row g-4">
                                                        <div class="col-lg-4">
                                                            <div class="border rounded-3 p-3 bg-light bg-opacity-50">
                                                                <div class="row g-2 mb-3 pb-3 border-bottom">
                                                                    <div class="col-5">
                                                                        <label class="form-label small fw-semibold">Thứ tự (STT)</label>
                                                                        <input type="number" name="sections[{{ $sec->id }}][stt]" value="{{ $sec->stt }}" class="form-control form-control-sm section-input-stt">
                                                                    </div>
                                                                    <div class="col-7">
                                                                        <label class="form-label small fw-semibold">Kiểu hiển thị</label>
                                                                        <select name="sections[{{ $sec->id }}][status]" class="form-select form-select-sm section-input-status">
                                                                            <option value="1" {{ $secStatus === 1 ? 'selected' : '' }}>Kiểu 1</option>
                                                                            <option value="2" {{ $secStatus === 2 ? 'selected' : '' }}>Kiểu 2</option>
                                                                            <option value="3" {{ $secStatus === 3 ? 'selected' : '' }}>Mặt bằng</option>
                                                                            <option value="0" {{ $secStatus === 0 ? 'selected' : '' }}>Ẩn</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="section-media-box" data-locale-prefix="sections[{{ $sec->id }}]">
                                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                                        <label class="form-label fw-semibold small mb-0">Hình ảnh Section</label>
                                                                        <span class="badge bg-primary-subtle text-primary section-img-count-badge">{{ $sec->Images->count() }} ảnh</span>
                                                                    </div>

                                                                    <div class="d-flex flex-wrap gap-1 mb-1 section-locale-bar">
                                                                        <button type="button" class="section-locale-pill active" data-locale="">Tất cả</button>
                                                                        @foreach(supported_locales() as $locCode => $locMeta)
                                                                            <button type="button" class="section-locale-pill" data-locale="{{ $locCode }}">{{ $locMeta['short'] }}</button>
                                                                        @endforeach
                                                                    </div>
                                                                    <div class="text-muted mb-2 section-locale-hint" style="font-size: 11px;">
                                                                        Ảnh tải lên mặc định áp dụng cho <strong>tất cả ngôn ngữ</strong>.
                                                                    </div>

                                                                    <input type="file" name="sections[{{ $sec->id }}][images][]" class="d-none section-media-input" accept="image/*" multiple>

                                                                    <div class="media-dropzone section-media-dropzone text-center py-3 px-2 mb-2">
                                                                        <div class="dropzone-icon mx-auto mb-1" style="width:34px;height:34px;font-size:17px;">
                                                                            <i class="ri-upload-cloud-2-line"></i>
                                                                        </div>
                                                                        <div class="fw-medium small text-dark">Kéo thả nhiều ảnh vào đây hoặc <span class="text-primary text-decoration-underline">chọn tệp</span></div>
                                                                        <div class="text-muted" style="font-size: 11px;">Chọn nhiều ảnh cùng lúc • Tự động nén ≤ 1MB</div>
                                                                    </div>

                                                                    <div class="section-pending-wrap d-none mb-2">
                                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                                            <span class="small fw-semibold text-success"><i class="ri-sparkling-line me-1"></i>Ảnh mới chờ lưu (<span class="section-pending-count">0</span>)</span>
                                                                            <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none section-clear-pending">Xóa tất cả</button>
                                                                        </div>
                                                                        <div class="row g-2 section-pending-grid"></div>
                                                                    </div>

                                                                    @if($sec->Images->count() > 0)
                                                                        <div class="row g-2 mt-1 section-existing-grid">
                                                                            @foreach($sec->Images as $img)
                                                                                @php $imgLocale = $img->locale ?? ''; @endphp
                                                                                <div class="col-6 image-item" data-img-locale="{{ $imgLocale }}">
                                                                                    <div class="border rounded-3 p-2 bg-white h-100 d-flex flex-column gap-2 shadow-sm">
                                                                                        <div class="gallery-thumb-card">
                                                                                            <img src="{{ asset('data/images/' . $img->img) }}"
                                                                                                 alt="{{ $img->name ?: 'Section image' }}"
                                                                                                 style="height:90px;">
                                                                                            <span class="badge bg-primary position-absolute top-0 start-0 m-1 section-img-locale-badge {{ $imgLocale ? '' : 'd-none' }}" style="font-size:9px;">
                                                                                                {{ strtoupper($imgLocale) }}
                                                                                            </span>
                                                                                            <div class="gallery-thumb-overlay">
                                                                                                <button type="button"
                                                                                                        class="gallery-action-btn btn-zoom btn-preview-lightbox"
                                                                                                        data-src="{{ asset('data/images/' . $img->img) }}"
                                                                                                        title="Xem lớn">
                                                                                                    <i class="ri-zoom-in-line"></i>
                                                                                                </button>
                                                                                                <button type="button"
                                                                                                        class="gallery-action-btn btn-del btn-delete-image"
                                                                                                        data-url="{{ route('admin.posts.images.destroy', $img->id) }}"
                                                                                                        title="Xóa ảnh">
                                                                                                    <i class="ri-delete-bin-line"></i>
                                                                                                </button>
                                                                                            </div>
                                                                                        </div>
                                                                                        <select name="sections[{{ $sec->id }}][image_locales][{{ $img->id }}]"
                                                                                                class="form-select form-select-sm section-img-locale-select"
                                                                                                style="font-size: 11px;">
                                                                                            <option value="" {{ $imgLocale === '' ? 'selected' : '' }}>🌐 Tất cả ngôn ngữ</option>
                                                                                            @foreach(supported_locales() as $locCode => $locMeta)
                                                                                                <option value="{{ $locCode }}" {{ $imgLocale === $locCode ? 'selected' : '' }}>Riêng {{ $locMeta['short'] }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                        <input type="text"
                                                                                               name="sections[{{ $sec->id }}][image_names][{{ $img->id }}]"
                                                                                               value="{{ $img->name }}"
                                                                                               class="form-control form-control-sm"
                                                                                               placeholder="Tên ảnh (tab mặt bằng)">
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-8">
                                                            @include('admin.partials.lang_tabs', [
                                                                'tabPrefix' => 'sec_' . $sec->id,
                                                                'namePrefix' => 'sections[' . $sec->id . '][translations]',
                                                                'model' => $sec,
                                                                'fields' => [
                                                                    ['name' => 'tab', 'label' => 'Tên Tab', 'type' => 'text', 'col' => 'col-md-3'],
                                                                    ['name' => 'heading', 'label' => 'Tiêu đề mục', 'type' => 'text', 'col' => 'col-md-9'],
                                                                    ['name' => 'content', 'label' => 'Nội dung', 'type' => 'textarea', 'class' => 'rich-editor', 'rows' => 4],
                                                                ],
                                                            ])
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light justify-content-between">
                                                    <span class="text-muted small"><i class="ri-information-line me-1"></i>Bấm <strong>Lưu lại</strong> ở góc trên sau khi chỉnh sửa để cập nhật vào hệ thống.</span>
                                                    <button type="button" class="btn btn-primary btn-sm px-3" data-bs-dismiss="modal">
                                                        <i class="ri-check-line me-1"></i>Xong & Đóng
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div id="new-sections-container" class="d-flex flex-column gap-2 mt-2"></div>

                    <div class="mt-2">
                        <button type="button" class="btn btn-success btn-sm btn-add-section">
                            <i class="ri-add-line align-bottom me-1"></i> Thêm Section
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card p-4 mb-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Danh mục</label>
                    <select name="category_id" class="form-select">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->translate('vi')?->name }}</option>
                        @endforeach
                    </select>
                </div>

                @if($type === 'Product')
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Giá từ (VNĐ)</label>
                            <input type="text" name="price" value="{{ $item->price }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Giá đến (VNĐ)</label>
                            <input type="text" name="price_max" value="{{ $item->price_max }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Diện tích từ</label>
                            <input type="number" name="acreage" value="{{ $item->acreage }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Diện tích đến</label>
                            <input type="number" name="acreage_max" value="{{ $item->acreage_max }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Phòng ngủ (từ/đến)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="bedroom" value="{{ $item->bedroom }}" class="form-control">
                                <input type="number" name="bedroom_max" value="{{ $item->bedroom_max }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">WC (từ/đến)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="wc" value="{{ $item->wc }}" class="form-control">
                                <input type="number" name="wc_max" value="{{ $item->wc_max }}" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tổng số căn</label>
                        <input type="number" name="total_product" value="{{ $item->total_product }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Google Maps URL</label>
                        <input type="text" name="maps" value="{{ $item->maps }}" class="form-control form-control-sm">
                    </div>
                @endif

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">Ảnh đại diện</label>
                        <span id="featured-file-badge" class="badge bg-success-subtle text-success d-none">Mới chọn</span>
                    </div>

                    <input type="file" name="img" id="featured-img-input" class="d-none" accept="image/*">

                    <div id="featured-dropzone" class="media-dropzone p-2">
                        <div id="featured-preview-wrap" class="featured-preview-box {{ $item->img ? '' : 'd-none' }}">
                            <img id="featured-preview-img"
                                 src="{{ $item->img ? asset('data/images/' . $item->img) : '' }}"
                                 alt="Ảnh đại diện">
                            <div class="featured-overlay">
                                <button type="button" class="btn btn-light btn-sm py-1 px-2 btn-change-featured">
                                    <i class="ri-image-edit-line me-1"></i>Đổi ảnh
                                </button>
                                <button type="button" class="btn btn-dark btn-sm py-1 px-2 bg-opacity-75 btn-preview-lightbox"
                                        data-src="{{ $item->img ? asset('data/images/' . $item->img) : '' }}"
                                        id="featured-lightbox-btn"
                                        title="Xem lớn">
                                    <i class="ri-zoom-in-line"></i>
                                </button>
                            </div>
                        </div>

                        <div id="featured-empty-wrap" class="text-center py-4 px-2 {{ $item->img ? 'd-none' : '' }}">
                            <div class="dropzone-icon mx-auto mb-2">
                                <i class="ri-image-add-line"></i>
                            </div>
                            <div class="fw-medium small text-dark">Kéo thả ảnh vào đây hoặc <span class="text-primary text-decoration-underline">chọn tệp</span></div>
                            <div class="text-muted" style="font-size: 11px;">JPG, PNG, WebP • Tự động tối ưu ≤ 1MB</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    @php $galleryImages = $item->exists ? $item->Images->whereNull('section_id') : collect(); @endphp
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">Ảnh Gallery</label>
                        <span class="badge bg-primary-subtle text-primary" id="gallery-count-badge">{{ $galleryImages->count() }} ảnh</span>
                    </div>

                    <input type="file" name="gallery[]" id="gallery-img-input" class="d-none" accept="image/*" multiple>

                    <div id="gallery-dropzone" class="media-dropzone text-center py-3 px-2 mb-2">
                        <div class="dropzone-icon mx-auto mb-1" style="width:34px;height:34px;font-size:17px;">
                            <i class="ri-upload-cloud-2-line"></i>
                        </div>
                        <div class="fw-medium small text-dark">Kéo thả nhiều ảnh hoặc <span class="text-primary text-decoration-underline">thêm ảnh</span></div>
                        <div class="text-muted" style="font-size: 11px;">Chọn nhiều ảnh cùng lúc • Tự động nén ≤ 1MB</div>
                    </div>

                    <div id="gallery-pending-wrap" class="d-none mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-semibold text-success"><i class="ri-sparkling-line me-1"></i>Ảnh mới chờ lưu (<span id="gallery-pending-count">0</span>)</span>
                            <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none" id="gallery-clear-pending">Xóa tất cả</button>
                        </div>
                        <div id="gallery-pending-grid" class="row g-2"></div>
                    </div>

                    @if($galleryImages->count() > 0)
                        <div id="gallery-existing-grid" class="row g-2 mt-1">
                            @foreach($galleryImages as $gImg)
                                <div class="col-4 image-item">
                                    <div class="gallery-thumb-card">
                                        <img src="{{ asset('data/images/' . $gImg->img) }}" alt="Gallery">
                                        <div class="gallery-thumb-overlay">
                                            <button type="button"
                                                    class="gallery-action-btn btn-zoom btn-preview-lightbox"
                                                    data-src="{{ asset('data/images/' . $gImg->img) }}"
                                                    title="Xem lớn">
                                                <i class="ri-zoom-in-line"></i>
                                            </button>
                                            <button type="button"
                                                    class="gallery-action-btn btn-del btn-delete-image"
                                                    data-url="{{ route('admin.posts.images.destroy', $gImg->id) }}"
                                                    title="Xóa ảnh">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="d-flex flex-column gap-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="st" {{ ($item->status ?? 'true') === 'true' ? 'checked' : '' }}>
                        <label class="form-check-label" for="st">Hiển thị</label>
                    </div>
                    @if($type === 'Product')
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="hot" id="hot" {{ $item->hot === 'true' ? 'checked' : '' }}>
                            <label class="form-check-label" for="hot">Dự án trọng điểm (Hot)</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="monopoly" id="mono" {{ $item->monopoly == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="mono">Độc quyền</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="for_sale" id="fs" {{ $item->for_sale == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="fs">Đang mở bán</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="new_product" id="np" {{ $item->new_product == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="np">Mới ra mắt</label>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>

@if($type === 'Product')
<template id="new-section-template">
    <div class="section-item">
        <div class="section-list-row d-flex align-items-center justify-content-between gap-3 border-success-subtle"
             data-modal-target="#new-section-modal-__INDEX__">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <span class="section-stt-pill bg-success-subtle text-success section-row-stt">0</span>
                <div class="min-w-0">
                    <div class="fw-semibold text-success text-truncate section-row-title">Section mới</div>
                    <div class="text-muted small text-truncate section-row-heading d-none"></div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <span class="badge bg-success-subtle text-success">Mới</span>
                <span class="badge bg-info-subtle text-info section-row-status">Kiểu 1</span>
                <span class="badge bg-light text-dark border section-row-img-count">
                    <i class="ri-image-line me-1"></i>0
                </span>
                <button type="button"
                        class="btn btn-outline-primary btn-sm px-2 py-1 btn-edit-section"
                        data-modal-target="#new-section-modal-__INDEX__">
                    <i class="ri-edit-line"></i> Sửa
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm px-2 py-1 btn-remove-new-section" title="Xóa">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </div>
        </div>

        <div class="modal fade section-modal" id="new-section-modal-__INDEX__" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold text-success">
                            <i class="ri-add-circle-line me-1"></i>Thêm Section mới
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <div class="col-lg-4">
                                <div class="border rounded-3 p-3 bg-light bg-opacity-50">
                                    <div class="row g-2 mb-3 pb-3 border-bottom">
                                        <div class="col-5">
                                            <label class="form-label small fw-semibold">Thứ tự (STT)</label>
                                            <input type="number" name="new_sections[__INDEX__][stt]" value="0" class="form-control form-control-sm section-input-stt">
                                        </div>
                                        <div class="col-7">
                                            <label class="form-label small fw-semibold">Kiểu hiển thị</label>
                                            <select name="new_sections[__INDEX__][status]" class="form-select form-select-sm section-input-status">
                                                <option value="1" selected>Kiểu 1</option>
                                                <option value="2">Kiểu 2</option>
                                                <option value="3">Mặt bằng</option>
                                                <option value="0">Ẩn</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="section-media-box" data-locale-prefix="new_sections[__INDEX__]">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label fw-semibold small mb-0">Hình ảnh Section</label>
                                            <span class="badge bg-primary-subtle text-primary section-img-count-badge">0 ảnh</span>
                                        </div>
                                        <div class="d-flex flex-wrap gap-1 mb-1 section-locale-bar">
                                            <button type="button" class="section-locale-pill active" data-locale="">Tất cả</button>
                                            @foreach(supported_locales() as $locCode => $locMeta)
                                                <button type="button" class="section-locale-pill" data-locale="{{ $locCode }}">{{ $locMeta['short'] }}</button>
                                            @endforeach
                                        </div>
                                        <div class="text-muted mb-2 section-locale-hint" style="font-size: 11px;">
                                            Ảnh tải lên mặc định áp dụng cho <strong>tất cả ngôn ngữ</strong>.
                                        </div>
                                        <input type="file" name="new_sections[__INDEX__][images][]" class="d-none section-media-input" accept="image/*" multiple>
                                        <div class="media-dropzone section-media-dropzone text-center py-3 px-2 mb-2">
                                            <div class="dropzone-icon mx-auto mb-1" style="width:34px;height:34px;font-size:17px;">
                                                <i class="ri-upload-cloud-2-line"></i>
                                            </div>
                                            <div class="fw-medium small text-dark">Kéo thả nhiều ảnh vào đây hoặc <span class="text-primary text-decoration-underline">chọn tệp</span></div>
                                            <div class="text-muted" style="font-size: 11px;">Chọn nhiều ảnh cùng lúc • Tự động nén ≤ 1MB</div>
                                        </div>
                                        <div class="section-pending-wrap d-none mb-2">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="small fw-semibold text-success"><i class="ri-sparkling-line me-1"></i>Ảnh mới chờ lưu (<span class="section-pending-count">0</span>)</span>
                                                <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none section-clear-pending">Xóa tất cả</button>
                                            </div>
                                            <div class="row g-2 section-pending-grid"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-8">
                                @include('admin.partials.lang_tabs', [
                                    'tabPrefix' => 'new_sec___INDEX__',
                                    'namePrefix' => 'new_sections[__INDEX__][translations]',
                                    'model' => null,
                                    'fields' => [
                                        ['name' => 'tab', 'label' => 'Tên Tab', 'type' => 'text', 'col' => 'col-md-3'],
                                        ['name' => 'heading', 'label' => 'Tiêu đề mục', 'type' => 'text', 'col' => 'col-md-9'],
                                        ['name' => 'content', 'label' => 'Nội dung', 'type' => 'textarea', 'class' => 'rich-editor-dynamic', 'rows' => 4],
                                    ],
                                ])
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light justify-content-between">
                        <span class="text-muted small"><i class="ri-information-line me-1"></i>Bấm <strong>Lưu lại</strong> ở góc trên sau khi thêm để lưu vào hệ thống.</span>
                        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-dismiss="modal">
                            <i class="ri-check-line me-1"></i>Xong & Đóng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
@endif
@endsection

@push('scripts')
<script src="{{ asset('admin-assets/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('admin-assets/libs/select2/select2.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const template = document.getElementById('new-section-template');
    const newContainer = document.getElementById('new-sections-container');
    let newSectionIndex = 0;

    const sectionStatusMap = { '1': 'Kiểu 1', '2': 'Kiểu 2', '3': 'Mặt bằng', '0': 'Ẩn' };

    function syncSectionRowSummary(sectionItem) {
        if (!sectionItem) return;
        const sttVal = sectionItem.querySelector('.section-input-stt')?.value ?? '0';
        const statusVal = sectionItem.querySelector('.section-input-status')?.value ?? '1';
        const tabInput = sectionItem.querySelector('input[name*="[translations][vi][tab]"]');
        const headingInput = sectionItem.querySelector('input[name*="[translations][vi][heading]"]');

        const rowStt = sectionItem.querySelector('.section-row-stt');
        const rowTitle = sectionItem.querySelector('.section-row-title');
        const rowHeading = sectionItem.querySelector('.section-row-heading');
        const rowStatus = sectionItem.querySelector('.section-row-status');
        const rowImgCount = sectionItem.querySelector('.section-row-img-count');
        const modalTitle = sectionItem.querySelector('.modal-section-title-text');

        if (rowStt) rowStt.textContent = sttVal;
        if (tabInput && tabInput.value.trim() !== '') {
            const secId = sectionItem.getAttribute('data-section-id');
            if (rowTitle) {
                rowTitle.innerHTML = secId
                    ? `${tabInput.value.trim()} <span class="text-muted fw-normal small ms-1">#${secId}</span>`
                    : tabInput.value.trim();
            }
            if (modalTitle) modalTitle.textContent = tabInput.value.trim();
        }
        if (rowHeading && headingInput) {
            const h = headingInput.value.trim();
            rowHeading.textContent = h;
            rowHeading.classList.toggle('d-none', h === '');
        }
        if (rowStatus) {
            rowStatus.textContent = sectionStatusMap[statusVal] || 'Kiểu 1';
            rowStatus.className = `badge section-row-status ${statusVal === '0' ? 'bg-secondary-subtle text-secondary' : 'bg-info-subtle text-info'}`;
        }
        if (rowImgCount) {
            const existing = sectionItem.querySelectorAll('.section-existing-grid .image-item').length;
            const pending = sectionItem.querySelectorAll('.section-pending-grid > div').length;
            rowImgCount.innerHTML = pending > 0
                ? `<i class="ri-image-line me-1"></i>${existing} + ${pending}`
                : `<i class="ri-image-line me-1"></i>${existing}`;
        }
    }

    function openSectionModal(modalEl) {
        if (!modalEl || typeof bootstrap === 'undefined') return;
        modalEl.querySelectorAll('textarea.rich-editor, textarea.rich-editor-dynamic').forEach(el => {
            if (!el.dataset.ckInit) {
                el.dataset.ckInit = '1';
                if (typeof window.initRichEditor === 'function') {
                    window.initRichEditor(el);
                }
            }
        });
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    document.addEventListener('hidden.bs.modal', function (e) {
        if (e.target.classList?.contains('section-modal')) {
            syncSectionRowSummary(e.target.closest('.section-item'));
        }
    });

    document.querySelectorAll('.btn-add-section').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!template || !newContainer) return;
            const html = template.innerHTML.replace(/__INDEX__/g, newSectionIndex++);
            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const node = wrapper.firstElementChild;
            newContainer.appendChild(node);

            node.querySelectorAll('.section-media-box').forEach(box => initSectionMediaBox(box));
            openSectionModal(node.querySelector('.section-modal'));
        });
    });

    document.addEventListener('click', async function (e) {
        const removeNewBtn = e.target.closest('.btn-remove-new-section');
        if (removeNewBtn) {
            e.stopPropagation();
            removeNewBtn.closest('.section-item')?.remove();
            return;
        }

        const deleteSecBtn = e.target.closest('.btn-delete-section');
        if (deleteSecBtn) {
            e.stopPropagation();
            if (!confirm('Bạn có chắc muốn xóa section này và toàn bộ ảnh của nó không?')) return;
            const url = deleteSecBtn.getAttribute('data-url');
            deleteSecBtn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                if (!res.ok) throw new Error('Delete failed');
                deleteSecBtn.closest('.section-item')?.remove();
            } catch (err) {
                deleteSecBtn.disabled = false;
                alert('Không thể xóa section. Vui lòng thử lại.');
            }
            return;
        }

        const rowTrigger = e.target.closest('.section-list-row');
        if (rowTrigger) {
            const targetSel = rowTrigger.getAttribute('data-modal-target');
            if (targetSel) {
                openSectionModal(document.querySelector(targetSel));
            }
            return;
        }

        const deleteImgBtn = e.target.closest('.btn-delete-image');
        if (deleteImgBtn) {
            if (!confirm('Bạn có chắc muốn xóa ảnh này không?')) return;
            const url = deleteImgBtn.getAttribute('data-url');
            deleteImgBtn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                if (!res.ok) throw new Error('Delete failed');
                const itemEl = deleteImgBtn.closest('.image-item');
                const cardEl = itemEl?.querySelector('.gallery-thumb-card');
                if (cardEl) {
                    cardEl.classList.add('is-removing');
                    setTimeout(() => {
                        const secBox = itemEl.closest('.section-media-box');
                        itemEl.remove();
                        updateGalleryCountBadge();
                        if (secBox && typeof secBox._updateCount === 'function') {
                            secBox._updateCount();
                        }
                    }, 240);
                } else {
                    itemEl?.remove();
                    updateGalleryCountBadge();
                }
            } catch (err) {
                deleteImgBtn.disabled = false;
                alert('Không thể xóa ảnh. Vui lòng thử lại.');
            }
        }
    });

    // --- Lightbox Modal ---
    const lightboxModalEl = document.getElementById('image-lightbox-modal');
    const lightboxImg = document.getElementById('image-lightbox-img');
    const lightboxModal = lightboxModalEl && typeof bootstrap !== 'undefined' ? new bootstrap.Modal(lightboxModalEl) : null;

    document.addEventListener('click', function (e) {
        const zoomBtn = e.target.closest('.btn-preview-lightbox');
        if (zoomBtn && lightboxModal && lightboxImg) {
            e.stopPropagation();
            const src = zoomBtn.getAttribute('data-src');
            if (src) {
                lightboxImg.src = src;
                lightboxModal.show();
            }
        }
    });

    // --- Featured Image Dropzone & Live Preview ---
    const featuredInput = document.getElementById('featured-img-input');
    const featuredZone = document.getElementById('featured-dropzone');
    const featuredPreviewWrap = document.getElementById('featured-preview-wrap');
    const featuredEmptyWrap = document.getElementById('featured-empty-wrap');
    const featuredPreviewImg = document.getElementById('featured-preview-img');
    const featuredLightboxBtn = document.getElementById('featured-lightbox-btn');
    const featuredBadge = document.getElementById('featured-file-badge');

    function handleFeaturedFile(file) {
        if (!file || !file.type.startsWith('image/')) return;
        const url = URL.createObjectURL(file);
        featuredPreviewImg.src = url;
        featuredLightboxBtn?.setAttribute('data-src', url);
        featuredPreviewWrap?.classList.remove('d-none');
        featuredEmptyWrap?.classList.add('d-none');
        if (featuredBadge) {
            const kb = (file.size / 1024).toFixed(0);
            featuredBadge.textContent = file.size > 1024 * 1024
                ? `Mới chọn (${(file.size / 1048576).toFixed(1)}MB → nén ≤1MB)`
                : `Mới chọn (${kb}KB)`;
            featuredBadge.classList.remove('d-none');
        }
    }

    if (featuredZone && featuredInput) {
        featuredZone.addEventListener('click', (e) => {
            if (e.target.closest('.btn-preview-lightbox')) return;
            featuredInput.click();
        });
        featuredInput.addEventListener('change', () => {
            if (featuredInput.files?.[0]) handleFeaturedFile(featuredInput.files[0]);
        });
        ['dragenter', 'dragover'].forEach(evt => {
            featuredZone.addEventListener(evt, (e) => {
                e.preventDefault();
                featuredZone.classList.add('is-dragover');
            });
        });
        ['dragleave', 'drop'].forEach(evt => {
            featuredZone.addEventListener(evt, (e) => {
                e.preventDefault();
                featuredZone.classList.remove('is-dragover');
            });
        });
        featuredZone.addEventListener('drop', (e) => {
            const file = e.dataTransfer?.files?.[0];
            if (file && file.type.startsWith('image/')) {
                const dt = new DataTransfer();
                dt.items.add(file);
                featuredInput.files = dt.files;
                handleFeaturedFile(file);
            }
        });
    }

    // --- Gallery Dropzone & Multi-file Pending Previews ---
    const galleryInput = document.getElementById('gallery-img-input');
    const galleryZone = document.getElementById('gallery-dropzone');
    const pendingWrap = document.getElementById('gallery-pending-wrap');
    const pendingGrid = document.getElementById('gallery-pending-grid');
    const pendingCount = document.getElementById('gallery-pending-count');
    const clearPendingBtn = document.getElementById('gallery-clear-pending');
    const galleryCountBadge = document.getElementById('gallery-count-badge');
    const galleryDT = new DataTransfer();

    function updateGalleryCountBadge() {
        if (!galleryCountBadge) return;
        const existing = document.querySelectorAll('#gallery-existing-grid .image-item').length;
        const pending = galleryDT.files.length;
        galleryCountBadge.textContent = pending > 0 ? `${existing} + ${pending} mới` : `${existing} ảnh`;
    }

    function renderPendingGallery() {
        if (!pendingWrap || !pendingGrid) return;
        pendingGrid.innerHTML = '';
        const files = Array.from(galleryDT.files);
        if (files.length === 0) {
            pendingWrap.classList.add('d-none');
            updateGalleryCountBadge();
            return;
        }
        pendingWrap.classList.remove('d-none');
        if (pendingCount) pendingCount.textContent = files.length;

        files.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const col = document.createElement('div');
            col.className = 'col-4';
            col.innerHTML = `
                <div class="gallery-thumb-card border-success">
                    <img src="${url}" alt="New">
                    <span class="badge bg-success position-absolute top-0 start-0 m-1" style="font-size:9px;">Mới</span>
                    <div class="gallery-thumb-overlay">
                        <button type="button" class="gallery-action-btn btn-zoom btn-preview-lightbox" data-src="${url}" title="Xem lớn">
                            <i class="ri-zoom-in-line"></i>
                        </button>
                        <button type="button" class="gallery-action-btn btn-del btn-remove-pending" data-idx="${idx}" title="Bỏ chọn">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>
                </div>
            `;
            pendingGrid.appendChild(col);
        });
        updateGalleryCountBadge();
    }

    function addGalleryFiles(fileList) {
        Array.from(fileList || []).forEach(file => {
            if (file.type.startsWith('image/')) {
                galleryDT.items.add(file);
            }
        });
        if (galleryInput) galleryInput.files = galleryDT.files;
        renderPendingGallery();
    }

    if (galleryZone && galleryInput) {
        galleryZone.addEventListener('click', () => galleryInput.click());
        galleryInput.addEventListener('change', () => addGalleryFiles(galleryInput.files));

        ['dragenter', 'dragover'].forEach(evt => {
            galleryZone.addEventListener(evt, (e) => {
                e.preventDefault();
                galleryZone.classList.add('is-dragover');
            });
        });
        ['dragleave', 'drop'].forEach(evt => {
            galleryZone.addEventListener(evt, (e) => {
                e.preventDefault();
                galleryZone.classList.remove('is-dragover');
            });
        });
        galleryZone.addEventListener('drop', (e) => {
            addGalleryFiles(e.dataTransfer?.files);
        });
    }

    pendingGrid?.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-remove-pending');
        if (!btn) return;
        const removeIdx = Number(btn.getAttribute('data-idx'));
        const nextDT = new DataTransfer();
        Array.from(galleryDT.files).forEach((f, i) => {
            if (i !== removeIdx) nextDT.items.add(f);
        });
        galleryDT.items.clear();
        Array.from(nextDT.files).forEach(f => galleryDT.items.add(f));
        if (galleryInput) galleryInput.files = galleryDT.files;
        renderPendingGallery();
    });

    clearPendingBtn?.addEventListener('click', () => {
        galleryDT.items.clear();
        if (galleryInput) galleryInput.files = galleryDT.files;
        renderPendingGallery();
    });

    // --- Section Media Dropzone & Multi-file Previews ---
    const supportedLocalesList = @json(collect(supported_locales())->map(fn($m, $c) => ['code' => $c, 'short' => $m['short']])->values());

    function initSectionMediaBox(box) {
        if (!box || box.dataset.mediaInit === '1') return;
        box.dataset.mediaInit = '1';

        const input = box.querySelector('.section-media-input');
        const zone = box.querySelector('.section-media-dropzone');
        const pendingWrap = box.querySelector('.section-pending-wrap');
        const pendingGrid = box.querySelector('.section-pending-grid');
        const pendingCount = box.querySelector('.section-pending-count');
        const clearBtn = box.querySelector('.section-clear-pending');
        const countBadge = box.querySelector('.section-img-count-badge');
        const localeHint = box.querySelector('.section-locale-hint');
        const localePrefix = box.getAttribute('data-locale-prefix') || '';
        const dt = new DataTransfer();
        let pendingLocales = [];
        let activeLocale = '';

        function updateCount() {
            if (!countBadge) return;
            const existing = box.querySelectorAll('.section-existing-grid .image-item').length;
            const pending = dt.files.length;
            countBadge.textContent = pending > 0 ? `${existing} + ${pending} mới` : `${existing} ảnh`;
        }
        box._updateCount = updateCount;

        function applyLocaleFilter() {
            box.querySelectorAll('.section-existing-grid .image-item').forEach(item => {
                const itemLoc = item.getAttribute('data-img-locale') || '';
                const visible = activeLocale === '' || itemLoc === '' || itemLoc === activeLocale;
                item.classList.toggle('d-none', !visible);
            });
        }

        box.querySelectorAll('.section-locale-pill').forEach(pill => {
            pill.addEventListener('click', () => {
                activeLocale = pill.getAttribute('data-locale') || '';
                box.querySelectorAll('.section-locale-pill').forEach(p => p.classList.toggle('active', p === pill));
                if (localeHint) {
                    localeHint.innerHTML = activeLocale === ''
                        ? 'Ảnh tải lên mặc định áp dụng cho <strong>tất cả ngôn ngữ</strong>.'
                        : `Đang lọc & tải ảnh riêng cho tiếng <strong>${activeLocale.toUpperCase()}</strong> (vẫn hiện ảnh dùng chung).`;
                }
                applyLocaleFilter();
            });
        });

        box.querySelectorAll('.section-img-locale-select').forEach(sel => {
            sel.addEventListener('change', () => {
                const item = sel.closest('.image-item');
                const badge = item?.querySelector('.section-img-locale-badge');
                const val = sel.value;
                item?.setAttribute('data-img-locale', val);
                if (badge) {
                    badge.textContent = val.toUpperCase();
                    badge.classList.toggle('d-none', val === '');
                }
                applyLocaleFilter();
            });
        });

        function buildLocaleOptions(selectedVal) {
            let html = `<option value="" ${selectedVal === '' ? 'selected' : ''}>🌐 Tất cả ngôn ngữ</option>`;
            supportedLocalesList.forEach(l => {
                html += `<option value="${l.code}" ${selectedVal === l.code ? 'selected' : ''}>Riêng ${l.short}</option>`;
            });
            return html;
        }

        function renderPending() {
            if (!pendingWrap || !pendingGrid) return;
            pendingGrid.innerHTML = '';
            const files = Array.from(dt.files);
            if (files.length === 0) {
                pendingWrap.classList.add('d-none');
                updateCount();
                return;
            }
            pendingWrap.classList.remove('d-none');
            if (pendingCount) pendingCount.textContent = files.length;

            files.forEach((file, idx) => {
                const url = URL.createObjectURL(file);
                const locVal = pendingLocales[idx] ?? '';
                const col = document.createElement('div');
                col.className = 'col-6';
                col.innerHTML = `
                    <div class="border rounded-3 p-2 bg-white h-100 d-flex flex-column gap-1 shadow-sm border-success-subtle">
                        <div class="gallery-thumb-card border-success">
                            <img src="${url}" alt="New" style="height:82px;">
                            <span class="badge bg-success position-absolute top-0 start-0 m-1" style="font-size:9px;">Mới</span>
                            <div class="gallery-thumb-overlay">
                                <button type="button" class="gallery-action-btn btn-zoom btn-preview-lightbox" data-src="${url}" title="Xem lớn">
                                    <i class="ri-zoom-in-line"></i>
                                </button>
                                <button type="button" class="gallery-action-btn btn-del btn-remove-sec-pending" data-idx="${idx}" title="Bỏ chọn">
                                    <i class="ri-close-line"></i>
                                </button>
                            </div>
                        </div>
                        <select name="${localePrefix}[new_image_locales][]" class="form-select form-select-sm section-pending-locale-select" data-idx="${idx}" style="font-size:11px;">
                            ${buildLocaleOptions(locVal)}
                        </select>
                    </div>
                `;
                pendingGrid.appendChild(col);
            });
            updateCount();
        }

        pendingGrid?.addEventListener('change', (e) => {
            const sel = e.target.closest('.section-pending-locale-select');
            if (!sel) return;
            const idx = Number(sel.getAttribute('data-idx'));
            pendingLocales[idx] = sel.value;
        });

        function addFiles(fileList) {
            Array.from(fileList || []).forEach(file => {
                if (file.type.startsWith('image/')) {
                    dt.items.add(file);
                    pendingLocales.push(activeLocale);
                }
            });
            if (input) input.files = dt.files;
            renderPending();
        }

        if (zone && input) {
            zone.addEventListener('click', () => input.click());
            input.addEventListener('change', () => addFiles(input.files));

            ['dragenter', 'dragover'].forEach(evt => {
                zone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    zone.classList.add('is-dragover');
                });
            });
            ['dragleave', 'drop'].forEach(evt => {
                zone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    zone.classList.remove('is-dragover');
                });
            });
            zone.addEventListener('drop', (e) => addFiles(e.dataTransfer?.files));
        }

        pendingGrid?.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-remove-sec-pending');
            if (!btn) return;
            const removeIdx = Number(btn.getAttribute('data-idx'));
            const nextDT = new DataTransfer();
            const nextLocales = [];
            Array.from(dt.files).forEach((f, i) => {
                if (i !== removeIdx) {
                    nextDT.items.add(f);
                    nextLocales.push(pendingLocales[i] ?? '');
                }
            });
            dt.items.clear();
            Array.from(nextDT.files).forEach(f => dt.items.add(f));
            pendingLocales = nextLocales;
            if (input) input.files = dt.files;
            renderPending();
        });

        clearBtn?.addEventListener('click', () => {
            dt.items.clear();
            pendingLocales = [];
            if (input) input.files = dt.files;
            renderPending();
        });
    }

    document.querySelectorAll('.section-media-box').forEach(box => initSectionMediaBox(box));

    // --- Post Main Language Tabs & Dynamic Wards ---
    const mainLangTabs = document.getElementById('post-main-lang-tabs');
    if (mainLangTabs) {
        mainLangTabs.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-post-locale]');
            if (!btn) return;
            const locale = btn.getAttribute('data-post-locale');
            mainLangTabs.querySelectorAll('button[data-post-locale]').forEach(b => b.classList.toggle('active', b === btn));
            document.querySelectorAll('.post-main-pane').forEach(pane => {
                pane.classList.toggle('d-none', pane.getAttribute('data-locale') !== locale);
            });
        });
    }

    const provinceSelect = document.getElementById('post-province-select');
    const wardSelect = document.getElementById('post-ward-select');
    const wardsUrlTemplate = @json(route('admin.provinces.wards', ['province' => '__PROVINCE__']));

    if (provinceSelect && wardSelect) {
        if (typeof window.jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
            jQuery(provinceSelect).select2({
                placeholder: '-- Chọn tỉnh thành --',
                allowClear: true,
                width: '100%',
            });
            jQuery(wardSelect).select2({
                placeholder: '-- Chọn phường xã --',
                allowClear: true,
                width: '100%',
            });
        }

        const handleProvinceChange = async () => {
            const provId = provinceSelect.value;
            wardSelect.innerHTML = '<option value="">-- Chọn phường xã --</option>';
            if (typeof window.jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                jQuery(wardSelect).val('').trigger('change.select2');
            }
            if (!provId) return;

            wardSelect.disabled = true;
            try {
                const url = wardsUrlTemplate.replace('__PROVINCE__', encodeURIComponent(provId));
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Failed');
                const wards = await res.json();
                wards.forEach(w => {
                    const opt = document.createElement('option');
                    opt.value = w.id;
                    opt.textContent = (w.prefix ? w.prefix + ' ' : '') + w.name;
                    wardSelect.appendChild(opt);
                });
            } catch (err) {
                console.error(err);
            } finally {
                wardSelect.disabled = false;
                if (typeof window.jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                    jQuery(wardSelect).trigger('change.select2');
                }
            }
        };

        if (typeof window.jQuery !== 'undefined') {
            jQuery(provinceSelect).on('change', handleProvinceChange);
        } else {
            provinceSelect.addEventListener('change', handleProvinceChange);
        }
    }
});
</script>

<div class="modal fade" id="image-lightbox-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body p-0 text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2 bg-dark bg-opacity-50 rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                <img id="image-lightbox-img" src="" class="img-fluid rounded shadow-lg" style="max-height:85vh;" alt="Preview">
            </div>
        </div>
    </div>
</div>
@endpush
