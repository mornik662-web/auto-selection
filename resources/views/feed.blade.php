@extends('layouts.app')

@section('title', 'Лента друзей')

@section('content')
  <div class="mt-4 mb-3">
    <h1 class="page-title m-0">Лента активности друзей</h1>
    <p class="text-body-secondary mb-0">Здесь отображаются новые автомобили, добавленные вашими друзьями, в хронологическом порядке.</p>
  </div>

  @if (Auth::user()->friends->isEmpty())
    <div class="alert alert-info mt-4">
      У вас пока нет друзей. Перейдите в раздел <a href="{{ route('users.index') }}" class="alert-link">«Пользователи»</a> и добавьте кого-нибудь в друзья, чтобы видеть их обновления в ленте!
    </div>
  @else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-4 row-cols-xxxl-5 g-4 cards mt-1">
      @forelse ($cars as $car)
        <div class="col">
          <article class="card h-100 border-success-subtle">
            <div class="card__media">
              <img class="card-img-top img-fluid card__image" src="{{ $car->image_url }}" alt="{{ $car->name }}">
              <span class="card__type">{{ $car->body_type }}</span>
              <span class="badge bg-success position-absolute top-0 end-0 m-2">От друга</span>
            </div>

            <div class="card-body d-flex flex-column">
              <h3 class="card-title card__name">{{ $car->name }}</h3>

              <p class="small text-body-secondary mb-2">
                Владелец: 
                <a href="{{ route('users.cars', $car->user->username) }}" class="text-info text-decoration-none fw-semibold">
                  {{ $car->user->name }} ({{ $car->user->username }})
                </a>
                <br>
                <small class="text-muted">Добавлено: {{ $car->created_at->diffForHumans() }}</small>
              </p>

              <p class="card__text">{{ $car->description }}</p>

              <div class="mt-auto d-flex flex-wrap gap-2 pt-2 border-top border-secondary-subtle">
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
              </div>
            </div>
          </article>
        </div>
      @empty
        <div class="col-12">
          <div class="alert alert-secondary">
            Ваши друзья пока не добавили ни одного автомобиля.
          </div>
        </div>
      @endforelse
    </div>
  @endif
@endsection