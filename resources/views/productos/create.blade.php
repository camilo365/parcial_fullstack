@extends('productos.layout')

@section('title', 'Crear Producto')

@section('content')
    <h1>Crear Producto</h1>
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        <label>Código</label>
        <input type="text" name="codigo" value="{{ old('codigo') }}">
        
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}">
        
        <label>Categoría</label>
        <input type="text" name="categoria" value="{{ old('categoria') }}">
        
        <label>Precio</label>
        <input type="text" name="precio" value="{{ old('precio') }}">
        
        <label>Stock</label>
        <input type="number" name="stock" value="{{ old('stock') }}">
        
        <button type="submit">Guardar</button>
    </form>
@endsection