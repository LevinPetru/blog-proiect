@extends('layouts.app')

@section('content')
    <h2>Editeaza Articol</h2>
    <form action="{{ route('articole.update', $articol->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Titlu</label>
            <input type="text" name="titlu" class="form-control" value="{{ $articol->titlu }}" required>
        </div>
        <div class="mb-3">
            <label>Continut</label>
            <textarea name="continut" class="form-control" rows="5" required>{{ $articol->continut }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Actualizeaza</button>
        <a href="{{ route('articole.index') }}" class="btn btn-secondary">Anuleaza</a>
    </form>
@endsection