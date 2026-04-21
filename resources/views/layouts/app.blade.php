<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Agen Wawancara Berbasis LLM') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('faviconbaru.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('faviconbaru.png') }}" />

    {{-- Tailwind + DaisyUI --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            plugins: [daisyui],
            daisyui: { themes: ["light"] }
        }
    </script>

    <style>
        .site-container {
            max-width: 1120px;
            margin: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }
    </style>
</head>

<body class="bg-sky-50 text-slate-800">

    @include('layouts.public')

    <main>
        @yield('content')
    </main>

    @include('layouts.footer')

</body>

</html>
