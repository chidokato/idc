<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Tên cấu hình <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $config->name) }}" placeholder="VD: HCC / Nhân sự (izi)" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Mã gọi (code)</label>
        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $config->code) }}" placeholder="VD: hcc_izi">
        <div class="form-text">Dùng <code>hcc_izi</code> để kết nối HCC.</div>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Driver <span class="text-danger">*</span></label>
        <select name="driver" class="form-select @error('driver') is-invalid @enderror" required>
            @foreach (['mysql' => 'MySQL', 'pgsql' => 'PostgreSQL', 'sqlsrv' => 'SQL Server', 'sqlite' => 'SQLite'] as $drv => $lbl)
                <option value="{{ $drv }}" {{ old('driver', $config->driver ?: 'mysql') === $drv ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
        </select>
        @error('driver')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label class="form-label">Host <span class="text-danger">*</span></label>
        <input type="text" name="host" id="db_host" class="form-control @error('host') is-invalid @enderror"
               value="{{ old('host', $config->host ?: '127.0.0.1') }}" required>
        @error('host')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label class="form-label">Port <span class="text-danger">*</span></label>
        <input type="number" name="port" id="db_port" class="form-control @error('port') is-invalid @enderror"
               value="{{ old('port', $config->port ?: 3306) }}" required>
        @error('port')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label class="form-label">Tên Database <span class="text-danger">*</span></label>
        <input type="text" name="database" id="db_database" class="form-control @error('database') is-invalid @enderror"
               value="{{ old('database', $config->database) }}" placeholder="VD: izi" required>
        @error('database')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Username <span class="text-danger">*</span></label>
        <input type="text" name="username" id="db_username" class="form-control @error('username') is-invalid @enderror"
               value="{{ old('username', $config->username) }}" placeholder="VD: root" required>
        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Password</label>
        <input type="text" name="password" id="db_password" class="form-control @error('password') is-invalid @enderror"
               value="{{ old('password', $config->password) }}" placeholder="Để trống nếu không có mật khẩu">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Prefix bảng</label>
        <input type="text" name="prefix" id="db_prefix" class="form-control @error('prefix') is-invalid @enderror"
               value="{{ old('prefix', $config->prefix) }}" placeholder="Không bắt buộc">
        @error('prefix')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label class="form-label">Các bảng dùng chung <span class="text-danger">*</span></label>
        <input type="text" name="table_name" id="db_table_name" class="form-control @error('table_name') is-invalid @enderror"
               value="{{ old('table_name', $config->table_name) }}" placeholder="VD: users, employees" required>
        <div class="form-text">Nhập nhiều bảng cách nhau bởi dấu phẩy (<code>,</code>).</div>
        @error('table_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label class="form-label">Charset</label>
        <input type="text" name="charset" id="db_charset" class="form-control"
               value="{{ old('charset', $config->charset ?: 'utf8mb4') }}">
    </div>

    <div class="col-md-2">
        <label class="form-label">Collation</label>
        <input type="text" name="collation" id="db_collation" class="form-control"
               value="{{ old('collation', $config->collation ?: 'utf8mb4_unicode_ci') }}">
    </div>

    <div class="col-12">
        <label class="form-label">Mô tả</label>
        <textarea name="description" rows="2" class="form-control" placeholder="Ghi chú mục đích sử dụng kết nối này...">{{ old('description', $config->description) }}</textarea>
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                   {{ old('is_active', $config->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Kích hoạt kết nối này</label>
        </div>
    </div>

    <div class="col-12">
        <div id="testConnectionFeedback" class="d-none"></div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnTest = document.getElementById('btnTestFormConnection');
    if (!btnTest) return;

    btnTest.addEventListener('click', async function () {
        const feedback = document.getElementById('testConnectionFeedback');
        feedback.className = 'alert alert-info';
        feedback.textContent = 'Đang kiểm tra kết nối...';

        const payload = {
            driver: document.querySelector('select[name="driver"]').value,
            host: document.getElementById('db_host').value,
            port: document.getElementById('db_port').value,
            database: document.getElementById('db_database').value,
            username: document.getElementById('db_username').value,
            password: document.getElementById('db_password').value,
            table_name: document.getElementById('db_table_name').value,
            prefix: document.getElementById('db_prefix').value,
            charset: document.getElementById('db_charset').value,
            collation: document.getElementById('db_collation').value
        };

        try {
            const res = await fetch("{{ route('admin.shared-db-configs.test-connection') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            feedback.className = data.success ? 'alert alert-success' : 'alert alert-danger';
            feedback.textContent = data.message || (data.success ? 'Kết nối thành công!' : 'Kết nối thất bại.');
        } catch (e) {
            feedback.className = 'alert alert-danger';
            feedback.textContent = 'Lỗi kiểm tra kết nối: ' + e.message;
        }
    });
});
</script>
@endpush
