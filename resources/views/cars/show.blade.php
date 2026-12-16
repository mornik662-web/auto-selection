@extends('layouts.app')

@section('title', $car->name)

@section('content')
  <a href="{{ route('cars.index') }}" class="d-inline-block mt-4 text-decoration-none">← Все автомобили</a>

  {{-- Блок информации об автомобиле --}}
  <div class="car-detail row g-4 mt-1 mb-4">
    <div class="col-lg-6">
      <div class="card__media">
        <img class="car-detail__image" src="{{ $car->image_url }}" alt="{{ $car->name }}">
        <span class="card__type">{{ $car->body_type }}</span>
      </div>
    </div>

    <div class="col-lg-6">
      <h1 class="car-detail__title">{{ $car->name }}</h1>
      <p class="car-detail__text">{{ $car->description }}</p>

      <ul class="spec-list mb-4">
        <li><span class="spec-name">Кузов</span><span class="spec-value">{{ $car->body_type }}</span></li>
        <li><span class="spec-name">Год</span><span class="spec-value">{{ $car->release_date?->format('Y') }}</span></li>
        <li><span class="spec-name">Дата выпуска</span><span class="spec-value">{{ $car->release_date?->format('d.m.Y') }}</span></li>
        <li>
          <span class="spec-name">Владелец</span>
          <span class="spec-value">
            @if ($car->user)
              <a href="{{ route('users.cars', $car->user->username) }}" class="text-info text-decoration-none">
                {{ $car->user->name }} ({{ $car->user->username }})
              </a>
            @else
              <em>Не указан</em>
            @endif
          </span>
        </li>
      </ul>

      <div class="d-flex gap-2">
        @can('manage-car', $car)
          <a href="{{ route('cars.edit', $car) }}" class="btn btn-outline-secondary">Изменить</a>
          <form method="POST" action="{{ route('cars.destroy', $car) }}"
                onsubmit="return confirm('Переместить этот автомобиль в корзину?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Удалить</button>
          </form>
        @endcan
      </div>
    </div>
  </div>

  <hr class="border-secondary my-5">

  {{-- Секция комментариев (Вспомогательная сущность) --}}
  <div class="row justify-content-center mb-5">
    <div class="col-lg-8">
      <h3 class="h4 mb-4">Комментарии и отзывы ({{ $car->comments->count() }})</h3>

      {{-- Форма добавления комментария --}}
      @auth
        <form method="POST" action="{{ route('comments.store', $car) }}" class="form-panel p-3 mb-4">
          @csrf
          <div class="mb-3">
            <label for="content" class="form-label">Оставить комментарий:</label>
            <textarea id="content" name="content" rows="3" required
                      placeholder="Поделитесь своим мнением об этом авто..."
                      class="form-control @error('content') is-invalid @enderror"></textarea>
            @error('content')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <button type="submit" class="btn btn-primary btn-sm">Отправить комментарий</button>
        </form>
      @else
        <div class="alert alert-secondary mb-4">
          Чтобы оставить комментарий, пожалуйста, <a href="{{ route('login') }}" class="alert-link">войдите в систему</a>.
        </div>
      @endauth

      {{-- Список всех комментариев --}}
      <div class="d-flex flex-column gap-3">
        @forelse ($car->comments as $comment)
          @php
            // Проверка: является ли автор комментария другом текущего пользователя
            $isFriend = Auth::check() && Auth::id() !== $comment->user_id && Auth::user()->isFriendWith($comment->user);
          @endphp

          <div class="card {{ $isFriend ? 'border-success' : 'border-secondary-subtle' }}">
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                  <strong>{{ $comment->user->name }}</strong>
                  <span class="text-body-secondary small">({{ $comment->user->username }})</span>

                  {{-- Подсветка комментария от друга --}}
                  @if ($isFriend)
                    <span class="badge bg-success ms-1">Друг</span>
                  @endif

                  @if ($comment->user->isAdmin())
                    <span class="badge bg-danger ms-1">Админ</span>
                  @endif
                </div>
                <small class="text-body-secondary">{{ $comment->created_at->diffForHumans() }}</small>
              </div>

              <p class="mb-2 text-light">{{ $comment->content }}</p>

              {{-- Кнопка удаления комментария --}}
              @can('delete-comment', $comment)
                <div class="text-end">
                  <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="d-inline"
                        onsubmit="return confirm('Удалить этот комментарий?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger p-0 small text-decoration-none" style="font-size: 12px;">Удалить</button>
                  </form>
                </div>
              @endcan
            </div>
          </div>
        @empty
          <p class="text-body-secondary">К этому автомобилю пока нет комментариев. Будьте первым!</p>
        @endforelse
      </div>
    </div>
  </div>
@endsection