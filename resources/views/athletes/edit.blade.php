@extends('layouts.app')

@section('title', 'Edit Atlet')

@section('content')
    <header>
        <h1>✏ Edit Atlet</h1>
        <p style="color: #666; margin-top: 10px;">Perbarui informasi atlet {{ $athlete->name }}</p>
    </header>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>⚠ Kesalahan validasi:</strong>
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('athletes.update', $athlete) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Atlet <span style="color: red;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $athlete->name) }}" required placeholder="Masukkan nama atlet">
        </div>

        <div class="form-group">
            <label for="age">Umur</label>
            <input type="number" id="age" name="age" value="{{ old('age', $athlete->age) }}" min="1" max="120" placeholder="Masukkan umur atlet">
        </div>

        <div class="form-group">
            <label for="club">Klub</label>
            <input type="text" id="club" name="club" value="{{ old('club', $athlete->club) }}" placeholder="Nama klub">
        </div>

        <div class="form-group">
            <label for="events">Event (Pisahkan dengan koma)</label>
            <input type="text" id="events" name="events" value="{{ old('events', $athlete->events) }}" placeholder="Contoh: 100m Freestyle,200m Freestyle">
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">💾 Perbarui</button>
            <a href="{{ route('athletes.index') }}" class="btn btn-secondary">❌ Batal</a>
        </div>
    </form>

@endsection
