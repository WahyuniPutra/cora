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
            <div class="d-flex justify-content-end mb-2 gap-2 align-items-center">
                <a href="{{ route('locale.switch', 'id') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 {{ app()->getLocale() === 'id' ? 'fw-bold text-dark' : 'text-muted' }}">
                    <svg style="width: 16px; height: 12px; border-radius: 2px; border: 1px solid #dee2e6;" viewBox="0 0 640 480"><g fill-rule="evenodd"><path fill="#e70011" d="M0 0h640v240H0z"/><path fill="#ffffff" d="M0 240h640v240H0z"/></g></svg>
                    <span>ID</span>
                </a>
                <span class="text-muted">|</span>
                <a href="{{ route('locale.switch', 'en') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 {{ app()->getLocale() === 'en' ? 'fw-bold text-dark' : 'text-muted' }}">
                    <svg style="width: 16px; height: 12px; border-radius: 2px; border: 1px solid #dee2e6;" viewBox="0 0 640 480"><path fill="#012169" d="M0 0h640v480H0z"/><path fill="#FFF" d="m75 0 245 184v112L75 480H0V330l197-150L0 30V0h75zm490 0L320 184v112l245 184h75V330L443 180 640 30V0h-75z"/><path stroke="#FFF" stroke-width="80" d="M320 0v480M0 240h640"/><path stroke="#C8102E" stroke-width="48" d="M320 0v480M0 240h640"/><path fill="#C8102E" d="m0 0 240 180h-46L0 35V0zm640 0L400 180h46l194-145V0zm0 480L400 300h46l194 145v35zM0 480l240-180h-46L0 445v35z"/></svg>
                    <span>EN</span>
                </a>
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
