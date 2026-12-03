@extends('admin.layouts.app')

@section('title', 'Cấu hình DB dùng chung (HCC)')
@section('page_title', 'Cấu hình DB dùng chung (HCC)')

@section('topbar_actions')
    <a href="{{ route('admin.shared-db-configs.create') }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-add-circle-line"></i>
        <span>Thêm cấu hình DB mới</span>
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h5 class="card-title mb-1">
                <i class="ri-database-2-line me-1 text-primary"></i> Danh sách kết nối &amp; Bảng DB dùng chung
            </h5>
            <p class="text-muted mb-0 small">
                Quản lý kết nối tới Database HCC (<code>hcc_izi</code>) và các hệ thống dùng chung bảng dữ liệu. Hỗ trợ kiểm tra kết nối trực tiếp.
            </p>
        </div>
    </div>

    <div class="card-body">
        @if ($configs->isEmpty())
            <div class="text-center py-5 text-muted">
                <div class="mb-2 text-primary fs-1">
                    <i class="ri-database-2-line"></i>
                </div>
                <h5>Chưa có cấu hình DB dùng chung nào</h5>
                <p class="text-muted mb-3">Thêm thông tin kết nối (Host, Port, Database, Username, Password, Tên bảng) để dùng chung dữ liệu với HCC hoặc hệ thống khác.</p>
                <a href="{{ route('admin.shared-db-configs.create') }}" class="btn btn-sm btn-primary">
                    <i class="ri-add-line me-1"></i> Thêm cấu hình đầu tiên
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Tên cấu hình / Mã gọi</th>
                            <th>Máy chủ &amp; Database</th>
                            <th>Bảng dùng chung</th>
                            <th>Tài khoản DB</th>
                            <th style="width: 140px;">Trạng thái</th>
                            <th class="text-end" style="width: 280px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($configs as $item)
                            <tr>
                                <td>{{ $loop->iteration + $configs->firstItem() - 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->name }}</div>
                                    <div class="small text-muted">
                                        Mã code: <code class="text-primary">{{ $item->code }}</code>
                                    </div>
                                    @if ($item->description)
                                        <div class="small text-muted text-truncate" style="max-width: 240px;" title="{{ $item->description }}">
                                            {{ $item->description }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <span class="badge bg-info-subtle text-info text-uppercase me-1">{{ $item->driver }}</span>
                                        <span class="fw-semibold">{{ $item->host }}:{{ $item->port }}</span>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        DB: <strong class="text-dark">{{ $item->database }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @foreach ($item->getTableNames() as $tblName)
                                        <span class="badge bg-primary-subtle text-primary px-2 py-1 mb-1">
                                            <i class="ri-table-line me-1"></i>{{ $item->prefix }}{{ $tblName }}
                                        </span>
                                    @endforeach
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="ri-user-line text-muted me-1"></i>{{ $item->username }}
                                    </div>
                                    <div class="small text-muted">
                                        Charset: {{ $item->charset }}
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input
                                            type="checkbox"
                                            class="form-check-input js-toggle-status"
                                            id="switch_{{ $item->id }}"
                                            data-url="{{ route('admin.shared-db-configs.toggle-status', $item, false) }}"
                                            {{ $item->is_active ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="switch_{{ $item->id }}">
                                            <span class="badge {{ $item->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} js-status-label">
                                                {{ $item->is_active ? 'Đang bật' : 'Tạm tắt' }}
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.shared-db-users.index', ['config_id' => $item->id]) }}"
                                           class="btn btn-sm btn-soft-primary" title="Quản lý tài khoản">
                                            <i class="ri-user-settings-line"></i> TK
                                        </a>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-soft-info js-test-saved"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->name }}"
                                            title="Kiểm tra kết nối"
                                        >
                                            <i class="ri-plug-line"></i> Test
                                        </button>
                                        <a href="{{ route('admin.shared-db-configs.edit', $item) }}" class="btn btn-sm btn-soft-warning" title="Chỉnh sửa">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                        <form action="{{ route('admin.shared-db-configs.destroy', $item) }}" method="POST" onsubmit="return confirm('Xóa cấu hình DB `{{ $item->name }}`?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger" title="Xóa">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $configs->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Test Connection -->
<div class="modal fade" id="testResultModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="testResultTitle">Kết quả kiểm tra kết nối DB</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="testResultBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    document.querySelectorAll('.js-toggle-status').forEach(function (el) {
        el.addEventListener('change', async function () {
            const url = this.dataset.url;
            const label = this.closest('.form-check').querySelector('.js-status-label');
            try {
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (label && data.label) {
                    label.textContent = data.label;
                    label.className = 'badge js-status-label ' + (data.is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary');
                }
            } catch (e) {
                alert('Không thể cập nhật trạng thái.');
                this.checked = !this.checked;
            }
        });
    });

    const modalEl = document.getElementById('testResultModal');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

    document.querySelectorAll('.js-test-saved').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const titleEl = document.getElementById('testResultTitle');
            const bodyEl = document.getElementById('testResultBody');
            titleEl.textContent = 'Kiểm tra kết nối: ' + name;
            bodyEl.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div><div class="mt-2 text-muted">Đang kiểm tra kết nối...</div></div>';
            modal?.show();

            try {
                const res = await fetch("{{ route('admin.shared-db-configs.test-connection') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ config_id: id })
                });
                const data = await res.json();
                if (data.success) {
                    let tablesHtml = '';
                    (data.tables || []).forEach(function (t) {
                        tablesHtml += `<div class="border rounded p-2 mb-2 bg-light-subtle">
                            <div class="fw-semibold text-primary">${t.table_name} (${t.total_rows} dòng)</div>
                            <div class="small text-muted">Cột: ${(t.columns || []).join(', ')}</div>
                        </div>`;
                    });
                    bodyEl.innerHTML = `<div class="alert alert-success">${data.message}</div>${tablesHtml}`;
                } else {
                    bodyEl.innerHTML = `<div class="alert alert-danger">${data.message || 'Kết nối thất bại.'}</div>`;
                }
            } catch (e) {
                bodyEl.innerHTML = `<div class="alert alert-danger">Lỗi kết nối: ${e.message}</div>`;
            }
        });
    });
});
</script>
@endpush
