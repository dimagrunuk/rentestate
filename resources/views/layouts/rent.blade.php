<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оренда квартир</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 shadow-sm">
    <div class="container">
        <a href="{{ route('apartments.index') }}" class="navbar-brand">🏠 Оренда квартир</a>

        <div class="d-flex align-items-center">
            <a href="{{ route('apartments.index') }}" class="btn btn-outline-secondary me-2">Головна</a>

            @auth
                <!-- Додаємо кнопку "Мої бронювання" -->
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-success me-2">
                    <i class="fas fa-calendar me-1"></i>Мої бронювання
                </a>

                <span class="me-3 text-muted">👤 {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Вийти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Увійти</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Реєстрація</a>
            @endauth
        </div>
    </div>
</nav>

<!-- Повідомлення -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="container mb-5">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
