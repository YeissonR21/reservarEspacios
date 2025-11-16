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

@section('title', 'Lista de reservas')

@section('content')
    <a class="btn btn-primary" href="{{ route('reservas.create') }}">Crear reserva</a>
    @if($reservas->count())
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Solicitante</th>
                        <th>Fecha</th>
                        <th>Hora inicio</th>
                        <th>Hora final</th>
                        <th>Motivo</th>
                        <th>Espacio</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservas as $reserv)
                    
                        <tr>
                            <td>{{ $reserv->id }}</td>
                            <td>
                                <a href="{{ route('reservas.show', $reserv) }}">
                                    {{ $reserv->solicitante }}
                                </a>
                            </td>
                            <td>{{ $reserv->fecha }}</td>
                            <td>{{ $reserv->hora_inicio }}</td>
                            <td>{{ $reserv->hora_fin }}</td>
                            <td>{{ $reserv->motivo }}</td>
                            <td>{{ $reserv->espacio->nombre}}</td>
                            <td>
                                <a class="btn btn-success" href="{{ route('reservas.edit', $reserv) }}">Editar</a>
                            </td>
                            <td>
                                <form action="{{ route('reservas.destroy', $reserv) }}" method="POST" onsubmit="return confirm('¿Desea eliminar la reserva?')">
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
        <p class="text-muted">No hay Reservas aún.</p>
    @endif
@endsection
</body>
</html>