@extends('admin.layouts.app')

@section('title', 'Quản lý tài khoản người dùng (HCC)')
@section('page_title', 'Quản lý tài khoản người dùng (HCC)')

@section('topbar_actions')
    @if ($selectedConfig && !$userLoadError)
        <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#addSharedUserModal">
            <i class="ri-user-add-line"></i>
            <span>Thêm tài khoản</span>
        </button>
    @endif
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h5 class="card-title mb-1">
                <i class="ri-user-settings-line me-1 text-primary"></i> Danh sách tài khoản người dùng
            </h5>
            <p class="text-muted mb-0 small">
                Quản lý tài khoản đăng nhập từ Database dùng chung
                @if ($selectedConfig)
                    (<code>{{ $selectedConfig->database }}</code>)
                @endif
            </p>
        </div>
    </div>

    <div class="card-body">
        @if ($allConfigs->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="ri-database-2-line fs-1 text-primary d-block mb-2"></i>
                <h5>Chưa có cấu hình DB dùng chung nào</h5>
                <p class="mb-3">Vui lòng thêm cấu hình DB trước khi quản lý tài khoản người dùng.</p>
                <a href="{{ route('admin.shared-db-configs.create') }}" class="btn btn-sm btn-primary">Thêm cấu hình DB</a>
            </div>
        @else
            <form method="GET" action="{{ route('admin.shared-db-users.index') }}" class="row g-2 align-items-end mb-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Database dùng chung</label>
                    <select name="config_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach ($allConfigs as $cfg)
                            <option value="{{ $cfg->id }}" {{ $selectedConfig && $selectedConfig->id === $cfg->id ? 'selected' : '' }}>
                                {{ $cfg->name }} ({{ $cfg->database }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Tìm kiếm</label>
                    <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Tên, Email, SĐT, Mã NV...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Trạng thái</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Tất cả --</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Đã khóa</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ri-search-line me-1"></i> Lọc
                    </button>
                    @if (request()->filled('q') || request()->filled('status'))
                        <a href="{{ route('admin.shared-db-users.index', ['config_id' => $selectedConfig?->id]) }}" class="btn btn-sm btn-light">
                            Đặt lại
                        </a>
                    @endif
                </div>
            </form>

            @if ($userLoadError)
                <div class="alert alert-danger mb-0">
                    <i class="ri-error-warning-line me-1"></i> {{ $userLoadError }}
                </div>
            @elseif ($users && $users->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="ri-user-search-line fs-1 text-muted d-block mb-2"></i>
                    <h5>Không tìm thấy tài khoản nào</h5>
                    <p class="mb-0 small">Thử thay đổi từ khóa tìm kiếm hoặc bộ lọc trạng thái.</p>
                </div>
            @elseif ($users)
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th>Tài khoản / Nhân sự</th>
                                <th>Email &amp; Số điện thoại</th>
                                <th style="width: 110px;" class="text-center">Quyền</th>
                                <th style="width: 145px;">Trạng thái</th>
                                <th class="text-end" style="width: 120px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $u)
                                @php
                                    $isActive = !property_exists($u, 'is_active') || !empty($u->is_active);
                                    $initial = mb_strtoupper(mb_substr((string) ($u->name ?? 'U'), 0, 1));
                                @endphp
                                <tr>
                                    <td class="text-muted">#{{ $u->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                                {{ $initial }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $u->name }}</div>
                                                <div class="small text-muted d-flex flex-wrap gap-1 align-items-center">
                                                    @if (!empty($u->employee_code))
                                                        <span class="badge bg-info-subtle text-info">{{ $u->employee_code }}</span>
                                                    @endif
                                                    @if (!empty($u->job_title) || !empty($u->emp_position))
                                                        <span>{{ $u->job_title ?: $u->emp_position }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <i class="ri-mail-line text-muted me-1"></i>{{ $u->email }}
                                        </div>
                                        @if (!empty($u->phone))
                                            <div class="small text-muted">
                                                <i class="ri-phone-line me-1"></i>{{ $u->phone }}
                                                @if (!empty($u->secondary_phone))
                                                    <span class="ms-1 text-secondary">({{ $u->secondary_phone }})</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (isset($u->permission))
                                            <span class="badge bg-dark-subtle text-dark">Level {{ $u->permission }}</span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (in_array('is_active', $userColumns, true))
                                            <div class="form-check form-switch mb-0">
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input js-toggle-user-status"
                                                    id="user_switch_{{ $u->id }}"
                                                    data-url="{{ route('admin.shared-db-configs.users.toggle-status', [$selectedConfig->id, $u->id], false) }}"
                                                    {{ $isActive ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label" for="user_switch_{{ $u->id }}">
                                                    <span class="badge {{ $isActive ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} js-user-status-label">
                                                        {{ $isActive ? 'Hoạt động' : 'Đã khóa' }}
                                                    </span>
                                                </label>
                                            </div>
                                        @else
                                            <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-soft-warning js-edit-shared-user"
                                            data-action="{{ route('admin.shared-db-configs.users.update', [$selectedConfig->id, $u->id]) }}"
                                            data-name="{{ $u->name ?? '' }}"
                                            data-email="{{ $u->email ?? '' }}"
                                            data-phone="{{ $u->phone ?? '' }}"
                                            data-secondary-phone="{{ $u->secondary_phone ?? '' }}"
                                            data-whatsapp-phone="{{ $u->whatsapp_phone ?? '' }}"
                                            data-job-title="{{ $u->job_title ?? '' }}"
                                            data-permission="{{ $u->permission ?? 3 }}"
                                            data-is-active="{{ $isActive ? '1' : '0' }}"
                                            title="Chỉnh sửa / Đổi mật khẩu"
                                        >
                                            <i class="ri-pencil-line me-1"></i> Sửa
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="small text-muted">
                        Hiển thị {{ $users->firstItem() }}–{{ $users->lastItem() }} / {{ $users->total() }} tài khoản
                    </div>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>

@if ($selectedConfig && !$userLoadError)
<!-- Modal Thêm Tài Khoản DB Dùng Chung -->
<div class="modal fade" id="addSharedUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.shared-db-configs.users.store', $selectedConfig->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Thêm tài khoản vào {{ $selectedConfig->database }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Quyền (Permission)</label>
                        <input type="number" name="permission" class="form-control" value="3" min="1" max="10">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Chức danh</label>
                    <input type="text" name="job_title" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addUserActive" checked>
                    <label class="form-check-label" for="addUserActive">Kích hoạt tài khoản</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-primary">Thêm tài khoản</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sửa Tài Khoản DB Dùng Chung -->
<div class="modal fade" id="editSharedUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editSharedUserForm" action="" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="q" value="{{ request('q') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Chỉnh sửa tài khoản</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editUserName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="editUserEmail" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">SĐT chính</label>
                        <input type="text" name="phone" id="editUserPhone" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">SĐT phụ</label>
                        <input type="text" name="secondary_phone" id="editUserSecondaryPhone" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">WhatsApp</label>
                        <input type="text" name="whatsapp_phone" id="editUserWhatsappPhone" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Quyền (Permission)</label>
                        <input type="number" name="permission" id="editUserPermission" class="form-control" min="1" max="10">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Chức danh</label>
                    <input type="text" name="job_title" id="editUserJobTitle" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Mật khẩu mới <small class="text-muted">(để trống nếu không đổi)</small></label>
                    <input type="password" name="new_password" class="form-control" minlength="6" autocomplete="new-password">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editUserActive">
                    <label class="form-check-label" for="editUserActive">Tài khoản đang hoạt động</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-success">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    document.querySelectorAll('.js-toggle-user-status').forEach(function (el) {
        el.addEventListener('change', async function () {
            const url = this.dataset.url;
            const label = this.closest('.form-check').querySelector('.js-user-status-label');
            try {
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (res.ok && label && data.label) {
                    label.textContent = data.label;
                    label.className = 'badge js-user-status-label ' + (data.is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger');
                } else {
                    throw new Error(data.message || 'Lỗi');
                }
            } catch (e) {
                alert('Không thể cập nhật trạng thái tài khoản.');
                this.checked = !this.checked;
            }
        });
    });

    const editModalEl = document.getElementById('editSharedUserModal');
    const editModal = editModalEl ? new bootstrap.Modal(editModalEl) : null;
    document.querySelectorAll('.js-edit-shared-user').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editSharedUserForm').action = this.dataset.action;
            document.getElementById('editUserName').value = this.dataset.name || '';
            document.getElementById('editUserEmail').value = this.dataset.email || '';
            document.getElementById('editUserPhone').value = this.dataset.phone || '';
            document.getElementById('editUserSecondaryPhone').value = this.dataset.secondaryPhone || '';
            document.getElementById('editUserWhatsappPhone').value = this.dataset.whatsappPhone || '';
            document.getElementById('editUserJobTitle').value = this.dataset.jobTitle || '';
            document.getElementById('editUserPermission').value = this.dataset.permission || 3;
            document.getElementById('editUserActive').checked = this.dataset.isActive === '1';
            editModal?.show();
        });
    });
});
</script>
@endpush
