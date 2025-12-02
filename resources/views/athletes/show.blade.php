@extends('layouts.app')

@section('title', $athlete->name)

@section('content')
    <header>
        <h1>👤 {{ $athlete->name }}</h1>
        <p style="color: #666; margin-top: 10px;">Detail profil atlet</p>
    </header>

    <div class="grid">
        <div class="card">
            <h3>Informasi Dasar</h3>
            <div style="margin: 20px 0;">
                <p><strong>Umur:</strong> <span style="color: #667eea; font-size: 1.1em;">{{ $athlete->age ?? '—' }}</span></p>
                <p><strong>Klub:</strong> <span style="color: #667eea; font-size: 1.1em;">{{ $athlete->club ?? '—' }}</span></p>
                <p><strong>Event:</strong> <span style="color: #667eea;">{{ $athlete->events ?? '—' }}</span></p>
            </div>
        </div>

        <div class="card">
            <h3>Waktu</h3>
            <p><strong>Ditambahkan:</strong><br>{{ $athlete->created_at->format('d M Y H:i') }}</p>
            <p><strong>Diperbarui:</strong><br>{{ $athlete->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>

    <div class="btn-group">
        @if(Auth::check())
            <a href="{{ route('athletes.edit', $athlete) }}" class="btn btn-primary">✏ Edit</a>
            <form action="{{ route('athletes.destroy', $athlete) }}" method="POST" class="delete-form" onsubmit="return confirm('Yakin ingin menghapus atlet ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑 Hapus</button>
            </form>
        @endif
        <a href="{{ route('athletes.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

@endsection
