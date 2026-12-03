@extends('admin.layouts.app')

@section('title', 'Quản lý tài khoản người dùng')
@section('page_title', 'Quản lý tài khoản người dùng')

@section('topbar_actions')
    <form action="{{ route('admin.users.sync-hcc') }}" method="POST" class="d-inline" data-confirm="Đồng bộ thông tin (tên, SĐT, mã NV) từ nhân viên HCC sang danh sách tài khoản?">
        @csrf
        <input type="hidden" name="q" value="{{ request('q') }}">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <input type="hidden" name="permission" value="{{ request('permission') }}">
        <button type="submit" class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1">
            <i class="ri-refresh-line"></i>
            <span>Đồng bộ HCC</span>
        </button>
    </form>
    <button type="button" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="ri-add-circle-line"></i>
        <span>Thêm tài khoản</span>
    </button>
@endsection

@section('content')
@php
    $hasFilters = request()->filled('q') || request()->filled('status') || request()->filled('permission');
@endphp

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control border-start-0 ps-0"
                           placeholder="Tìm theo tên, email, SĐT, mã NV...">
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-3">
                <select name="permission" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Tất cả quyền --</option>
                    <option value="1" {{ request('permission') === '1' ? 'selected' : '' }}>Level 1 (Admin)</option>
                    <option value="2" {{ request('permission') === '2' ? 'selected' : '' }}>Level 2</option>
                    <option value="3" {{ request('permission') === '3' ? 'selected' : '' }}>Level 3 (Quản lý)</option>
                    <option value="6" {{ request('permission') === '6' ? 'selected' : '' }}>Level 6 (Nhân viên)</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Trạng thái --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Đã khóa</option>
                </select>
            </div>

            <div class="col-12 col-md-2 col-lg-3 d-flex flex-wrap justify-content-lg-end gap-2">
                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1">
                    <i class="ri-search-line"></i>
                    <span>Lọc</span>
                </button>
                @if ($hasFilters)
                    <a href="{{ route('admin.users.index') }}" class="btn btn-soft-secondary d-inline-flex align-items-center gap-1" title="Xóa bộ lọc">
                        <i class="ri-refresh-line"></i>
                        <span>Đặt lại</span>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex align-items-center gap-3 py-2">
        <span class="text-muted small">
            Tổng cộng: <strong class="text-dark">{{ $users->total() }}</strong> tài khoản
        </span>
        <button type="button" id="btnBulkDelete" class="btn btn-sm btn-danger d-none align-items-center gap-1 shadow-sm">
            <i class="ri-delete-bin-line"></i>
            <span>Xóa đã chọn (<span id="selectedCount">0</span>)</span>
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 42px;" class="text-center">
                        <input type="checkbox" id="selectAllUsers" class="form-check-input" title="Chọn tất cả">
                    </th>
                    <th style="width: 70px;">ID</th>
                    <th style="width: 64px;">Ảnh</th>
                    <th>Họ tên</th>
                    <th>Email / SĐT</th>
                    <th>Nhân viên HCC</th>
                    <th style="width: 110px;">Quyền</th>
                    <th style="width: 145px;">Trạng thái</th>
                    <th class="text-end" style="width: 150px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    @php
                        $displayName = $u->yourname ?: ($u->name ?: 'Chưa đặt tên');
                        $isActive = $u->status === 'active';
                        $initial = mb_strtoupper(mb_substr($displayName, 0, 1));
                        $isSelf = Auth::id() === $u->id;
                    @endphp
                    <tr>
                        <td class="text-center">
                            @if (!$isSelf)
                                <input type="checkbox" class="form-check-input js-user-checkbox" value="{{ $u->id }}">
                            @endif
                        </td>
                        <td class="text-muted fw-medium">#{{ $u->id }}</td>
                        <td>
                            @if (!empty($u->avatar))
                                <img src="{{ $u->avatar }}" alt="{{ $displayName }}" style="height:40px;width:40px;object-fit:cover;border-radius:8px;" class="border" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                                <span class="d-none d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary fw-bold rounded border" style="height:40px;width:40px;">
                                    {{ $initial }}
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary fw-bold rounded border" style="height:40px;width:40px;">
                                    {{ $initial }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $displayName }}</div>
                            @if (!empty($u->employee_code))
                                <div class="small text-muted">{{ $u->employee_code }}</div>
                            @endif
                        </td>
                        <td class="small">
                            <div>{{ $u->email }}</div>
                            @if (!empty($u->secondary_email))
                                <div class="text-muted">{{ $u->secondary_email }}</div>
                            @endif
                            @if (!empty($u->phone))
                                <div class="text-muted">{{ $u->phone }}</div>
                            @endif
                        </td>
                        <td class="small">
                            @php
                                $empCode = trim((string) ($u->employee_code ?? ''));
                                $hccEmp = $empCode !== '' ? ($hccEmployees[$empCode] ?? null) : null;
                            @endphp
                            @if ($hccEmp)
                                <div class="fw-semibold text-dark">{{ $hccEmp->name }}</div>
                                <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                    <span class="badge bg-info-subtle text-info">{{ $hccEmp->employee_code }}</span>
                                    @if (!empty($hccEmp->position))
                                        <span class="text-muted">{{ $hccEmp->position }}</span>
                                    @endif
                                    @if (in_array($hccEmp->status ?? '', ['resigned', 'inactive'], true))
                                        <span class="badge bg-danger-subtle text-danger">Đã nghỉ</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success">Đang làm</span>
                                    @endif
                                </div>
                            @elseif ($empCode !== '')
                                <span class="badge bg-warning-subtle text-warning">Không thấy trên HCC ({{ $empCode }})</span>
                            @else
                                <span class="text-muted">Chưa gắn mã NV</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ (int) $u->permission <= 3 ? 'bg-primary-subtle text-primary' : 'bg-light text-dark border' }}">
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
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-soft-primary d-inline-flex align-items-center gap-1 js-edit-user"
                                    data-action="{{ route('admin.users.update', $u) }}"
                                    data-yourname="{{ $displayName }}"
                                    data-email="{{ $u->email }}"
                                    data-secondary-email="{{ $u->secondary_email ?? '' }}"
                                    data-phone="{{ $u->phone ?? '' }}"
                                    data-employee-code="{{ $u->employee_code ?? '' }}"
                                    data-permission="{{ $u->permission ?? 6 }}"
                                    data-is-active="{{ $isActive ? '1' : '0' }}"
                                    data-hcc-name="{{ $hccEmp->name ?? '' }}"
                                    data-hcc-email="{{ $hccEmp->email ?? '' }}"
                                    data-hcc-phone="{{ $hccEmp->phone ?? '' }}"
                                    data-hcc-position="{{ $hccEmp->position ?? '' }}"
                                    data-hcc-status="{{ $hccEmp->status ?? '' }}"
                                    title="Phân quyền &amp; chỉnh sửa"
                                >
                                    <i class="ri-pencil-line"></i>
                                    <span>Sửa</span>
                                </button>
                                @if (!$isSelf)
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline" data-confirm="Xóa tài khoản `{{ addslashes($displayName) }}`?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger d-inline-flex align-items-center gap-1" title="Xóa">
                                            <i class="ri-delete-bin-line"></i>
                                            <span>Xóa</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="ri-user-search-line fs-2 d-block mb-2"></i>
                            Không tìm thấy tài khoản nào
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="card-footer bg-transparent d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Hiển thị {{ $users->firstItem() }}–{{ $users->lastItem() }} / {{ $users->total() }} tài khoản
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    @endif
</div>

