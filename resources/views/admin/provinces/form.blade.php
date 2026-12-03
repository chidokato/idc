@extends('admin.layouts.app')
@section('page_title', 'Sửa Tỉnh / Thành phố')

@section('topbar_actions')
    <a href="{{ route('admin.provinces.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-arrow-left-line"></i>
        <span>Quay lại</span>
    </a>
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Lưu lại</span>
    </button>
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ route('admin.provinces.update', $item) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4">
                @include('admin.partials.lang_tabs', [
                    'tabPrefix' => 'prov',
                    'model' => $item,
                    'fields' => [
                        ['name' => 'name', 'label' => 'Tên tỉnh thành', 'type' => 'text'],
                        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ],
                ])
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ảnh đại diện</label>
                    @if($item->img)
                        <div class="mb-2"><img src="{{ asset('data/images/' . $item->img) }}" class="img-fluid rounded"></div>
                    @endif
                    <input type="file" name="img" class="form-control" accept="image/*">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="home" id="homeSw" {{ $item->home === 'true' ? 'checked' : '' }}>
                    <label class="form-check-label" for="homeSw">Hiển thị ở Trang chủ</label>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
