@extends('layouts.rent')

@section('content')
    <div class="container py-4">
        <div class="row">
            <!-- Основна інформація про квартиру -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h1 class="h2 mb-3 text-primary">{{ $apartment->title }}</h1>

                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            <span class="fw-semibold">{{ $apartment->address }}, {{ $apartment->city }}</span>
                        </div>

                        <p class="text-muted mb-4">{{ $apartment->description }}</p>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <span class="h3 text-success fw-bold">{{ $apartment->price }} грн/ніч</span>
                            </div>
                        </div>

                        <!-- Детальна інформація -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="mb-3">📊 Характеристики</h5>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <i class="fas fa-door-open text-primary me-2"></i>
                                        <strong>Кімнати:</strong> {{ $apartment->rooms }}
                                    </div>
                                    <div class="col-6 mb-2">
                                        <i class="fas fa-bath text-primary me-2"></i>
                                        <strong>Ванні кімнати:</strong> {{ $apartment->bathrooms }}
                                    </div>
                                    <div class="col-6 mb-2">
                                        <i class="fas fa-ruler-combined text-primary me-2"></i>
                                        <strong>Площа:</strong> {{ $apartment->area }} м²
                                    </div>
                                    <div class="col-6 mb-2">
                                        <i class="fas fa-city text-primary me-2"></i>
                                        <strong>Місто:</strong> {{ $apartment->city }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3">⭐ Зручності</h5>
                                <div>
                                    @if($apartment->has_wifi)
                                        <div class="mb-2">
                                            <i class="fas fa-wifi text-success me-2"></i>
                                            <span>Wi-Fi</span>
                                        </div>
                                    @endif
                                    @if($apartment->has_parking)
                                        <div class="mb-2">
                                            <i class="fas fa-car text-success me-2"></i>
                                            <span>Парковка</span>
                                        </div>
                                    @endif
                                    @if($apartment->has_kitchen)
                                        <div class="mb-2">
                                            <i class="fas fa-utensils text-success me-2"></i>
                                            <span>Кухня</span>
                                        </div>
                                    @endif
                                    @if(!$apartment->has_wifi && !$apartment->has_parking && !$apartment->has_kitchen)
                                        <p class="text-muted">Зручності не вказані</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Фото квартири -->
                        @if($apartment->images->count() > 0)
                            <div class="mb-4">
                                <h4 class="mb-3">📸 Фото</h4>
                                <div class="row g-3">
                                    @foreach($apartment->images as $image)
                                        <div class="col-md-4 col-6">
                                            <img src="{{ $image->image_path }}"
                                                 class="img-fluid rounded shadow-sm"
                                                 style="height: 200px; width: 100%; object-fit: cover;"
                                                 alt="Фото квартири">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="mb-4 text-center py-4 bg-light rounded">
                                <i class="fas fa-camera text-muted fa-3x mb-3"></i>
                                <p class="text-muted mb-0">Фото відсутні</p>
                            </div>
                        @endif

                        <!-- Відгуки -->
                        <div class="mb-4">
                            <h4 class="mb-3">💬 Відгуки</h4>

                            <!-- Форма додавання відгуку -->
                            @auth
                                @if(!$apartment->reviews->where('user_id', Auth::id())->count())
                                    <div class="card border-0 bg-light mb-4">
                                        <div class="card-body">
                                            <h5 class="mb-3">Залишити відгук</h5>
                                            <form action="{{ route('reviews.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="apartment_id" value="{{ $apartment->id }}">

                                                <!-- Рейтинг -->
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Ваша оцінка</label>
                                                    <div class="rating-stars">
                                                        @for($i = 5; $i >= 1; $i--)
                                                            <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                                            <label for="star{{ $i }}" class="star-label">
                                                                <i class="fas fa-star"></i>
                                                            </label>
                                                        @endfor
                                                    </div>
                                                </div>

                                                <!-- Коментар -->
                                                <div class="mb-3">
                                                    <label for="comment" class="form-label fw-semibold">Ваш відгук</label>
                                                    <textarea name="comment" class="form-control" rows="4"
                                                              placeholder="Розкажіть про ваш досвід проживання..."
                                                              required></textarea>
                                                </div>

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-paper-plane me-2"></i>Надіслати відгук
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Щоб залишити відгук, будь ласка, <a href="{{ route('login') }}">увійдіть в систему</a>.
                                </div>
                            @endauth

                            <!-- Список відгуків -->
                            @forelse($apartment->reviews as $review)
                                <div class="card border-0 bg-light mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="text-warning">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star{{ $i <= $review->rating ? '' : '-empty' }}"></i>
                                                @endfor
                                                <span class="ms-2 text-dark fw-semibold">{{ $review->rating }}/5</span>
                                            </div>
                                            <small class="text-muted">
                                                {{ $review->user->name }} • {{ $review->created_at->format('d.m.Y') }}
                                            </small>
                                        </div>
                                        <p class="mb-0 text-dark">{{ $review->comment }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-comment-slash text-muted fa-2x mb-2"></i>
                                    <p class="text-muted mb-0">Поки немає відгуків.</p>
                                </div>
                            @endforelse
                            <!-- Кнопка Назад -->
                            <div class="mt-4">
                                <button onclick="history.back()" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i>Назад
                                </button>
                            </div>
                        </div>

                        <style>
                            .rating-stars {
                                display: flex;
                                flex-direction: row-reverse;
                                justify-content: flex-end;
                                gap: 5px;
                            }

                            .rating-stars input {
                                display: none;
                            }

                            .rating-stars .star-label {
                                font-size: 24px;
                                color: #ddd;
                                cursor: pointer;
                                transition: color 0.2s;
                            }

                            .rating-stars input:checked ~ .star-label,
                            .rating-stars .star-label:hover,
                            .rating-stars .star-label:hover ~ .star-label {
                                color: #ffc107;
                            }

                            .rating-stars input:checked + .star-label {
                                color: #ffc107;
                            }
                        </style>
                    </div>
                </div>
            </div>

            <!-- Блок бронювання -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                    <div class="card-body p-4">
                        @auth
                            <h4 class="mb-4 text-center">📅 Забронювати</h4>
                            <form action="{{ route('bookings.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="apartment_id" value="{{ $apartment->id }}">

                                <div class="mb-3">
                                    <label for="start_date" class="form-label fw-semibold">
                                        <i class="fas fa-calendar-plus me-2 text-primary"></i>Дата заїзду
                                    </label>
                                    <input type="date" name="start_date" class="form-control form-control-lg" required
                                           min="{{ date('Y-m-d') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="end_date" class="form-label fw-semibold">
                                        <i class="fas fa-calendar-minus me-2 text-primary"></i>Дата виїзду
                                    </label>
                                    <input type="date" name="end_date" class="form-control form-control-lg" required
                                           min="{{ date('Y-m-d') }}">
                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-semibold">
                                    <i class="fas fa-calendar-check me-2"></i>Забронювати
                                </button>
                            </form>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-lock text-primary fa-3x mb-3"></i>
                                <h5 class="mb-3">Увійдіть для бронювання</h5>
                                <p class="text-muted mb-3">Щоб забронювати квартиру, увійдіть у систему</p>
                                <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i>Увійти
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 12px;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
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

        .text-warning {
            color: #ffc107 !important;
        }

        .sticky-top {
            position: sticky;
            z-index: 10;
        }
    </style>

@endsection
