@extends('layouts.app')

@section('title', 'Register - Swimming Manager')

@section('content')
    <div style="max-width: 400px; margin: 40px auto;">
        <header style="text-align: center; margin-bottom: 40px;">
            <h1>📝 Daftar Admin Klub</h1>
            <p style="color: #666; margin-top: 10px;">Buat akun untuk mengelola atlet</p>
        </header>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $err)
                    {{ $err }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Admin</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="club">Nama Klub</label>
                <input type="text" id="club" name="club" value="{{ old('club') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Daftar</button>
            </div>

            <p style="text-align: center; color: #666;">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: #667eea; text-decoration: none;">Login di sini</a>
            </p>
        </form>

        <p style="text-align: center; margin-top: 20px;">
            <a href="/" style="color: #667eea; text-decoration: none;">← Kembali ke beranda</a>
        </p>
    </div>

@endsection
