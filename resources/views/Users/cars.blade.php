@extends('layouts.app')

@section('title', 'Автомобили пользователя: ' . $user->name)

@section('content')
  <div class="mt-4 mb-3">
    <a href="{{ route('users.index') }}" class="text-decoration-none">← Все пользователи</a>
    <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
      <div>
        <h1 class="page-title m-0">Гараж пользователя: {{ $user->name }}</h1>
        <p class="text-body-secondary mb-0">
          Логин: <code>{{ $user->username }}</code> | Всего в гараже: {{ $cars->count() }}
          @auth
            @if (Auth::id() !== $user->id && Auth::user()->isFriendWith($user))
              <span class="badge bg-success ms-2">Ваш друг</span>
            @endif
          @endauth
        </p>
      </div>

      <div class="d-flex align-items-center gap-2">
        @auth
          @if (Auth::id() === $user->id)
            <a href="{{ route('cars.create') }}" class="btn btn-primary">Добавить в свой гараж</a>
          @else
            @if (Auth::user()->isFriendWith($user))
              <form method="POST" action="{{ route('friends.destroy', $user) }}" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">Удалить из друзей</button>
              </form>
            @else
              <form method="POST" action="{{ route('friends.store', $user) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success btn-sm">+ Добавить в друзья</button>
              </form>
            @endif
          @endif
        @endauth
      </div>
    </div>
  </div>

  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-4 row-cols-xxxl-5 g-4 cards">
    @forelse ($cars as $car)
      <div class="col">
        <article class="card h-100 {{ $car->trashed() ? 'border-danger opacity-75' : '' }}">
          <div class="card__media">
            <img class="card-img-top img-fluid card__image" src="{{ $car->image_url }}" alt="{{ $car->name }}">
            <span class="card__type">{{ $car->body_type }}</span>
            @if ($car->trashed())
              <span class="badge bg-danger position-absolute top-0 end-0 m-2">Удалён (в корзине)</span>
            @endif
          </div>

          <div class="card-body d-flex flex-column">
            <h3 class="card-title card__name">{{ $car->name }}</h3>
            <p class="card__text">{{ $car->description }}</p>

            <div class="mt-auto d-flex flex-wrap gap-2 pt-2 border-top border-secondary-subtle">
              @if ($car->trashed())
                @can('admin-only')
                  <form method="POST" action="{{ route('cars.restore', $car->id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">Восстановить</button>
                  </form>

                  <form method="POST" action="{{ route('cars.force-delete', $car->id) }}" class="d-inline"
                        onsubmit="return confirm('Удалить этот автомобиль НАВСЕГДА?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Навсегда</button>
                  </form>
                @endcan
              @else
                <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-primary btn-sm">Подробнее</a>

                @can('manage-car', $car)
                  <a href="{{ route('cars.edit', $car) }}" class="btn btn-outline-secondary btn-sm">Изменить</a>
                  <form method="POST" action="{{ route('cars.destroy', $car) }}" class="d-inline"
                        onsubmit="return confirm('Переместить в корзину?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                  </form>
                @endcan
              @endif
            </div>
          </div>
        </article>
      </div>
    @empty
      <div class="col-12">
        <p class="text-body-secondary">У данного пользователя пока нет автомобилей в гараже.</p>
      </div>
    @endforelse
  </div>
@endsection