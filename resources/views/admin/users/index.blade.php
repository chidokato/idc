@extends('admin.layouts.app')

@section('title', 'Quản lý tài khoản người dùng')
@section('page_title', 'Quản lý tài khoản người dùng')

@section('topbar_actions')
    <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="ri-user-add-line"></i>
        <span>Thêm tài khoản</span>
    </button>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h5 class="card-title mb-1">
                <i class="ri-user-settings-line me-1 text-primary"></i> Danh sách tài khoản hệ thống
            </h5>
            <p class="text-muted mb-0 small">
                Quản lý tài khoản người dùng lưu trên bảng <code>users</code> của hệ thống hiện tại.
            </p>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end mb-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Tìm kiếm</label>
                <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Tên, Email, SĐT, Mã NV...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Quyền</label>
                <select name="permission" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="1" {{ request('permission') === '1' ? 'selected' : '' }}>Level 1 (Admin)</option>
                    <option value="2" {{ request('permission') === '2' ? 'selected' : '' }}>Level 2</option>
                    <option value="3" {{ request('permission') === '3' ? 'selected' : '' }}>Level 3 (Quản lý)</option>
                    <option value="6" {{ request('permission') === '6' ? 'selected' : '' }}>Level 6 (Nhân viên)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Trạng thái</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Đã khóa</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="ri-search-line me-1"></i> Lọc
                </button>
                @if (request()->filled('q') || request()->filled('status') || request()->filled('permission'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light">
                        Đặt lại
                    </a>
                @endif
            </div>
        </form>

        @if ($users->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="ri-user-search-line fs-1 text-muted d-block mb-2"></i>
                <h5>Không tìm thấy tài khoản nào</h5>
                <p class="mb-0 small">Thử thay đổi từ khóa tìm kiếm hoặc bộ lọc.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Tài khoản</th>
                            <th>Email &amp; Số điện thoại</th>
                            <th style="width: 120px;" class="text-center">Quyền</th>
                            <th style="width: 145px;">Trạng thái</th>
                            <th class="text-end" style="width: 140px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            @php
                                $displayName = $u->yourname ?: ($u->name ?: 'Chưa đặt tên');
                                $isActive = $u->status === 'active';
                                $initial = mb_strtoupper(mb_substr($displayName, 0, 1));
                            @endphp
                            <tr>
                                <td class="text-muted">#{{ $u->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if (!empty($u->avatar))
                                            <img src="{{ $u->avatar }}" alt="{{ $displayName }}" class="rounded-circle flex-shrink-0" style="width: 36px; height: 36px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                                {{ $initial }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $displayName }}</div>
                                            @if (!empty($u->employee_code))
                                                <span class="badge bg-info-subtle text-info">{{ $u->employee_code }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="ri-mail-line text-muted me-1"></i>{{ $u->email }}
                                    </div>
                                    @if (!empty($u->secondary_email))
                                        <div class="small text-muted">
                                            <i class="ri-mail-send-line me-1"></i>{{ $u->secondary_email }}
                                        </div>
                                    @endif
                                    @if (!empty($u->phone))
                                        <div class="small text-muted">
                                            <i class="ri-phone-line me-1"></i>{{ $u->phone }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ (int) $u->permission <= 3 ? 'bg-primary-subtle text-primary' : 'bg-dark-subtle text-dark' }}">
                                        Level {{ $u->permission ?? 6 }}
                                    </span>
                                </td>
                                <td>
                                    <div class="form-check form-switch mb-0">
                                        <input
                                            type="checkbox"
                                            class="form-check-input js-toggle-user-status"
                                            id="user_switch_{{ $u->id }}"
                                            data-url="{{ route('admin.users.toggle-status', $u, false) }}"
                                            {{ $isActive ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="user_switch_{{ $u->id }}">
                                            <span class="badge {{ $isActive ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} js-user-status-label">
                                                {{ $isActive ? 'Hoạt động' : 'Đã khóa' }}
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-soft-warning js-edit-user"
                                            data-action="{{ route('admin.users.update', $u) }}"
                                            data-yourname="{{ $displayName }}"
                                            data-email="{{ $u->email }}"
                                            data-secondary-email="{{ $u->secondary_email ?? '' }}"
                                            data-phone="{{ $u->phone ?? '' }}"
                                            data-employee-code="{{ $u->employee_code ?? '' }}"
                                            data-permission="{{ $u->permission ?? 6 }}"
                                            data-is-active="{{ $isActive ? '1' : '0' }}"
                                            title="Chỉnh sửa / Đổi mật khẩu"
                                        >
                                            <i class="ri-pencil-line"></i>
                                        </button>
                                        @if (Auth::id() !== $u->id)
                                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Xóa tài khoản `{{ addslashes($displayName) }}`?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-soft-danger" title="Xóa">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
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
    </div>
</div>

<!-- Modal Thêm Tài Khoản -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.users.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Thêm tài khoản mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" name="yourname" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label small fw-semibold">Mã nhân viên</label>
                        <input type="text" name="employee_code" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Email phụ</label>
                        <input type="email" name="secondary_email" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Quyền (Permission)</label>
                        <input type="number" name="permission" class="form-control" value="6" min="1" max="10" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>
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

<!-- Modal Sửa Tài Khoản -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editUserForm" action="" method="POST" class="modal-content">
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
                    <input type="text" name="yourname" id="editUserName" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="editUserEmail" class="form-control" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label small fw-semibold">Mã nhân viên</label>
                        <input type="text" name="employee_code" id="editUserCode" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Email phụ</label>
                        <input type="email" name="secondary_email" id="editUserSecondaryEmail" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Số điện thoại</label>
                        <input type="text" name="phone" id="editUserPhone" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Quyền (Permission)</label>
                        <input type="number" name="permission" id="editUserPermission" class="form-control" min="1" max="10" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu mới <small class="text-muted">(nếu đổi)</small></label>
                        <input type="password" name="new_password" class="form-control" minlength="6" autocomplete="new-password">
                    </div>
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

    const editModalEl = document.getElementById('editUserModal');
    const editModal = editModalEl ? new bootstrap.Modal(editModalEl) : null;
    document.querySelectorAll('.js-edit-user').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editUserForm').action = this.dataset.action;
            document.getElementById('editUserName').value = this.dataset.yourname || '';
            document.getElementById('editUserEmail').value = this.dataset.email || '';
            document.getElementById('editUserSecondaryEmail').value = this.dataset.secondaryEmail || '';
            document.getElementById('editUserPhone').value = this.dataset.phone || '';
            document.getElementById('editUserCode').value = this.dataset.employeeCode || '';
            document.getElementById('editUserPermission').value = this.dataset.permission || 6;
            document.getElementById('editUserActive').checked = this.dataset.isActive === '1';
            editModal?.show();
        });
    });
});
</script>
@endpush
