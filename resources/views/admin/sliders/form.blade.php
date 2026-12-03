@extends('admin.layouts.app')
@section('page_title', $item->exists ? 'Sửa Slider' : 'Thêm Slider')

@section('topbar_actions')
    <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-arrow-left-line"></i>
        <span>Quay lại</span>
    </a>
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Lưu lại</span>
    </button>
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ $item->exists ? route('admin.sliders.update', $item) : route('admin.sliders.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4">
                @include('admin.partials.lang_tabs', [
                    'tabPrefix' => 'slider',
                    'model' => $item,
                    'fields' => [
                        ['name' => 'name', 'label' => 'Tiêu đề', 'type' => 'text'],
                        ['name' => 'note', 'label' => 'Ghi chú', 'type' => 'text'],
                        ['name' => 'content', 'label' => 'Mô tả', 'type' => 'textarea', 'rows' => 3],
                    ],
                ])
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4">
                <div>
                    <label class="form-label fw-semibold">Ảnh Banner</label>
                    @if($item->img)
                        <div class="mb-2"><img src="{{ asset('data/images/' . $item->img) }}" class="img-fluid rounded"></div>
                    @endif
                    <input type="file" name="img" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
