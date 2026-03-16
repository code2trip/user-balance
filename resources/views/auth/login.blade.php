@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Вход</h1>
                    <form method="POST" action="{{ route('login.perform') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="login">Логин</label>
                            <input class="form-control" type="text" id="login" name="login" value="{{ old('login') }}" required>
                            @error('login')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Пароль</label>
                            <input class="form-control" type="password" id="password" name="password" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Войти</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
