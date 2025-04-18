@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Configuration des Sections</h2>

    <form method="POST" action="{{ url('/config/header') }}">
        @csrf
        <label>Disposition du Header</label>
        <input type="number" name="numero" value="{{ old('numero', $headerConfig->numero ?? '') }}">
        <button type="submit">Modifier</button>
    </form>

    <form method="POST" action="{{ url('/config/about') }}">
        @csrf
        <label>Disposition de la Section About</label>
        <input type="number" name="numero" value="{{ old('numero', $aboutConfig->numero ?? '') }}">
        <button type="submit">Modifier</button>
    </form>
</div>
@endsection
