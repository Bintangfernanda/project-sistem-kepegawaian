<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Kepegawaian &amp; Penggajian</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>SIMPEG &amp; Payroll</h1>
            <p>Masuk untuk mengelola data pegawai, penggajian, dan laporan.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="admin@kepegawaian.test"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Kata Sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan kata sandi"
                    required
                >
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <label style="display:flex; align-items:center; gap:6px; font-size:13px; cursor:pointer;">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; padding:10px;">
                Masuk ke Sistem
            </button>
        </form>

        <div class="demo-box">
            <div style="font-weight:700; margin-bottom:6px;">Akun Demo Tersedia:</div>
            <div>Admin: <code>admin@kepegawaian.test</code> / <code>password</code></div>
            <div>Staff HR: <code>hr@kepegawaian.test</code> / <code>password</code></div>
            <div style="margin-top:8px; display:flex; gap:6px;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="fillLogin('admin@kepegawaian.test', 'password')">Isi Akun Admin</button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="fillLogin('hr@kepegawaian.test', 'password')">Isi Akun HR</button>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>
</body>
</html>
