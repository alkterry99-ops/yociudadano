@extends('layout.layout')
@section('title', 'Nueva nota')

@section('content')
@include('admin.articles._form', [
    'formAction' => route('admin.articulos.store'),
    'formMethod' => 'POST',
    'article'    => null,
])
@endsection
