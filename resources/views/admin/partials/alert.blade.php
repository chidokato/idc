<div id="adminToastContainer" class="position-fixed bottom-0 start-0 p-3 d-flex flex-column gap-2" style="z-index: 1090; max-width: 400px; width: 100%; pointer-events: none;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-lg border-0 mb-0 js-auto-dismiss-toast" role="alert" style="pointer-events: auto;">
            <div class="d-flex align-items-center gap-2">
                <i class="ri-checkbox-circle-line fs-5 flex-shrink-0"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-lg border-0 mb-0 js-auto-dismiss-toast" role="alert" style="pointer-events: auto;">
            <div class="d-flex align-items-center gap-2">
                <i class="ri-error-warning-line fs-5 flex-shrink-0"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-lg border-0 mb-0 js-auto-dismiss-toast" role="alert" style="pointer-events: auto;">
            <div class="d-flex align-items-start gap-2">
                <i class="ri-error-warning-line fs-5 flex-shrink-0 mt-1"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

<div class="modal fade" id="adminConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body p-4 text-center">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger" style="width: 56px; height: 56px;">
                    <i class="ri-error-warning-line fs-2"></i>
                </div>
                <h5 class="fw-bold mb-2">Xác nhận thao tác</h5>
                <p id="adminConfirmMessage" class="text-muted mb-4"></p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" id="adminConfirmOkBtn" class="btn btn-danger px-4">Đồng ý</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    function scheduleDismiss(el) {
        setTimeout(function () {
            if (!el || !el.isConnected) return;
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(el).close();
            } else {
                el.remove();
            }
        }, 4500);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-auto-dismiss-toast').forEach(scheduleDismiss);
    });

    window.showAdminToast = function (message, type) {
        const container = document.getElementById('adminToastContainer');
        if (!container) return;
        const alertType = type === 'danger' || type === 'error' ? 'danger' : (type || 'success');
        const icon = alertType === 'danger' ? 'ri-error-warning-line' : 'ri-checkbox-circle-line';
        const el = document.createElement('div');
        el.className = 'alert alert-' + alertType + ' alert-dismissible fade show shadow-lg border-0 mb-0';
        el.setAttribute('role', 'alert');
        el.style.pointerEvents = 'auto';
        el.innerHTML = '<div class="d-flex align-items-center gap-2"><i class="' + icon + ' fs-5 flex-shrink-0"></i><div></div></div><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        el.querySelector('div > div').textContent = message;
        container.appendChild(el);
        scheduleDismiss(el);
    };

    let pendingConfirmCallback = null;

    window.showAdminConfirm = function (message, onConfirm) {
        const modalEl = document.getElementById('adminConfirmModal');
        const msgEl = document.getElementById('adminConfirmMessage');
        if (!modalEl || !msgEl || !(window.bootstrap && window.bootstrap.Modal)) {
            if (window.confirm(message)) onConfirm();
            return;
        }
        msgEl.textContent = message;
        pendingConfirmCallback = onConfirm;
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
    };

    document.addEventListener('click', function (e) {
        if (e.target && e.target.id === 'adminConfirmOkBtn') {
            const modalEl = document.getElementById('adminConfirmModal');
            if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            }
            if (typeof pendingConfirmCallback === 'function') {
                const cb = pendingConfirmCallback;
                pendingConfirmCallback = null;
                cb();
            }
        }
    });

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || !form.dataset || !form.dataset.confirm || form.dataset.confirmed === '1') {
            return;
        }
        e.preventDefault();
        const msg = form.dataset.confirm;
        window.showAdminConfirm(msg, function () {
            form.dataset.confirmed = '1';
            form.submit();
        });
    });
})();
</script>
