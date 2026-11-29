@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="halaman sempit">
    <div class="login-box">
        <h1>Login Admin</h1>
        <p class="sub">Halaman ini khusus admin untuk mengelola basis pengetahuan.</p>

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </label>
            <label>Password
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <label class="ingat">
                <input type="checkbox" name="ingat" value="1"> Ingat saya
            </label>
            <button type="submit" class="btn primary block">Masuk</button>
        </form>
    </div>
</div>
@endsection
