@extends('layout')

@section('title', 'Editar Espacio')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Espacio</h1>
    <form action="{{ route('espacios.update', ['espacio' => $espacio]) }}" method="POST">
        @csrf 
        @method('PUT')
        @include('espacios.partials.form', ['espacio' => $espacio])
        
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection