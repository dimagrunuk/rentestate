@extends('layouts.rent')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <div class="mb-4">
                            <i class="fas fa-calendar-check text-success fa-4x mb-3"></i>
                            <h2 class="text-success">Бронювання успішне!</h2>
                        </div>

                        @if(isset($booking))
                            <div class="card border-0 bg-light mb-4">
                                <div class="card-body">
                                    <h4 class="mb-3">{{ $booking->apartment->title }}</h4>

                                    <div class="row text-start">
                                        <div class="col-md-6">
                                            <p><strong>Дата заїзду:</strong><br>
                                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d.m.Y') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Дата виїзду:</strong><br>
                                                {{ \Carbon\Carbon::parse($booking->end_date)->format('d.m.Y') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Кількість ночей:</strong><br>
                                                {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Загальна вартість:</strong><br>
                                                <span class="h5 text-success">{{ $booking->total_price }} грн</span></p>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <span class="badge bg-warning text-dark">Статус: {{ $booking->status }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex gap-3 justify-content-center">
                            <a href="{{ route('apartments.index') }}" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i>До квартир
                            </a>
                            <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>Мої бронювання
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 12px;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
