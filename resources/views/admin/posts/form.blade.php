@extends('admin.layouts.app')
@section('page_title', $item->exists ? 'Chỉnh sửa ' . ($type === 'Product' ? 'Dự án' : 'Tin tức') : 'Thêm mới ' . ($type === 'Product' ? 'Dự án' : 'Tin tức'))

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

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ảnh đại diện</label>
                    @if($item->img)
                        <div class="mb-2"><img src="{{ asset('data/images/' . $item->img) }}" class="img-fluid rounded" style="max-height:150px;"></div>
                    @endif
                    <input type="file" name="img" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Thêm ảnh Gallery</label>
                    <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                    @if($item->exists)
                        @php $galleryImages = $item->Images->whereNull('section_id'); @endphp
                        @if($galleryImages->count() > 0)
                            <div class="row g-2 mt-2">
                                @foreach($galleryImages as $gImg)
                                    <div class="col-4 image-item">
                                        <div class="position-relative border rounded p-1 bg-light">
                                            <img src="{{ asset('data/images/' . $gImg->img) }}" class="img-fluid rounded w-100" style="height:64px; object-fit:cover;">
                                            <button type="button"
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 px-1 py-0 btn-delete-image"
                                                    data-url="{{ route('admin.posts.images.destroy', $gImg->id) }}"
                                                    title="Xóa ảnh">
                                                <i class="ri-close-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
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
                if (typeof ClassicEditor !== 'undefined') {
                    ClassicEditor.create(el).catch(() => {});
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
                deleteImgBtn.closest('.image-item')?.remove();
            } catch (err) {
                deleteImgBtn.disabled = false;
                alert('Không thể xóa ảnh. Vui lòng thử lại.');
            }
        }
    });
});
</script>
@endpush
