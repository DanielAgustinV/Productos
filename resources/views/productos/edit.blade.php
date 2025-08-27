@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Nuevo empleado</h2>
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        @include('productos.form')
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection
