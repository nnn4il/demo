@extends('layouts.app')

@section('title', 'Новая заявка')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="mb-3">Новая заявка на обучение</h2>
            <form method="POST" action="{{ route('requests.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Название курса</label>
                    <input type="text" name="course_name" class="form-control" value="{{ old('course_name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Желаемая дата обучения</label>
                    <input type="date" name="desired_date" class="form-control" value="{{ old('desired_date') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Способ оплаты</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">— выберите —</option>
                        <option value="cash" @selected(old('payment_method') === 'cash')>Наличные</option>
                        <option value="card" @selected(old('payment_method') === 'card')>Банковская карта</option>
                        <option value="installment" @selected(old('payment_method') === 'installment')>Рассрочка</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Отправить заявку</button>
            </form>
        </div>
    </div>
</div>
@endsection
