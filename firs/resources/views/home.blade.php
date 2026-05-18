@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="row align-items-center g-4">
    <div class="col-md-7">
        <h1 class="display-6 fw-bold text-primary">Подача заявок на обучение</h1>
        <p class="lead">Зарегистрируйтесь, создайте заявку на курс и отслеживайте её статус онлайн.</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary me-2">Регистрация</a>
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Войти</a>
        @else
            <a href="{{ route('requests.create') }}" class="btn btn-primary">Создать заявку</a>
        @endguest
    </div>
    <div class="col-md-5">
        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600"
             alt="Обучение" class="img-fluid hero-img w-100 shadow">
    </div>
</div>
@endsection
