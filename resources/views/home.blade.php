@extends('layouts.app')

@section('title', 'Beranda - Swimming Manager')

@section('content')
    <header>
        <h1>🏊 Selamat datang di Swimming Manager</h1>
        <p style="color: #666; margin-top: 10px;">
            @if(Auth::check())
                Kelola atlet renang klub Anda dengan mudah
            @else
                Lihat semua atlet renang dalam sistem
            @endif
        </p>
    </header>

    <div class="grid">
        <div class="card">
            <h3>📊 Ringkasan</h3>
            <div class="card-stats">{{ $count ?? 0 }}</div>
            <p>Total atlet dalam sistem</p>
            <a href="{{ route('athletes.index') }}" class="btn btn-primary">Lihat semua atlet</a>
        </div>

        <div class="card">
            <h3>⭐ Atlet Terbaru</h3>
            @if(isset($athletes) && $athletes->isNotEmpty())
                <ul style="list-style: none; margin-top: 15px;">
                    @foreach($athletes as $a)
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                            <a href="{{ route('athletes.show', $a) }}" style="color: #667eea; text-decoration: none; font-weight: 500;">{{ $a->name }}</a>
                            <br>
                            <small style="color: #999;">{{ $a->club ?? 'Klub tidak ada' }}</small>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="empty-state">
                    <p>Tidak ada atlet untuk ditampilkan</p>
                </div>
            @endif
        </div>

        @if(Auth::check())
        <div class="card">
            <h3>🚀 Kelola Data</h3>
            <p style="margin-top: 20px;">Tambahkan atlet baru dan kelola data renang klub {{ Auth::user()->club }}.</p>
            <a href="{{ route('athletes.create') }}" class="btn btn-primary" style="margin-top: 15px;">Tambah Atlet Baru</a>
        </div>
        @else
        <div class="card">
            <h3>🔐 Jadilah Admin</h3>
            <p style="margin-top: 20px;">Login atau daftar untuk mengelola atlet renang klub Anda.</p>
            <a href="{{ route('login') }}" class="btn btn-primary" style="margin-top: 15px;">Login</a>
            <a href="{{ route('register') }}" class="btn btn-secondary" style="margin-top: 15px;">Daftar Klub</a>
        </div>
        @endif
    </div>

    <div class="nav-links">
        <a href="{{ route('athletes.index') }}">📋 Daftar Atlet</a>
        @if(Auth::check())
            <a href="{{ route('athletes.create') }}">➕ Tambah Atlet</a>
        @endif
    </div>
@endsection
