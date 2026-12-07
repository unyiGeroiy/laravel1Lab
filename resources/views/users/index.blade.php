@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
  <h1 class="main-title">Пользователи</h1>

  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="list-group">
        @foreach ($users as $user)
          <a href="{{ route('users.show', $user->username) }}"
             class="list-group-item list-group-item-action bg-dark text-light border-secondary d-flex justify-content-between align-items-center">
            <span>
              {{ $user->name }}
              <small class="opacity-75">{{ '@' . $user->username }}</small>
            </span>
            <span class="opacity-75">Сезонов: {{ $user->seasons_count }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </div>
@endsection