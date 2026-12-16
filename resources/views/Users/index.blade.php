@extends('layouts.app')

@section('title', 'Пользователи системы')

@section('content')
  <h1 class="page-title">Список пользователей</h1>

  <div class="form-panel p-0 overflow-hidden">
    <div class="table-responsive">
      <table class="table table-dark table-hover mb-0 align-middle">
        <thead>
          <tr>
            <th class="ps-4">Имя</th>
            <th>Username</th>
            <th>Email</th>
            <th>Роль</th>
            <th>Авто</th>
            <th>Дружба</th>
            <th class="text-end pe-4">Гараж</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($users as $user)
            <tr>
              <td class="ps-4 fw-semibold">{{ $user->name }}</td>
              <td><code>{{ $user->username }}</code></td>
              <td>{{ $user->email }}</td>
              <td>
                @if ($user->isAdmin())
                  <span class="badge bg-danger">Администратор</span>
                @else
                  <span class="badge bg-secondary">Пользователь</span>
                @endif
              </td>
              <td>
                <span class="badge bg-info text-dark">{{ $user->cars_count }}</span>
              </td>
              <td>
                @auth
                  @if (Auth::id() === $user->id)
                    <span class="text-body-secondary small">Это вы</span>
                  @elseif (Auth::user()->isFriendWith($user))
                    <span class="badge bg-success me-1">Друзья</span>
                    <form method="POST" action="{{ route('friends.destroy', $user) }}" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size: 11px;">Удалить</button>
                    </form>
                  @else
                    <form method="POST" action="{{ route('friends.store', $user) }}" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 11px;">+ В друзья</button>
                    </form>
                  @endif
                @else
                  <span class="text-body-secondary small">—</span>
                @endauth
              </td>
              <td class="text-end pe-4">
                <a href="{{ route('users.cars', $user->username) }}" class="btn btn-outline-primary btn-sm">
                  Смотреть авто →
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-4 text-body-secondary">Пользователей пока нет.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection