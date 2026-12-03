@extends('admin.layouts.app')
@section('page_title', 'Cấu hình Website')

@section('topbar_actions')
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Lưu cấu hình</span>
    </button>
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4">
                @include('admin.partials.lang_tabs', [
                    'tabPrefix' => 'setting',
                    'model' => $item,
                    'fields' => [
                        ['name' => 'name', 'label' => 'Tên công ty / Website', 'type' => 'text'],
                        ['name' => 'address', 'label' => 'Địa chỉ văn phòng', 'type' => 'text'],
                        ['name' => 'title', 'label' => 'SEO Title mặc định', 'type' => 'text'],
                        ['name' => 'description', 'label' => 'SEO Description mặc định', 'type' => 'textarea', 'rows' => 2],
                        ['name' => 'header', 'label' => 'Mã nhúng Header', 'type' => 'textarea', 'rows' => 3],
                        ['name' => 'footer', 'label' => 'Mã nhúng Footer', 'type' => 'textarea', 'rows' => 3],
                    ],
                ])
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4">
                <div class="mb-3"><label class="form-label fw-semibold">Hotline</label><input type="text" name="hotline" value="{{ $item->hotline }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Zalo</label><input type="text" name="zalo" value="{{ $item->zalo }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="text" name="email" value="{{ $item->email }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Facebook URL</label><input type="text" name="facebook" value="{{ $item->facebook }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">YouTube URL</label><input type="text" name="youtube" value="{{ $item->youtube }}" class="form-control"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Logo</label>
                    @if($item->img)<div class="mb-2"><img src="{{ asset('data/images/' . $item->img) }}" style="max-height:60px;"></div>@endif
                    <input type="file" name="img" class="form-control" accept="image/*">
                </div>
                <div>
                    <label class="form-label fw-semibold">Favicon</label>
                    @if($item->favicon)<div class="mb-2"><img src="{{ asset('data/images/' . $item->favicon) }}" style="max-height:32px;"></div>@endif
                    <input type="file" name="favicon" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
