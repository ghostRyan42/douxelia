@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">{{ __('Email vérifié avec succès!') }}</div>

                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h4>{{ __('Votre adresse e-mail a été vérifiée avec succès') }}</h4>
                    <p class="mb-4">{{ __('Vous pouvez maintenant accéder à toutes les fonctionnalités de notre plateforme.') }}</p>
                    <a href="{{ url('/home') }}" class="btn btn-secondary">{{ __('Accéder à mon espace') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection