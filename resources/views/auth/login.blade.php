@extends('layouts.app')

@section('title', 'Авторизация')

@section('content')
<div class="row justify-content-center mt-5">
  <div class="col-md-6 col-lg-5">
    <div class="form-panel">
      <h2 class="h4 mb-4 text-center">Вход в систему</h2>

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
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

        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="remember" name="remember">
          <label class="form-check-label" for="remember">Запомнить меня</label>
        </div>

        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary">Войти</button>
        </div>

        <p class="mt-3 text-center text-body-secondary small">
          Ещё нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
        </p>
      </form>
    </div>
  </div>
</div>
@endsection