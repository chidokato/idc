<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-2">
        <span class="text-muted small">
            Tổng cộng: <strong class="text-dark">{{ $items->total() }}</strong> {{ $type === 'Product' ? 'dự án' : 'bài viết' }}
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th style="width: 85px;">Ảnh</th>
                    <th>Tên (VI)</th>
                    <th>Danh mục</th>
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
                    <tr>
                        <td class="text-muted fw-medium">#{{ $item->id }}</td>
                        <td>
                            @if($item->img)
                                <img src="{{ asset('data/images/' . $item->img) }}" style="height:42px;width:64px;object-fit:cover;border-radius:6px;" class="border">
                            @else
                                <span class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded border" style="height:42px;width:64px;">
                                    <i class="ri-image-line"></i>
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $item->translate('vi')?->name }}</div>
                            <div class="small text-muted">{{ $item->translate('vi')?->slug }}</div>
                        </td>
                        <td class="small">{{ $item->Category?->translate('vi')?->name }}</td>
                        <td data-locale-badges="post:{{ $item->id }}">
                            @foreach($supportedLocaleKeys as $loc)
                                <span class="badge {{ $item->hasTranslation($loc) ? 'bg-success-subtle text-success' : 'bg-light text-muted border' }}" data-locale-badge="{{ $loc }}">{{ strtoupper($loc) }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge {{ $item->status === 'true' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $item->status === 'true' ? 'Hiển thị' : 'Ẩn' }}
                            </span>
                            @if($item->hot === 'true')
                                <span class="badge bg-warning-subtle text-warning">Hot</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                        class="btn btn-sm btn-soft-info d-inline-flex align-items-center gap-1 js-auto-translate-item"
                                        data-model="post"
                                        data-id="{{ $item->id }}"
                                        data-has-all="{{ $hasAllLocales ? '1' : '0' }}"
                                        title="{{ $hasAllLocales ? 'Đã đủ 5 ngôn ngữ (Bấm để dịch lại từ Tiếng Việt)' : 'Tự động dịch sang EN, ZH, KO, JA' }}">
                                    <i class="ri-translate-2"></i>
                                    <span>Dịch</span>
                                </button>
                                <a href="{{ route('admin.posts.edit', $item) }}" class="btn btn-sm btn-soft-primary d-inline-flex align-items-center gap-1" title="Chỉnh sửa">
                                    <i class="ri-pencil-line"></i>
                                    <span>Sửa</span>
                                </a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $item) }}" class="d-inline" data-confirm="Xóa bài viết này?">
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
                            Không tìm thấy dữ liệu phù hợp với bộ lọc.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $items->links() }}
    </div>
</div>
