@extends('layouts.admin') <!-- ou ton autre layout spécifique à l'admin -->

@section('content')
    <div class="container">
        <h1>Détails de la Promotion : {{ $promotion->id }}</h1>

        <table class="table">
            <tr>
                <th>Pourcentage de réduction</th>
                <td>{{ $promotion->reduction_percent }}%</td>
            </tr>
            <tr>
                <th>Date de début</th>
                <td>{{ $promotion->date_start }}</td>
            </tr>
            <tr>
                <th>Date de fin</th>
                <td>{{ $promotion->date_end }}</td>
            </tr>
            <tr>
                <th>Statut</th>
                <td>{{ $promotion->is_active ? 'Activée' : 'Désactivée' }}</td>
            </tr>
        </table>

        <a href="{{ route('admin.promotions.edit', $promotion->id) }}" class="btn btn-warning">Modifier</a>
        <form action="{{ route('admin.promotions.destroy', $promotion->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
    </div>
@endsection
