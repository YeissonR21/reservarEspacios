@extends('layout')

@section('title', 'Editar Reserva')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Reserva</h1>
    <form action="{{ route('reservas.update', ['reserva' => $reserva]) }}" method="POST">
        @csrf 
        @method('PUT')
        @include('reservas.partials.form', ['reserva' => $reserva])
        
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection