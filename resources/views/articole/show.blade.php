@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('articole.index') }}" class="btn btn-secondary">Inapoi la lista</a>
    </div>

    <article>
        <h1>{{ $articol->titlu ?? 'Articol' }}</h1>
        <small class="text-muted">
            Creat: {{ date('d.m.Y H:i', strtotime($articol->created_at)) }}
        </small>

        <hr>

        <div class="mt-4 mb-4" style="white-space: pre-wrap;">
            {{ $articol->continut }}
        </div>

        <hr>

        <div>
            <a href="{{ route('articole.edit', $articol->id) }}" class="btn btn-warning">Editeaza</a>
            <form action="{{ route('articole.destroy', $articol->id) }}" method="POST" style="display:inline">
                @csrf 
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Esti sigur?')">Sterge</button>
            </form>
        </div>
    </article>
@endsection
