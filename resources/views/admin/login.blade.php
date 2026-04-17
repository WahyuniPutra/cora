<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Login Admin') }} - {{ config('app.name', 'Skripsi Project') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow p-4" style="width: 400px;">
            <div class="d-flex justify-content-end mb-2 gap-2">
                <a href="{{ route('locale.switch', 'id') }}" class="text-decoration-none {{ app()->getLocale() === 'id' ? 'fw-bold text-dark' : 'text-muted' }}">ID</a>
                <span class="text-muted">|</span>
                <a href="{{ route('locale.switch', 'en') }}" class="text-decoration-none {{ app()->getLocale() === 'en' ? 'fw-bold text-dark' : 'text-muted' }}">EN</a>
            </div>
            <h3 class="text-center mb-4">{{ __('Login Admin') }}</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required
                        autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control" name="password" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">{{ __('Masuk') }}</button>
                </div>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="text-muted">← {{ __('Kembali ke Beranda') }}</a>
            </div>
        </div>
    </div>
</body>

</html>
