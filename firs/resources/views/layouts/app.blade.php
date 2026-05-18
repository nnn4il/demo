<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Образовательный портал')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --bg: #f0f4f8; }
        html, body { height: 100%; }
        body {
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar { background: linear-gradient(90deg, #1e40af, var(--primary)); flex-shrink: 0; }
        main { flex: 1 0 auto; }
        .hero-img { max-height: 220px; object-fit: cover; border-radius: .5rem; }
        .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        footer {
            background: #1e293b;
            color: #94a3b8;
            flex-shrink: 0;
            margin-top: auto;
        }
        .marquee {
            overflow: hidden;
            white-space: nowrap;
            width: 100%;
        }
        .marquee-track {
            display: inline-flex;
            animation: marquee-scroll 25s linear infinite;
        }
        .marquee-track span {
            padding-right: 3rem;
            font-size: 0.9rem;
        }
        @keyframes marquee-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">EduPortal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Главная</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('requests.index') }}">Мои заявки</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('requests.create') }}">Новая заявка</a></li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Выход</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Вход</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="py-3">
        <div class="marquee">
            <div class="marquee-track">
                <span>&copy; {{ date('Y') }} Образовательный портал — подача заявок на обучение — отслеживание статуса — отзывы после курса —</span>
                <span>&copy; {{ date('Y') }} Образовательный портал — подача заявок на обучение — отслеживание статуса — отзывы после курса —</span>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
