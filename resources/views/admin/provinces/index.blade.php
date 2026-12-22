@extends('admin.layouts.app')
@section('page_title', 'Tỉnh / Thành phố')

@section('topbar_actions')
    <button type="button"
            class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 js-auto-translate-bulk"
            data-model="province"
            data-label="tỉnh / thành phố"
            title="Tự động dịch tất cả tỉnh / thành phố chưa đủ 5 ngôn ngữ">
        <i class="ri-translate-2"></i>
        <span>Dịch tự động</span>
    </button>
@endsection

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text" id="provSearchInput" class="form-control border-start-0 ps-0" placeholder="Tìm nhanh theo tên tỉnh / thành phố...">
                </div>
            </div>
            <div class="col-12 col-md-4 col-lg-3">
                <select id="provHomeFilter" class="form-select">
                    <option value="">-- Tất cả --</option>
                    <option value="true">Hiển thị Trang chủ</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-2">
        <span class="text-muted small">
            Tổng cộng: <strong class="text-dark">{{ $items->count() }}</strong> tỉnh / thành phố
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="provincesTable">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th style="width: 80px;">Ảnh</th>
                    <th>Tên (VI)</th>
                    <th>Trang chủ</th>
                    <th>Ngôn ngữ</th>
                    <th class="text-end" style="width: 170px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @php $supportedLocaleKeys = array_keys(supported_locales()); @endphp
                @forelse($items as $item)
                    @php
                        $hasAllLocales = collect($supportedLocaleKeys)->every(fn($l) => $item->hasTranslation($l));
                    @endphp
                    <tr data-name="{{ mb_strtolower($item->translate('vi')?->name ?? '') }}" data-home="{{ $item->home === 'true' ? 'true' : 'false' }}">
                        <td class="text-muted fw-medium">#{{ $item->id }}</td>
                        <td>
                            @if($item->img)
                                <img src="{{ asset('data/images/' . $item->img) }}" style="height:36px;width:54px;object-fit:cover;border-radius:6px;" class="border">
                            @else
                                <span class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded border" style="height:36px;width:54px;">
                                    <i class="ri-map-pin-line"></i>
                                </span>
                            @endif
                        </td>
                        <td class="fw-semibold text-dark">{{ $item->translate('vi')?->name }}</td>
                        <td>
                            @if($item->home === 'true')
                                <span class="badge bg-success-subtle text-success">Hiển thị Home</span>
                            @else
                                <span class="badge bg-light text-muted border">Không</span>
                            @endif
                        </td>
                        <td data-locale-badges="province:{{ $item->id }}">
                            @foreach($supportedLocaleKeys as $loc)
                                <span class="badge {{ $item->hasTranslation($loc) ? 'bg-success-subtle text-success' : 'bg-light text-muted border' }}" data-locale-badge="{{ $loc }}">{{ strtoupper($loc) }}</span>
                            @endforeach
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                        class="btn btn-sm btn-soft-info d-inline-flex align-items-center gap-1 js-auto-translate-item"
                                        data-model="province"
                                        data-id="{{ $item->id }}"
                                        data-has-all="{{ $hasAllLocales ? '1' : '0' }}"
                                        title="{{ $hasAllLocales ? 'Đã đủ 5 ngôn ngữ (Bấm để dịch lại từ Tiếng Việt)' : 'Tự động dịch sang EN, ZH, KO, JA' }}">
                                    <i class="ri-translate-2"></i>
                                    <span>Dịch</span>
                                </button>
                                <a href="{{ route('admin.provinces.edit', $item) }}" class="btn btn-sm btn-soft-primary d-inline-flex align-items-center gap-1" title="Chỉnh sửa">
                                    <i class="ri-pencil-line"></i>
                                    <span>Sửa</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                            Chưa có dữ liệu tỉnh / thành phố.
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
    const search = document.getElementById('provSearchInput');
    const homeSel = document.getElementById('provHomeFilter');
    const rows = document.querySelectorAll('#provincesTable tbody tr[data-name]');

    function filterRows() {
        const q = (search?.value || '').trim().toLowerCase();
        const h = homeSel?.value || '';
        rows.forEach(function (tr) {
            const matchName = q === '' || tr.dataset.name.includes(q);
            const matchHome = h === '' || tr.dataset.home === h;
            tr.style.display = (matchName && matchHome) ? '' : 'none';
        });
    }

    search?.addEventListener('input', filterRows);
    homeSel?.addEventListener('change', filterRows);
});
</script>
@endpush
