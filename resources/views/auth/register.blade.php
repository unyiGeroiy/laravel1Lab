@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
  <h1 class="main-title">Регистрация</h1>

  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
      <form method="POST" action="{{ route('register') }}" class="bg-dark p-4 rounded">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">Имя</label>
          <input type="text" id="name" name="name" required autofocus
                 class="form-control @error('name') is-invalid @enderror"
                 value="{{ old('name') }}">
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="username" class="form-label">Логин</label>
          <input type="text" id="username" name="username" required
                 class="form-control @error('username') is-invalid @enderror"
                 value="{{ old('username') }}">
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" required
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Пароль</label>
          <input type="password" id="password" name="password" required
                 class="form-control @error('password') is-invalid @enderror">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Повторите пароль</label>
          <input type="password" id="password_confirmation" name="password_confirmation" required class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>

        <p class="text-center mt-3 mb-0">
          Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
        </p>
      </form>
    </div>
  </div>
@endsection