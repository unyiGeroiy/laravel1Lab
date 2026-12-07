@extends('layouts.app')

@section('title', 'Сезоны: ' . $user->name)

@section('content')
  <h1 class="main-title">Сезоны пользователя {{ $user->name }}</h1>

  <div class="row align-items-center mb-4">
    <div class="col text-start">
      @if ($prev)
        <a href="{{ route('users.show', $prev->username) }}" class="btn btn-outline-light">прошлый</a>
      @endif
    </div>
    <div class="col text-center">
      <a href="{{ route('users.index') }}" class="btn btn-outline-light">Все пользователи</a>
    </div>
    <div class="col text-end">
      @if ($next)
        <a href="{{ route('users.show', $next->username) }}" class="btn btn-outline-light">следующий</a>
      @endif
    </div>
  </div>

  @include('seasons._grid')
@endsection