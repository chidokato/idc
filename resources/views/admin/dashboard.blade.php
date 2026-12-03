@extends('admin.layouts.app')

@section('page_title', 'Dashboard')

@section('topbar_actions')
    <a href="{{ route('admin.posts.create', ['type' => 'Product']) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-add-circle-line"></i>
        <span>Thêm dự án</span>
    </a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Dự án BĐS</div>
            <div class="fs-3 fw-bold">{{ $stats['projects'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Tin tức</div>
            <div class="fs-3 fw-bold">{{ $stats['news'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Danh mục / Menu / Slider</div>
            <div class="fs-3 fw-bold">{{ $stats['categories'] }} / {{ $stats['menus'] }} / {{ $stats['sliders'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Khách hàng liên hệ</div>
            <div class="fs-3 fw-bold">{{ $stats['customers'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span>Bài viết / Dự án mới nhất</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tên (VI)</th>
                            <th>Loại</th>
                            <th>Ngôn ngữ đã dịch</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPosts as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td class="fw-semibold">{{ $p->translate('vi')?->name }}</td>
                                <td><span class="badge bg-secondary">{{ $p->sort_by }}</span></td>
                                <td>
                                    @foreach(array_keys(supported_locales()) as $loc)
                                        <span class="badge {{ $p->hasTranslation($loc) ? 'bg-success' : 'bg-light text-muted border' }}">{{ strtoupper($loc) }}</span>
                                    @endforeach
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.posts.edit', $p) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Khách hàng mới liên hệ</div>
            <div class="list-group list-group-flush">
                @forelse($recentCustomers as $c)
                    <div class="list-group-item">
                        <div class="fw-semibold">{{ $c->name }} - {{ $c->phone }}</div>
                        <div class="small text-muted text-truncate">{{ $c->content }}</div>
                    </div>
                @empty
                    <div class="list-group-item text-muted small">Chưa có liên hệ nào.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
