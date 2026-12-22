@extends('admin.layouts.app')
@section('page_title', 'Quản lý Danh mục')

@section('topbar_actions')
    <button type="button"
            class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 js-auto-translate-bulk"
            data-model="category"
            data-label="danh mục"
            title="Tự động dịch tất cả danh mục chưa đủ 5 ngôn ngữ">
        <i class="ri-translate-2"></i>
        <span>Dịch tự động</span>
    </button>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-add-circle-line"></i>
        <span>Thêm danh mục</span>
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text" id="catSearchInput" class="form-control border-start-0 ps-0" placeholder="Tìm nhanh theo tên danh mục...">
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <select id="catTypeFilter" class="form-select">
                    <option value="">-- Tất cả loại --</option>
                    @foreach($items->pluck('sort_by')->filter()->unique() as $sortBy)
                        <option value="{{ $sortBy }}">{{ $sortBy }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-2">
        <span class="text-muted small">
            Tổng cộng: <strong class="text-dark">{{ $items->count() }}</strong> danh mục (5 ngôn ngữ)
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="categoriesTable">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Tên (VI)</th>
                    <th>Slug (VI / EN)</th>
                    <th>Loại</th>
                    <th>Ngôn ngữ</th>
                    <th>Trạng thái</th>
                    <th class="text-end" style="width: 220px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @php $supportedLocaleKeys = array_keys(supported_locales()); @endphp
                @forelse($items as $item)
                    @php
                        $hasAllLocales = collect($supportedLocaleKeys)->every(fn($l) => $item->hasTranslation($l));
                    @endphp
                    <tr data-name="{{ mb_strtolower($item->translate('vi')?->name ?? '') }}" data-type="{{ $item->sort_by }}">
                        <td class="text-muted fw-medium">#{{ $item->id }}</td>
                        <td class="fw-semibold text-dark">{{ $item->translate('vi')?->name }}</td>
                        <td class="small text-muted" data-slug-pair="category:{{ $item->id }}">{{ $item->translate('vi')?->slug }} / {{ $item->translate('en')?->slug }}</td>
                        <td><span class="badge bg-info-subtle text-info">{{ $item->sort_by }}</span></td>
                        <td data-locale-badges="category:{{ $item->id }}">
                            @foreach($supportedLocaleKeys as $loc)
                                <span class="badge {{ $item->hasTranslation($loc) ? 'bg-success-subtle text-success' : 'bg-light text-muted border' }}" data-locale-badge="{{ $loc }}">{{ strtoupper($loc) }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge {{ $item->status === 'true' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $item->status === 'true' ? 'Hiển thị' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                        class="btn btn-sm btn-soft-info d-inline-flex align-items-center gap-1 js-auto-translate-item"
                                        data-model="category"
                                        data-id="{{ $item->id }}"
                                        data-has-all="{{ $hasAllLocales ? '1' : '0' }}"
                                        title="{{ $hasAllLocales ? 'Đã đủ 5 ngôn ngữ (Bấm để dịch lại từ Tiếng Việt)' : 'Tự động dịch sang EN, ZH, KO, JA' }}">
                                    <i class="ri-translate-2"></i>
                                    <span>Dịch</span>
                                </button>
                                <a href="{{ route('admin.categories.edit', $item) }}" class="btn btn-sm btn-soft-primary d-inline-flex align-items-center gap-1" title="Chỉnh sửa">
                                    <i class="ri-pencil-line"></i>
                                    <span>Sửa</span>
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $item) }}" class="d-inline" data-confirm="Xóa danh mục này?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger d-inline-flex align-items-center gap-1" title="Xóa">
                                        <i class="ri-delete-bin-line"></i>
                                        <span>Xóa</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                            Chưa có danh mục nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('catSearchInput');
    const typeSel = document.getElementById('catTypeFilter');
    const rows = document.querySelectorAll('#categoriesTable tbody tr[data-name]');

    function filterRows() {
        const q = (search?.value || '').trim().toLowerCase();
        const t = typeSel?.value || '';
        rows.forEach(function (tr) {
            const matchName = q === '' || tr.dataset.name.includes(q);
            const matchType = t === '' || tr.dataset.type === t;
            tr.style.display = (matchName && matchType) ? '' : 'none';
        });
    }

    search?.addEventListener('input', filterRows);
    typeSel?.addEventListener('change', filterRows);
});
</script>
@endpush
