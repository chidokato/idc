@extends('admin.layouts.app')

@section('title', 'Chỉnh sửa cấu hình DB dùng chung')
@section('page_title', 'Chỉnh sửa cấu hình DB dùng chung')

@section('topbar_actions')
    <a href="{{ route('admin.shared-db-configs.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-arrow-left-line"></i>
        <span>Quay lại</span>
    </a>
    <button type="button" id="btnTestFormConnection" class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-plug-line"></i>
        <span>Kiểm tra kết nối</span>
    </button>
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Cập nhật cấu hình</span>
    </button>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">
            <i class="ri-database-2-line me-1 text-primary"></i> Chỉnh sửa: {{ $config->name }}
        </h5>
    </div>
    <div class="card-body">
        <form id="admin-main-form" action="{{ route('admin.shared-db-configs.update', $config) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.shared_db_configs._form')
        </form>
    </div>
</div>
@endsection
