@extends('layouts.app')

@section('title', 'Login - Swimming Manager')

@section('content')
    <div style="max-width: 400px; margin: 40px auto;">
        <header style="text-align: center; margin-bottom: 40px;">
            <h1>🔐 Login Admin</h1>
            <p style="color: #666; margin-top: 10px;">Masuk untuk mengelola atlet</p>
        </header>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $err)
                    {{ $err }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Login</button>
            </div>

            <p style="text-align: center; color: #666;">
                Belum punya akun? <a href="{{ route('register') }}" style="color: #667eea; text-decoration: none;">Daftar di sini</a>
            </p>
        </form>

        <p style="text-align: center; margin-top: 20px;">
            <a href="/" style="color: #667eea; text-decoration: none;">← Kembali ke beranda</a>
        </p>
    </div>

@endsection
