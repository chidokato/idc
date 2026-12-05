@extends('admin.layouts.app')

@section('title', 'Cấu hình Link Phần mềm SSO')
@section('page_title', 'Cấu hình Link Phần mềm SSO')

@section('topbar_actions')
    <a href="{{ route('sso.apps') }}" target="_blank" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-external-link-line"></i>
        <span>Xem trang /sso/apps</span>
    </a>
    <button type="button" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#addSsoAppModal">
        <i class="ri-add-circle-line"></i>
        <span>Thêm phần mềm</span>
    </button>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h5 class="card-title mb-1">
                <i class="ri-apps-2-line me-1 text-primary"></i> Danh sách phần mềm trên cổng SSO
            </h5>
            <p class="text-muted mb-0 small">
                Quản lý đường dẫn (URL), tên hiển thị, icon, màu sắc và trạng thái hiển thị các phần mềm tại trang <code>/sso/apps</code>.
            </p>
        </div>
    </div>

    <div class="card-body">
        @if ($apps->isEmpty())
            <div class="text-center py-5 text-muted">
                <div class="mb-2 text-primary fs-1">
                    <i class="ri-apps-2-line"></i>
                </div>
                <h5>Chưa có phần mềm SSO nào</h5>
                <p class="text-muted mb-3">Thêm phần mềm để hiển thị trên trang chọn ứng dụng <code>/sso/apps</code>.</p>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSsoAppModal">
                    <i class="ri-add-line me-1"></i> Thêm phần mềm đầu tiên
                </button>
            </div>
        @else
            <form action="{{ route('admin.sso-apps.update-all') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 76px;">Thứ tự</th>
                                <th style="width: 100px;">Mã (Key)</th>
                                <th style="width: 220px;">Tên phần mềm &amp; Nhãn</th>
                                <th style="min-width: 260px;">Link URL gốc &amp; Callback</th>
                                <th style="min-width: 220px;">Mô tả</th>
                                <th style="width: 165px;">Icon &amp; Màu</th>
                                <th style="width: 105px;" class="text-center">Chỉ xem web</th>
                                <th style="width: 85px;" class="text-center">Hiển thị</th>
                                <th style="width: 65px;" class="text-center">Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($apps as $app)
                                <tr>
                                    <td>
                                        <input type="number" name="apps[{{ $app->id }}][sort_order]" class="form-control form-control-sm" value="{{ $app->sort_order }}">
                                    </td>
                                    <td>
                                        <span class="badge bg-dark">{{ $app->app_key }}</span>
                                    </td>
                                    <td>
                                        <input type="text" name="apps[{{ $app->id }}][name]" class="form-control form-control-sm mb-1 fw-semibold" value="{{ $app->name }}" placeholder="Tên hiển thị" required>
                                        <input type="text" name="apps[{{ $app->id }}][short]" class="form-control form-control-sm" value="{{ $app->short }}" placeholder="Tên ngắn" required>
                                    </td>
                                    <td>
                                        <input type="url" name="apps[{{ $app->id }}][url]" class="form-control form-control-sm mb-1" value="{{ $app->url }}" placeholder="https://..." required>
                                        <input type="text" name="apps[{{ $app->id }}][callback_path]" class="form-control form-control-sm text-muted" value="{{ $app->callback_path }}" placeholder="/sso/callback">
                                    </td>
                                    <td>
                                        <textarea name="apps[{{ $app->id }}][description]" class="form-control form-control-sm" rows="2">{{ $app->description }}</textarea>
                                    </td>
                                    <td>
                                        <input type="text" name="apps[{{ $app->id }}][icon]" class="form-control form-control-sm mb-1" value="{{ $app->icon }}" placeholder="fa-solid fa-cube">
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="color" name="apps[{{ $app->id }}][color]" class="form-control form-control-color form-control-sm" value="{{ $app->color }}" title="Chọn màu">
                                            <small class="text-muted">{{ $app->color }}</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block mb-0">
                                            <input class="form-check-input" type="checkbox" name="apps[{{ $app->id }}][is_direct_link]" value="1" title="Chỉ mở link website trực tiếp, không qua SSO login" {{ $app->is_direct_link ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block mb-0">
                                            <input class="form-check-input" type="checkbox" name="apps[{{ $app->id }}][is_active]" value="1" {{ $app->is_active ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Xóa phần mềm"
                                                onclick="window.showAdminConfirm('Xóa phần mềm {{ addslashes($app->name) }}?', function(){ document.getElementById('del-app-{{ $app->id }}').submit(); });">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="ri-save-line me-1"></i> Lưu cấu hình tất cả phần mềm
                    </button>
                </div>
            </form>

            @foreach($apps as $app)
                <form id="del-app-{{ $app->id }}" action="{{ route('admin.sso-apps.destroy', $app->id) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </div>
</div>

{{-- Modal thêm phần mềm mới --}}
<div class="modal fade" id="addSsoAppModal" tabindex="-1" aria-labelledby="addSsoAppModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.sso-apps.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addSsoAppModalLabel">Thêm phần mềm vào cổng SSO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Mã định danh (app_key) <span class="text-danger">*</span></label>
                    <input type="text" name="app_key" class="form-control" placeholder="VD: voice, hrm, erp..." required>
                </div>
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label small fw-semibold">Tên phần mềm <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="VD: Indochine Voice" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label small fw-semibold">Tên ngắn <span class="text-danger">*</span></label>
                        <input type="text" name="short" class="form-control" placeholder="VD: Voice" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">URL gốc <span class="text-danger">*</span></label>
                    <input type="url" name="url" class="form-control" placeholder="https://voice.indochinerealestate.vn" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Callback Path</label>
                    <input type="text" name="callback_path" class="form-control" value="/sso/callback">
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_direct_link" value="1" id="addAppDirectLink">
                        <label class="form-check-label small fw-semibold" for="addAppDirectLink">
                            Chỉ xem website (mở thẳng URL gốc, không đăng nhập SSO)
                        </label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Mô tả</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label small fw-semibold">Icon (FontAwesome)</label>
                        <input type="text" name="icon" class="form-control" value="fa-solid fa-cube">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Màu sắc</label>
                        <input type="color" name="color" class="form-control form-control-color w-100" value="#1a2c5e">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-primary">Thêm phần mềm</button>
            </div>
        </form>
    </div>
</div>
@endsection
