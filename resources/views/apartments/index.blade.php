@extends('layouts.rent')

@section('content')
    <div class="container py-4">
        <!-- Заголовок та фільтри -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 text-primary">Оренда квартир</h1>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary">
                    <i class="fas fa-filter me-2"></i>Фільтри
                </button>
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-sort me-2"></i>Сортування
                </button>
            </div>
        </div>

        <!-- Простий пошук -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <input type="text" class="form-control form-control-lg"
                               placeholder="🔍 Пошук квартир за назвою або адресою...">
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control form-control-lg"
                               placeholder="Макс. ціна">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search me-2"></i>Знайти
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Список квартир -->
        <div class="row g-4">
            @foreach($apartments as $apartment)
                <div class="col-xl-4 col-lg-6">
                    <div class="card shadow-sm border-0 h-100 apartment-card">
                        <div class="position-relative">
                            @if($apartment->images->count() > 0)
                                <img src="{{ asset('storage/' . $apartment->images->first()->image_path) }}"
                                     class="card-img-top"
                                     style="height: 250px; object-fit: cover;"
                                     alt="{{ $apartment->title }}">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                     style="height: 250px;">
                                    <i class="fas fa-home fa-3x text-muted"></i>
                                </div>
                            @endif
                            <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-success bg-opacity-90 fs-6">
                            {{ $apartment->price }} грн/ніч
                        </span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $apartment->title }}</h5>

                            <div class="d-flex align-items-center mb-2 text-muted">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <small>{{ Str::limit($apartment->address, 30) }}</small>
                            </div>

                            <p class="card-text flex-grow-1 text-muted">
                                {{ Str::limit($apartment->description, 100) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3">
                                <div class="text-warning small">
                                    @if($apartment->reviews->count() > 0)
                                        <i class="fas fa-star"></i>
                                        <span class="ms-1">
                                {{ number_format($apartment->reviews->avg('rating'), 1) }}
                            </span>
                                        <span class="text-muted">({{ $apartment->reviews->count() }})</span>
                                    @else
                                        <span class="text-muted">Немає відгуків</span>
                                    @endif
                                </div>
                                <a href="{{ route('apartments.show', $apartment->id) }}"
                                   class="btn btn-primary">
                                    Детальніше
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Пагінація -->
        @if($apartments->hasPages())
            <div class="d-flex justify-content-center mt-5">
                <nav>
                    {{ $apartments->links() }}
                </nav>
            </div>
        @endif

        <!-- Повідомлення якщо немає квартир -->
        @if($apartments->count() === 0)
            <div class="text-center py-5">
                <i class="fas fa-home fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Квартир не знайдено</h4>
                <p class="text-muted">Спробуйте змінити параметри пошуку</p>
                <a href="{{ route('apartments.index') }}" class="btn btn-primary">
                    <i class="fas fa-refresh me-2"></i>Показати всі квартири
                </a>
            </div>
        @endif
    </div>

    <style>
        .apartment-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 12px;
            overflow: hidden;
        }

        .apartment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }

        .card-img-top {
            border-radius: 12px 12px 0 0;
            transition: transform 0.3s;
        }

        .apartment-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .badge {
            font-size: 0.9rem;
            padding: 8px 12px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }

        .btn {
            border-radius: 8px;
            transition: all 0.3s;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
        }
    </style>

    <!-- Додаємо Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
