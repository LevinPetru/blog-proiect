@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <h1>Toate Articolele</h1>
        <a href="{{ route('articole.create') }}" class="btn btn-success">Articol Nou</a>
    </div>

    @if($articole->count())
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Titlu</th>
                    <th>Data Crearii</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articole as $articol)
                <tr>
                    <td><a href="{{ route('articole.show', $articol) }}" class="text-decoration-none">{{ $articol->titlu }}</a></td>
                    <td>{{ $articol->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('articole.show', $articol) }}" class="btn btn-sm btn-info">Vizualizeaza</a>
                        <a href="{{ route('articole.edit', $articol) }}" class="btn btn-sm btn-warning">Editeaza</a>
                        <form action="{{ route('articole.destroy', $articol) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Esti sigur?')">Sterge</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            Nu sunt articole. <a href="{{ route('articole.create') }}" class="alert-link">Creeaza prima articol</a>
        </div>
    @endif
@endsection