@extends('layouts.app')

@section('title', 'Вход')

@section('content')
  <h1 class="main-title">Вход</h1>

  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
      <form method="POST" action="{{ route('login') }}" class="bg-dark p-4 rounded">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" required autofocus
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Пароль</label>
          <input type="password" id="password" name="password" required class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">Войти</button>

        <p class="text-center mt-3 mb-0">
          Нет аккаунта? <a href="{{ route('register') }}">Регистрация</a>
        </p>
      </form>
    </div>
  </div>
@endsection