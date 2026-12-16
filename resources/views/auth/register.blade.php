@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="row justify-content-center mt-5">
  <div class="col-md-6 col-lg-5">
    <div class="form-panel">
      <h2 class="h4 mb-4 text-center">Регистрация</h2>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">Имя</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                 class="form-control @error('name') is-invalid @enderror">
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="username" class="form-label">Имя пользователя (username)</label>
          <input type="text" id="username" name="username" value="{{ old('username') }}" required
                 placeholder="например: alex_drive"
                 class="form-control @error('username') is-invalid @enderror">
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required
                 class="form-control @error('email') is-invalid @enderror">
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

        <div class="mb-4">
          <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
          <input type="password" id="password_confirmation" name="password_confirmation" required
                 class="form-control">
        </div>

        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary">Создать аккаунт</button>
        </div>

        <p class="mt-3 text-center text-body-secondary small">
          Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
        </p>
      </form>
    </div>
  </div>
</div>
@endsection