<form id="bulkDeleteUsersForm" method="POST" action="{{ route('admin.users.bulk-destroy') }}" class="d-none">
    @csrf
    @method('DELETE')
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="status" value="{{ request('status') }}">
    <input type="hidden" name="permission" value="{{ request('permission') }}">
    <div id="bulkDeleteInputs"></div>
</form>

<!-- Modal Thêm Tài Khoản -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.users.store') }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Thêm tài khoản từ HCC</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2 small mb-3">
                    <i class="ri-information-line me-1"></i>
                    Thông tin họ tên, email, số điện thoại sẽ được lấy tự động từ hệ thống HCC theo <strong>Mã nhân viên</strong>.
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Mã nhân viên (HCC) <span class="text-danger">*</span></label>
                    <input type="text" name="employee_code" class="form-control" placeholder="VD: 990200000116" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Quyền trên Web <span class="text-danger">*</span></label>
                    <select name="permission" class="form-select" required>
                        <option value="6" selected>Level 6 (Nhân viên)</option>
                        <option value="3">Level 3 (Quản lý)</option>
                        <option value="2">Level 2</option>
                        <option value="1">Level 1 (Admin)</option>
                    </select>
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
    <div class="modal-dialog modal-dialog-centered">
        <form id="editUserForm" action="" method="POST" class="modal-content border-0 shadow">
            @csrf
            @method('PUT')
            <input type="hidden" name="q" value="{{ request('q') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Phân quyền &amp; Mã nhân viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="border rounded p-3 mb-3 bg-light-subtle small">
                    <div class="fw-semibold text-primary mb-2">
                        <i class="ri-links-line me-1"></i>Thông tin từ HCC (chỉ đọc)
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <span class="text-muted">Họ tên:</span>
                            <div id="editReadName" class="fw-semibold text-dark">—</div>
                        </div>
                        <div class="col-6">
                            <span class="text-muted">Chức vụ:</span>
                            <div id="editReadPosition" class="fw-semibold text-dark">—</div>
                        </div>
                        <div class="col-6">
                            <span class="text-muted">Email:</span>
                            <div id="editReadEmail" class="text-dark text-break">—</div>
                        </div>
                        <div class="col-6">
                            <span class="text-muted">Số điện thoại:</span>
                            <div id="editReadPhone" class="text-dark">—</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Mã nhân viên (HCC) <span class="text-danger">*</span></label>
                        <input type="text" name="employee_code" id="editUserCode" class="form-control" placeholder="VD: 990200000116" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Quyền trên Web <span class="text-danger">*</span></label>
                        <select name="permission" id="editUserPermission" class="form-select" required>
                            <option value="1">Level 1 (Admin)</option>
                            <option value="2">Level 2</option>
                            <option value="3">Level 3 (Quản lý)</option>
                            <option value="6">Level 6 (Nhân viên)</option>
                        </select>
                    </div>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editUserActive">
                    <label class="form-check-label fw-semibold" for="editUserActive">Tài khoản đang hoạt động</label>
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

    // Bulk delete selection
    const selectAll = document.getElementById('selectAllUsers');
    const checkboxes = Array.from(document.querySelectorAll('.js-user-checkbox'));
    const btnBulkDelete = document.getElementById('btnBulkDelete');
    const selectedCountEl = document.getElementById('selectedCount');
    const bulkForm = document.getElementById('bulkDeleteUsersForm');
    const bulkInputs = document.getElementById('bulkDeleteInputs');

    function syncBulkState() {
        const checked = checkboxes.filter(cb => cb.checked);
        const count = checked.length;
        if (selectedCountEl) selectedCountEl.textContent = count;
        if (btnBulkDelete) {
            btnBulkDelete.classList.toggle('d-none', count === 0);
            btnBulkDelete.classList.toggle('d-inline-flex', count > 0);
        }
        if (selectAll && checkboxes.length > 0) {
            selectAll.checked = count === checkboxes.length;
            selectAll.indeterminate = count > 0 && count < checkboxes.length;
        }
    }

    selectAll?.addEventListener('change', function () {
        checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
        syncBulkState();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', syncBulkState));

    btnBulkDelete?.addEventListener('click', function () {
        const checked = checkboxes.filter(cb => cb.checked);
        if (!checked.length) return;
        window.showAdminConfirm(`Bạn có chắc chắn muốn xóa ${checked.length} tài khoản đã chọn?`, function () {
            bulkInputs.innerHTML = '';
            checked.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                bulkInputs.appendChild(input);
            });
            bulkForm.submit();
        });
    });

    // Toggle status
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
                    window.showAdminToast?.('Đã cập nhật trạng thái: ' + data.label, 'success');
                } else {
                    throw new Error(data.message || 'Lỗi');
                }
            } catch (e) {
                window.showAdminToast?.('Không thể cập nhật trạng thái tài khoản.', 'danger');
                this.checked = !this.checked;
            }
        });
    });

    // Edit modal
    const editModalEl = document.getElementById('editUserModal');
    const editModal = editModalEl ? new bootstrap.Modal(editModalEl) : null;
    document.querySelectorAll('.js-edit-user').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editUserForm').action = this.dataset.action;
            document.getElementById('editUserCode').value = this.dataset.employeeCode || '';
            document.getElementById('editUserPermission').value = this.dataset.permission || '6';
            document.getElementById('editUserActive').checked = this.dataset.isActive === '1';

            document.getElementById('editReadName').textContent = this.dataset.hccName || this.dataset.yourname || '—';
            document.getElementById('editReadPosition').textContent = this.dataset.hccPosition || '—';
            document.getElementById('editReadEmail').textContent = this.dataset.hccEmail || this.dataset.email || '—';
            document.getElementById('editReadPhone').textContent = this.dataset.hccPhone || this.dataset.phone || '—';

            editModal?.show();
        });
    });
});
</script>
@endpush
