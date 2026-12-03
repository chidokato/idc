@extends('admin.layouts.app')
@section('page_title', $item->exists ? 'Sửa Menu' : 'Thêm Menu')

@section('topbar_actions')
    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-arrow-left-line"></i>
        <span>Quay lại</span>
    </a>
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Lưu lại</span>
    </button>
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ $item->exists ? route('admin.menus.update', $item) : route('admin.menus.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4">
                @include('admin.partials.lang_tabs', [
                    'tabPrefix' => 'menu',
                    'model' => $item,
                    'fields' => [
                        ['name' => 'name', 'label' => 'Tên menu', 'type' => 'text'],
                        ['name' => 'slug', 'label' => 'Slug / Đường dẫn', 'type' => 'text'],
                    ],
                ])
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Menu cha</label>
                    <select name="parent" class="form-select">
                        <option value="0">-- Gốc --</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" {{ $item->parent == $p->id ? 'selected' : '' }}>{{ $p->translate('vi')?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label fw-semibold">Thứ tự hiển thị</label>
                    <input type="number" name="view" value="{{ $item->view ?? 0 }}" class="form-control">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
