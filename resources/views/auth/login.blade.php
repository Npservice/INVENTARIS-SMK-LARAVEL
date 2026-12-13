<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Inventaris SMK Annur</title>
    <link rel="icon" href="{{ \App\Models\Pengaturan::logoUrl() }}">
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ui.css') }}">
</head>
<body class="auth-page">
    <main class="auth-card">
        <header class="auth-brand">
            <img class="auth-logo" src="{{ \App\Models\Pengaturan::logoUrl() }}" alt="Logo SMK Unggulan An-Nur">
            <h1>Inventaris SMK Annur</h1>
            <p>Masuk dengan akun dari administrator sekolah.</p>
        </header>

        @php($showFeedback = $errors->kritikSaran->any() || session('kritik_saran_terkirim'))
        <input class="auth-tab-input" type="radio" name="tab" id="tab-login" @checked(! $showFeedback)>
        <input class="auth-tab-input" type="radio" name="tab" id="tab-saran" @checked($showFeedback)>
        <nav class="auth-tabs" aria-label="Pilih formulir">
            <label for="tab-login">Login</label>
            <label for="tab-saran">Kritik &amp; saran</label>
        </nav>

        <section class="auth-panel auth-panel-login">
        @if ($errors->any())
            <p class="auth-alert auth-alert-error" role="alert">{{ $errors->first() }}</p>
        @endif

        <form class="auth-form" action="{{ route('login') }}" method="post">
            @csrf
            <label>Nama pengguna
                <input type="text" name="username" value="{{ old('username') }}" autocomplete="username" required @if (! $showFeedback) autofocus @endif>
            </label>
            <label>Kata sandi
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <label class="auth-remember"><input type="checkbox" name="remember"> Ingat saya</label>
            <button type="submit">Masuk</button>
        </form>
        </section>

        <section class="auth-panel auth-panel-saran">
            @if (session('kritik_saran_terkirim'))
                <p class="auth-alert auth-alert-success" role="status">{{ session('kritik_saran_terkirim') }}</p>
            @endif
            @if ($errors->kritikSaran->any())
                <p class="auth-alert auth-alert-error" role="alert">{{ $errors->kritikSaran->first() }}</p>
            @endif

            <form class="auth-form" action="{{ route('kritik-saran.store') }}" method="post">
                @csrf
                <label>Nama
                    <input type="text" name="nama" value="{{ old('nama') }}" maxlength="100" required>
                </label>
                <label>Kritik atau saran
                    <textarea name="kritik_saran" rows="4" maxlength="2000" required>{{ old('kritik_saran') }}</textarea>
                </label>
                <button type="submit">Kirim</button>
            </form>
        </section>
    </main>
    <footer class="auth-footer"><a class="powered-link" href="https://funtechno.id/" target="_blank" rel="noopener"><img class="powered-logo" src="{{ asset('assets/img/funtechno.png') }}" alt=""> Powered by Fun Technology Malang</a></footer>
</body>
</html>
