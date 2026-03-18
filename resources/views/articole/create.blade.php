@extends('layouts.app')

@section('content')
    <h1>Adauga Articol</h1>
    <form action="{{ route('articole.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Titlu</label>
            <input type="text" name="titlu" class="form-control @error('titlu') is-invalid @enderror" value="{{ old('titlu') }}" required>
            @error('titlu') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label>Continut</label>
            <textarea name="continut" class="form-control @error('continut') is-invalid @enderror" rows="5" required>{{ old('continut') }}</textarea>
            @error('continut') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Salveaza</button>
        <a href="{{ route('articole.index') }}" class="btn btn-secondary">Anuleaza</a>
    </form>
@endsection