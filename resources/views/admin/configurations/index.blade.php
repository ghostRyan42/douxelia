@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Configuration des Sections</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('configurations.updateAll') }}">
                @csrf
                @if(!empty($configs) && $configs->count() > 0)
                    @foreach($configs as $config)
                        <div class="mb-3">
                            <label class="form-label"><strong>{{ ucfirst($config->label) }}</strong></label>
                            <select name="configurations[{{ $config->label }}]" class="form-select disposition-selector" data-target="preview-{{ $config->label }}">
                                <option value="preloader" {{ $config->numero == 1 ? 'selected' : '' }}>Preloader</option>
                                <option value="first_banner" {{ $config->numero == 2 ? 'selected' : '' }}>First Banner</option>
                                <option value="latest_prods" {{ $config->numero == 3 ? 'selected' : '' }}>Latest Products</option>
                                <option value="product_details" {{ $config->numero == 4 ? 'selected' : '' }}>Product Details</option>
                                <option value="categ_layout" {{ $config->numero == 5 ? 'selected' : '' }}>Category Layout</option>
                            </select>
                        </div>

                        <!-- Conteneur d'aperçu -->
                        <div id="preview-{{ $config->label }}" class="preview-container border p-3 mb-3">
                            <p class="text-muted">Aperçu de la disposition : <span class="disposition-text">Disposition {{ ucfirst(str_replace('_', ' ', $config->numero)) }}</span></p>
                            <div class="preview-content disposition-{{ $config->numero }}"></div>
                        </div>
                    @endforeach
                @else
                    <p class="text-danger">Aucune configuration disponible.</p>
                @endif

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>

<!-- Ajouter un script pour mettre à jour l'aperçu dynamiquement -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.disposition-selector').forEach(select => {
            select.addEventListener('change', function() {
                let targetId = this.getAttribute('data-target');
                let previewContainer = document.getElementById(targetId);
                let dispositionText = previewContainer.querySelector('.disposition-text');
                let previewContent = previewContainer.querySelector('.preview-content');

                let selectedValue = this.value;

                // Met à jour le texte
                dispositionText.textContent = "Disposition : " + selectedValue.replace('_', ' ').toUpperCase();

                // Appel AJAX pour obtenir la prévisualisation
                fetch('{{ url("/disposition-preview") }}/' + selectedValue)
                    .then(response => response.json())
                    .then(data => {
                        previewContent.innerHTML = data.preview;
                    })
                    .catch(error => {
                        previewContent.innerHTML = '<p class="text-danger">Erreur de prévisualisation.</p>';
                    });
            });
        });
    });
</script>

@endsection
