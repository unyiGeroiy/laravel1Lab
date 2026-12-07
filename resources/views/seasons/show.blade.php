@extends('layouts.app')

@section('content')
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title">{{ $season->title }} — {{ $season->doctor }}</h5>
      <a href="{{ route('seasons.index') }}" class="btn-close btn-close-white" data-bs-dismiss="modal"></a>
    </div>

    <div class="modal-body">
      <div class="row g-3">
        <div class="col-md-5">
          @if ($season->image_path)
            <img src="{{ asset('storage/' . $season->image_path) }}" class="img-fluid rounded" alt="{{ $season->title }}">
          @endif
        </div>
        <div class="col-md-7">
          <p>{{ $season->description }}</p>
          <p><b>Доктор:</b> {{ $season->actor }}</p>
          <p><b>Премьера:</b> {{ $season->premiere_date->format('d.m.Y') }}</p>
          <p><b>Ключевые серии:</b> {{ $season->key_episodes }}</p>
          @if ($season->user)
            <p><b>Автор:</b> <a href="{{ route('users.show', $season->user->username) }}">{{ $season->user->name }}</a></p>
          @endif
          <p><b>Главные враги:</b> {{ $season->main_enemies }}</p>
        </div>
      </div>

      <h6 class="mt-4">Комментарии ({{ $season->comments->count() }})</h6>

      @forelse ($season->comments as $comment)
        <div class="p-2 mb-2 rounded {{ $friendIds->contains($comment->user_id) ? 'border border-warning' : 'border border-secondary' }}">
          <div class="small opacity-75">
            @if ($friendIds->contains($comment->user_id))
              <i class="fa-solid fa-user-group text-warning me-1" title="Друг"></i>
            @endif
            {{ $comment->user->name }} | {{ $comment->created_at->format('d.m.Y H:i') }}
          </div>
          <div>{{ $comment->body }}</div>
        </div>
      @empty
        <p class="opacity-75">Комментариев пока нет.</p>
      @endforelse

      @auth
        <form method="POST" action="{{ route('comments.store', $season) }}" class="mt-3">
          @csrf
          <textarea name="body" rows="2" maxlength="1000" required class="form-control mb-2" placeholder="Ваш комментарий"></textarea>
          <button type="submit" class="btn btn-primary btn-sm">Добавить комментарий</button>
        </form>
      @endauth
    </div>

    <div class="modal-footer">
      <span class="modal-nav-hint">← → для переключения</span>
      @can('update-season', $season)
        <a href="{{ route('seasons.edit', $season) }}" class="btn btn-outline-light">Редактировать</a>
      @endcan
      @can('delete-season', $season)
        <form action="{{ route('seasons.destroy', $season) }}" method="POST" onsubmit="return confirm('Удалить сезон?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Удалить</button>
        </form>
      @endcan
    </div>
  </div>
@endsection
