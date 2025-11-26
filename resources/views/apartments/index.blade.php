@extends('layouts.rent')

@section('content')
    <!-- КНОПКА "МОЇ ЧАТИ" -->
    <div class="bg-blue-600 text-white py-3 text-center shadow-md">
        <a href="{{ route('chats.index') }}" class="text-lg font-semibold hover:underline inline-flex items-center gap-2">
            💬 Мої чати
        </a>
    </div>
    </div>
        <!-- Заголовок -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 text-primary">Оренда квартир</h1>
        </div>


        <!-- Форма фільтрів -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form action="{{ route('apartments.index') }}" method="GET" id="filter-form">
                    <div class="row g-3">
                        <!-- Пошук -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">🔍 Пошук</label>
                            <input type="text" name="search" class="form-control"
                                   placeholder="Назва, адреса, опис..."
                                   value="{{ request('search') }}">
                        </div>

                        <!-- Місто -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">🏙️ Місто</label>
                            <select name="city" class="form-select">
                                <option value="">Всі міста</option>
                                <option value="Київ" {{ request('city') == 'Київ' ? 'selected' : '' }}>Київ</option>
                                <option value="Львів" {{ request('city') == 'Львів' ? 'selected' : '' }}>Львів</option>
                                <option value="Одеса" {{ request('city') == 'Одеса' ? 'selected' : '' }}>Одеса</option>
                            </select>
                        </div>

                        <!-- Макс. ціна -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">💰 Ціна до</label>
                            <input type="number" name="max_price" class="form-control"
                                   placeholder="Макс. ціна"
                                   value="{{ request('max_price') }}">
                        </div>

                        <!-- Мін. кімнати -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">🛏️ Кімнати від</label>
                            <select name="min_rooms" class="form-select">
                                <option value="">Будь-яка</option>
                                <option value="1" {{ request('min_rooms') == '1' ? 'selected' : '' }}>1 кімната</option>
                                <option value="2" {{ request('min_rooms') == '2' ? 'selected' : '' }}>2 кімнати</option>
                                <option value="3" {{ request('min_rooms') == '3' ? 'selected' : '' }}>3+ кімнати</option>
                            </select>
                        </div>

                        <!-- Кнопка -->
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Додаткові фільтри -->
                    <div class="row g-3 mt-2">
                        <div class="col-md-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="has_wifi" value="1"
                                       id="wifi" {{ request('has_wifi') ? 'checked' : '' }}>
                                <label class="form-check-label" for="wifi">📶 Wi-Fi</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="has_parking" value="1"
                                       id="parking" {{ request('has_parking') ? 'checked' : '' }}>
                                <label class="form-check-label" for="parking">🚗 Парковка</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="has_kitchen" value="1"
                                       id="kitchen" {{ request('has_kitchen') ? 'checked' : '' }}>
                                <label class="form-check-label" for="kitchen">👨‍🍳 Кухня</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Сортування та інфо -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="text-muted">
                Знайдено квартир: <strong>{{ $apartments->total() }}</strong>
            </div>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                        data-bs-toggle="dropdown">
                    <i class="fas fa-sort me-2"></i>
                    Сортування
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'order' => 'desc']) }}">Новіші</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price', 'order' => 'asc']) }}">Ціна: за зростанням</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price', 'order' => 'desc']) }}">Ціна: за спаданням</a></li>
                </ul>
            </div>
        </div>

        <!-- Список квартир -->
        <div class="row g-4">
            @foreach($apartments as $apartment)
                <div class="col-xl-4 col-lg-6">
                    <div class="card shadow-sm border-0 h-100 apartment-card">
                        <div class="position-relative">
                            @if($apartment->images->count() > 0)
                                <img src="{{ $apartment->images->first()->image_path }}"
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
                                <small>{{ $apartment->city }}, {{ Str::limit($apartment->address, 25) }}</small>
                            </div>

                            <!-- Характеристики -->
                            <div class="d-flex gap-3 mb-2 text-muted small">
                                <span><i class="fas fa-door-open me-1"></i> {{ $apartment->rooms }} кім.</span>
                                <span><i class="fas fa-bath me-1"></i> {{ $apartment->bathrooms }} ванн.</span>
                                <span><i class="fas fa-ruler-combined me-1"></i> {{ $apartment->area }} м²</span>
                            </div>

                            <!-- Зручності -->
                            <div class="mb-2">
                                @if($apartment->has_wifi)
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-1">Wi-Fi</span>
                                @endif
                                @if($apartment->has_parking)
                                    <span class="badge bg-success bg-opacity-10 text-success me-1">Парковка</span>
                                @endif
                                @if($apartment->has_kitchen)
                                    <span class="badge bg-warning bg-opacity-10 text-warning me-1">Кухня</span>
                                @endif
                            </div>

                            <p class="card-text flex-grow-1 text-muted small">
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
                                   class="btn btn-primary btn-sm">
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
                    {{ $apartments->withQueryString()->links() }}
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
    </style>

    <!-- Додаємо Bootstrap JS для dropdown -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
