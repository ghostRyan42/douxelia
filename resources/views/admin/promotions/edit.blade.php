@extends('layouts.admin') <!-- ou ton autre layout spécifique à l'admin -->

@section('content')
    <div class="container">
        <h1>Modifier la Promotion : {{ $promotion->id }}</h1>

        <!-- Affichage des erreurs de validation -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- Méthode PUT pour la mise à jour -->

            <div class="form-group">
                <label for="reduction_percent">Pourcentage de réduction</label>
                <input type="number" name="reduction_percent" id="reduction_percent" class="form-control" value="{{ old('reduction_percent', $promotion->reduction_percent) }}" required min="1" max="100">
            </div>

            <div class="form-group">
                <label for="date_start">Date de début</label>
                <input type="date" name="date_start" id="date_start" class="form-control" value="{{ old('date_start', $promotion->date_start) }}" required>
            </div>

            <div class="form-group">
                <label for="date_end">Date de fin</label>
                <input type="date" name="date_end" id="date_end" class="form-control" value="{{ old('date_end', $promotion->date_end) }}" required>
            </div>

            <div class="form-group">
                <label for="is_active">Activer la promotion</label>
                <input type="checkbox" name="is_active" id="is_active" {{ old('is_active', $promotion->is_active) ? 'checked' : '' }}>
            </div>

            <button type="submit" class="btn btn-primary">Modifier la promotion</button>
        </form>
    </div>
@endsection
