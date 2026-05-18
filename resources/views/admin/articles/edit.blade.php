@extends('layout.layout')
@section('title', 'Editar: ' . $articulo->title)

@section('content')
@include('admin.articles._form', [
    'formAction' => route('admin.articulos.update', $articulo),
    'formMethod' => 'PUT',
    'article'    => $articulo,
])
@endsection
