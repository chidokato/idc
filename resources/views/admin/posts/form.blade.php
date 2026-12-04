@extends('admin.layouts.app')
@section('page_title', $item->exists ? 'Chỉnh sửa ' . ($type === 'Product' ? 'Dự án' : 'Tin tức') : 'Thêm mới ' . ($type === 'Product' ? 'Dự án' : 'Tin tức'))

@push('styles')
<style>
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
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ $item->exists ? route('admin.posts.update', $item) : route('admin.posts.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <input type="hidden" name="sort_by" value="{{ $type }}">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <h6 class="fw-bold mb-3">Nội dung chính (5 ngôn ngữ)</h6>
                @include('admin.partials.lang_tabs', [
                    'tabPrefix' => 'post_main',
                    'model' => $item,
                    'fields' => array_filter([
                        ['name' => 'name', 'label' => 'Tiêu đề / Tên', 'type' => 'text'],
                        ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text'],
                        $type === 'Product' ? ['name' => 'address', 'label' => 'Địa chỉ', 'type' => 'text'] : null,
                        ['name' => 'detail', 'label' => 'Mô tả ngắn', 'type' => 'textarea', 'rows' => 3],
                        ['name' => 'content', 'label' => 'Nội dung chi tiết', 'type' => 'textarea', 'class' => 'rich-editor', 'rows' => 6],
                        ['name' => 'title', 'label' => 'SEO Title', 'type' => 'text'],
                        ['name' => 'description', 'label' => 'SEO Description', 'type' => 'textarea', 'rows' => 2],
                    ]),
                ])
            </div>

            @if($type === 'Product')
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0">Các mục nội dung (Sections - 5 ngôn ngữ)</h6>
                        <button type="button" class="btn btn-success btn-sm btn-add-section">
                            <i class="ri-add-line align-bottom me-1"></i> Thêm Section
                        </button>
                    </div>

                    <div id="sections-list">
                        @if($item->exists)
                            @foreach($item->Section->sortBy('stt') as $sec)
                                <div class="border rounded p-3 mb-3 bg-light bg-opacity-50 section-item" data-section-id="{{ $sec->id }}">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                        <span class="fw-semibold">
                                            Section #{{ $sec->id }}
                                            @if($sec->translate('vi')?->tab)
                                                — <span class="text-primary">{{ $sec->translate('vi')->tab }}</span>
                                            @endif
                                        </span>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <div class="input-group input-group-sm" style="width:110px;">
                                                <span class="input-group-text">STT</span>
                                                <input type="number" name="sections[{{ $sec->id }}][stt]" value="{{ $sec->stt }}" class="form-control">
                                            </div>
                                            <select name="sections[{{ $sec->id }}][status]" class="form-select form-select-sm" style="width:130px;">
                                                <option value="1" {{ (int) $sec->status === 1 ? 'selected' : '' }}>Kiểu 1</option>
                                                <option value="2" {{ (int) $sec->status === 2 ? 'selected' : '' }}>Kiểu 2</option>
                                                <option value="3" {{ (int) $sec->status === 3 ? 'selected' : '' }}>Mặt bằng</option>
                                                <option value="0" {{ (int) $sec->status === 0 ? 'selected' : '' }}>Ẩn</option>
                                            </select>
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm btn-delete-section"
                                                    data-url="{{ route('admin.posts.sections.destroy', $sec->id) }}">
                                                <i class="ri-delete-bin-line"></i> Xóa section
                                            </button>
                                        </div>
                                    </div>

                                    @include('admin.partials.lang_tabs', [
                                        'tabPrefix' => 'sec_' . $sec->id,
                                        'namePrefix' => 'sections[' . $sec->id . '][translations]',
                                        'model' => $sec,
                                        'fields' => [
                                            ['name' => 'tab', 'label' => 'Tên Tab', 'type' => 'text'],
                                            ['name' => 'heading', 'label' => 'Tiêu đề mục', 'type' => 'text'],
                                            ['name' => 'content', 'label' => 'Nội dung', 'type' => 'textarea', 'class' => 'rich-editor', 'rows' => 4],
                                        ],
                                    ])

                                    <div class="mt-3 pt-3 border-top">
                                        <label class="form-label fw-semibold small">Hình ảnh Section</label>
                                        <input type="file" name="sections[{{ $sec->id }}][images][]" class="form-control form-control-sm mb-2" accept="image/*" multiple>

                                        @if($sec->Images->count() > 0)
                                            <div class="row g-2 mt-1">
                                                @foreach($sec->Images as $img)
                                                    <div class="col-6 col-md-4 col-lg-3 image-item">
                                                        <div class="border rounded p-2 bg-white h-100 d-flex flex-column gap-2">
                                                            <div class="position-relative">
                                                                <img src="{{ asset('data/images/' . $img->img) }}"
                                                                     class="img-fluid rounded w-100"
                                                                     style="height:90px; object-fit:cover;">
                                                                <button type="button"
                                                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 px-1 py-0 btn-delete-image"
                                                                        data-url="{{ route('admin.posts.images.destroy', $img->id) }}"
                                                                        title="Xóa ảnh">
                                                                    <i class="ri-close-line"></i>
                                                                </button>
                                                            </div>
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
                            @endforeach
                        @endif
                    </div>

                    <div id="new-sections-container"></div>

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
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tỉnh / Thành phố</label>
                        <select name="province_id" class="form-select">
                            <option value="">-- Chọn tỉnh thành --</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov->id }}" {{ $item->province_id == $prov->id ? 'selected' : '' }}>{{ $prov->translate('vi')?->name }}</option>
                            @endforeach
                        </select>
                    </div>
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
    <div class="border rounded p-3 mb-3 bg-light bg-opacity-50 section-item">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <span class="fw-semibold text-success">Section mới</span>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width:110px;">
                    <span class="input-group-text">STT</span>
                    <input type="number" name="new_sections[__INDEX__][stt]" value="0" class="form-control">
                </div>
                <select name="new_sections[__INDEX__][status]" class="form-select form-select-sm" style="width:130px;">
                    <option value="1" selected>Kiểu 1</option>
                    <option value="2">Kiểu 2</option>
                    <option value="3">Mặt bằng</option>
                    <option value="0">Ẩn</option>
                </select>
                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-new-section">
                    <i class="ri-close-line"></i> Xóa
                </button>
            </div>
        </div>

        @include('admin.partials.lang_tabs', [
            'tabPrefix' => 'new_sec___INDEX__',
            'namePrefix' => 'new_sections[__INDEX__][translations]',
            'model' => null,
            'fields' => [
                ['name' => 'tab', 'label' => 'Tên Tab', 'type' => 'text'],
                ['name' => 'heading', 'label' => 'Tiêu đề mục', 'type' => 'text'],
                ['name' => 'content', 'label' => 'Nội dung', 'type' => 'textarea', 'class' => 'rich-editor-dynamic', 'rows' => 4],
            ],
        ])

        <div class="mt-3 pt-3 border-top">
            <label class="form-label fw-semibold small">Hình ảnh Section</label>
            <input type="file" name="new_sections[__INDEX__][images][]" class="form-control form-control-sm" accept="image/*" multiple>
        </div>
    </div>
</template>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const template = document.getElementById('new-section-template');
    const newContainer = document.getElementById('new-sections-container');
    let newSectionIndex = 0;

    document.querySelectorAll('.btn-add-section').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!template || !newContainer) return;
            const html = template.innerHTML.replace(/__INDEX__/g, newSectionIndex++);
            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const node = wrapper.firstElementChild;
            newContainer.appendChild(node);

            node.querySelectorAll('textarea.rich-editor-dynamic').forEach(el => {
                if (typeof window.initRichEditor === 'function') {
                    window.initRichEditor(el);
                }
            });
        });
    });

    document.addEventListener('click', async function (e) {
        const removeNewBtn = e.target.closest('.btn-remove-new-section');
        if (removeNewBtn) {
            removeNewBtn.closest('.section-item')?.remove();
            return;
        }

        const deleteSecBtn = e.target.closest('.btn-delete-section');
        if (deleteSecBtn) {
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
                        itemEl.remove();
                        updateGalleryCountBadge();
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
