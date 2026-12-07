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

  <div class="text-center mb-4">
    @if (auth()->user()->isNot($user))
      @if ($isFriend)
        <form method="POST" action="{{ route('friends.destroy', $user->username) }}" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-outline-light">Удалить из друзей</button>
        </form>
      @else
        <form method="POST" action="{{ route('friends.store', $user->username) }}" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-primary">Добавить в друзья</button>
        </form>
      @endif
    @endif

    <p class="mt-3 mb-0">
      Друзья:
      @forelse ($friends as $friend)
        <a href="{{ route('users.show', $friend->username) }}">{{ $friend->name }}</a>@if (! $loop->last), @endif
      @empty
        <span class="opacity-75">пока нет</span>
      @endforelse
    </p>
  </div>

  @include('seasons._grid')
    @if ($trashed->isNotEmpty())
    <h2 class="main-title mt-5">Удалённые сезоны</h2>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="list-group">
          @foreach ($trashed as $season)
            <div class="list-group-item bg-dark text-light border-secondary d-flex justify-content-between align-items-center">
              <span>
                {{ $season->title }}
                <small class="opacity-75">удалён {{ $season->deleted_at->format('d.m.Y H:i') }}</small>
              </span>
              <div class="d-flex gap-2">
                @can('restore-season')
                  <form method="POST" action="{{ route('seasons.restore', $season) }}" class="m-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-light">Восстановить</button>
                  </form>
                @endcan
                @can('force-delete-season')
                  <form method="POST" action="{{ route('seasons.force-delete', $season) }}" class="m-0"
                        onsubmit="return confirm('Удалить навсегда?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Удалить навсегда</button>
                  </form>
                @endcan
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endif
@endsection