<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

@extends('layout')

@section('title', 'Lista de Espacios')

@section('content')
    <a class="btn btn-primary" href="{{ route('espacios.create') }}">Crear Espacio</a>
    @if($espacios->count())
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                 <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Capacidad</th>
                        <th>Ubicacion</th>
                        <th></th>
                        <th></th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($espacios as $esp)
                        <tr>
                            <td>{{ $esp->id }}</td>
                            <td>
                                <a href="{{ route('espacios.show', $esp) }}">
                                    {{ $esp->nombre }}
                                </a>
                            </td>
                            <td>{{ $esp->tipo }}</td>
                            <td>{{ $esp->capacidad }}</td>
                            <td>{{ $esp->ubicacion }}</td>
                            <td>
                                <a class="btn btn-success" href="{{ route('espacios.edit', $esp) }}">Editar</a>
                            </td>
                            <td>
                                <form action="{{ route('espacios.destroy', $esp) }}" method="POST" onsubmit="return confirm('Desea eliminar el espacio {{ $esp->nombre }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">No hay Espacios aun.</p>
    @endif
@endsection
</body>
</html>