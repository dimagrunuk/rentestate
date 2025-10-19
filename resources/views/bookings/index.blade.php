@extends('layouts.rent')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 text-primary">Мої бронювання</h1>
            <a href="{{ route('apartments.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-home me-2"></i>До квартир
            </a>
        </div>

        @if($bookings->count() > 0)
            <div class="row">
                @foreach($bookings as $booking)
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title">{{ $booking->apartment->title }}</h5>
                                    <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : ($booking->status == 'cancelled' ? 'danger' : 'warning') }}">
                            {{ $booking->status }}
                        </span>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                        <small>{{ $booking->apartment->address }}, {{ $booking->apartment->city }}</small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <small class="text-muted">Дата заїзду</small>
                                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($booking->start_date)->format('d.m.Y') }}</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Дата виїзду</small>
                                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($booking->end_date)->format('d.m.Y') }}</div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <small class="text-muted">Кількість ночей</small>
                                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) }}</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Загальна вартість</small>
                                        <div class="h5 text-success mb-0">
                                            @if($booking->total_price && $booking->total_price > 0)
                                                {{ $booking->total_price }} грн
                                            @else
                                                {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) * $booking->apartment->price }} грн
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-auto pt-3">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('apartments.show', $booking->apartment->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Деталі квартири
                                        </a>
                                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-receipt me-1"></i>Деталі бронювання
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">У вас ще немає бронювань</h4>
                <p class="text-muted mb-4">Забронюйте свою першу квартиру та насолоджуйтесь відпочинком!</p>
                <a href="{{ route('apartments.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-home me-2"></i>Переглянути квартири
                </a>
            </div>
        @endif
    </div>

    <style>
        .card {
            border-radius: 12px;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .badge {
            font-size: 0.8rem;
            padding: 6px 10px;
            border-radius: 6px;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
