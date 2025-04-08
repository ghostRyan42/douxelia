@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Gestion des Promotions</h2>

    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary">Ajouter une Promotion</a>

    <table class="table mt-3">
        <thead>
            <tr>
                <th>Réduction (%)</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($promotions as $promotion)
                <tr>
                    <td>{{ $promotion->reduction_percent }}%</td>
                    <td>{{ $promotion->date_start }}</td>
                    <td>{{ $promotion->date_end }}</td>
                    <td>
                        <span class="badge {{ $promotion->is_active ? 'bg-success' : 'bg-danger' }}">
                            {{ $promotion->is_active ? 'Active' : 'Désactivée' }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.promotions.toggle', $promotion->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $promotion->is_active ? 'btn-danger' : 'btn-success' }}">
                                {{ $promotion->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $promotions->links() }}
</div>
@endsection
