@extends('admin.layouts.app')
@section('page_title', 'Khách hàng liên hệ')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text" id="custSearchInput" class="form-control border-start-0 ps-0" placeholder="Tìm nhanh theo tên, SĐT, email...">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-2">
        <span class="text-muted small">
            Tổng cộng: <strong class="text-dark">{{ $items->total() }}</strong> liên hệ
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="customersTable">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Họ tên</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Nội dung</th>
                    <th>Ngày gửi</th>
                    <th class="text-end" style="width: 100px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr data-search="{{ mb_strtolower(($item->name ?? '') . ' ' . ($item->phone ?? '') . ' ' . ($item->email ?? '')) }}">
                        <td class="text-muted fw-medium">#{{ $item->id }}</td>
                        <td class="fw-semibold text-dark">{{ $item->name }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->email }}</td>
                        <td class="small">{{ $item->content }}</td>
                        <td class="small text-muted">{{ $item->created_at }}</td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.customers.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Xóa liên hệ này?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger d-inline-flex align-items-center gap-1" title="Xóa">
                                    <i class="ri-delete-bin-line"></i>
                                    <span>Xóa</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                            Chưa có khách hàng liên hệ nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $items->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('custSearchInput');
    const rows = document.querySelectorAll('#customersTable tbody tr[data-search]');
    search?.addEventListener('input', function () {
        const q = search.value.trim().toLowerCase();
        rows.forEach(tr => {
            tr.style.display = (q === '' || tr.dataset.search.includes(q)) ? '' : 'none';
        });
    });
});
</script>
@endpush
