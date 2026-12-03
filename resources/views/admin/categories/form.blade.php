@extends('admin.layouts.app')
@section('page_title', $item->exists ? 'Sửa Danh mục' : 'Thêm Danh mục')

@section('topbar_actions')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-arrow-left-line"></i>
        <span>Quay lại</span>
    </a>
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Lưu lại</span>
    </button>
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ $item->exists ? route('admin.categories.update', $item) : route('admin.categories.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4">
                @include('admin.partials.lang_tabs', [
                    'tabPrefix' => 'cat',
                    'model' => $item,
                    'fields' => [
                        ['name' => 'name', 'label' => 'Tên danh mục', 'type' => 'text'],
                        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                        ['name' => 'content', 'label' => 'Nội dung', 'type' => 'textarea', 'class' => 'rich-editor', 'rows' => 5],
                        ['name' => 'title', 'label' => 'SEO Title', 'type' => 'text'],
                        ['name' => 'description', 'label' => 'SEO Description', 'type' => 'textarea', 'rows' => 2],
                    ],
                ])
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Loại</label>
                    <select name="sort_by" class="form-select">
                        <option value="Product" {{ $item->sort_by === 'Product' ? 'selected' : '' }}>Product (Dự án)</option>
                        <option value="News" {{ $item->sort_by === 'News' ? 'selected' : '' }}>News (Tin tức)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Danh mục cha</label>
                    <select name="parent" class="form-select">
                        <option value="0">-- Gốc --</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" {{ $item->parent == $p->id ? 'selected' : '' }}>{{ $p->translate('vi')?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Thứ tự</label>
                    <input type="number" name="view" value="{{ $item->view ?? 0 }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ảnh đại diện</label>
                    @if($item->img)
                        <div class="mb-2"><img src="{{ asset('data/category/800/' . $item->img) }}" class="img-thumbnail" style="max-height:120px;"></div>
                    @endif
                    <input type="file" name="img" class="form-control" accept="image/*">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" {{ ($item->status ?? 'true') === 'true' ? 'checked' : '' }}>
                    <label class="form-check-label" for="statusSwitch">Hiển thị</label>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
