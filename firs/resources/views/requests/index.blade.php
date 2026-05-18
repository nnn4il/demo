@extends('layouts.app')

@section('title', 'Мои заявки')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Мои заявки</h2>
    <a href="{{ route('requests.create') }}" class="btn btn-primary">+ Новая заявка</a>
</div>

@php
    $statusLabels = [
        'new' => 'Новая',
        'processing' => 'В обработке',
        'completed' => 'Обучение завершено',
        'cancelled' => 'Отменена',
    ];
    $paymentLabels = ['cash' => 'Наличные', 'card' => 'Карта', 'installment' => 'Рассрочка'];
@endphp

@if($requests->isEmpty())
    <p class="text-muted">Заявок пока нет.</p>
@else
    <div class="row g-3">
        @foreach($requests as $req)
            <div class="col-12">
                <div class="card p-3">
                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <strong>{{ $req->course_name }}</strong>
                        <span class="badge bg-secondary">{{ $statusLabels[$req->status] ?? $req->status }}</span>
                    </div>
                    <small class="text-muted">
                        Дата обучения: {{ $req->desired_date->format('d.m.Y') }} |
                        Оплата: {{ $paymentLabels[$req->payment_method] ?? $req->payment_method }}
                    </small>
                    @if($req->review)
                        <p class="mt-2 mb-0"><em>Отзыв ({{ $req->review_published_at?->format('d.m.Y') }}):</em> {{ $req->review }}</p>
                    @elseif($req->canLeaveReview())
                        <form method="POST" action="{{ route('requests.review', $req) }}" class="mt-2">
                            @csrf
                            <label class="form-label small">Оставить отзыв</label>
                            <textarea name="review" class="form-control mb-2" rows="2" required minlength="10"></textarea>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Отправить отзыв</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
