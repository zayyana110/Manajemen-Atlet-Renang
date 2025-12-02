@extends('layouts.app')

@section('title', 'Daftar Atlet')

@section('content')
    <header>
        <h1>📋 Daftar Atlet</h1>
        <p style="color: #666; margin-top: 10px;">Kelola semua atlet renang dalam sistem</p>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="nav-links">
        <a href="/">🏠 Beranda</a>
        @if(Auth::check())
            <a href="{{ route('athletes.create') }}">➕ Tambah Atlet</a>
        @endif
    </div>

    @if($athletes->isEmpty())
        <div class="empty-state">
            <p>Tidak ada atlet dalam sistem</p>
            @if(Auth::check())
                <a href="{{ route('athletes.create') }}" class="btn btn-primary">Buat atlet pertama</a>
            @endif
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Klub</th>
                    <th>Event</th>
                    @if(Auth::check())
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
            @foreach($athletes as $a)
                <tr>
                    <td><a href="{{ route('athletes.show', $a) }}" style="font-weight: 500;">{{ $a->name }}</a></td>
                    <td>{{ $a->age ?? '—' }}</td>
                    <td>{{ $a->club ?? '—' }}</td>
                    <td>{{ $a->events ?? '—' }}</td>
                    @if(Auth::check())
                    <td>
                        <a href="{{ route('athletes.show', $a) }}" class="btn btn-primary btn-sm">Lihat</a>
                        <a href="{{ route('athletes.edit', $a) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('athletes.destroy', $a) }}" method="POST" class="delete-form" onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

@endsection
