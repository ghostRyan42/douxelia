@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-gear-fill me-2"></i>Configuration des Sections</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Configuration des Sections</li>
                    </ol>
                </nav>
            </div>
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-sliders me-2"></i>Personnalisation de l'affichage
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('configurations.updateAll') }}" id="configForm">
                        @csrf
                        
                        @if(!empty($configs) && $configs->count() > 0)
                            <!-- Navigation par onglets -->
                            <ul class="nav nav-tabs nav-fill mb-4" id="configTabs" role="tablist">
                                @foreach($configs as $index => $config)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $index === 0 ? 'active' : '' }}" 
                                                id="tab-{{ $config->label }}" 
                                                data-bs-toggle="tab" 
                                                data-bs-target="#content-{{ $config->label }}" 
                                                type="button" 
                                                role="tab" 
                                                aria-controls="content-{{ $config->label }}" 
                                                aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                            <i class="bi bi-grid-1x2-fill me-2"></i>{{ ucfirst($config->description) }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                            
                            <!-- Contenu des onglets -->
                            <div class="tab-content" id="configTabsContent">
                                @foreach($configs as $index => $config)
                                    <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                                        id="content-{{ $config->label }}" 
                                        role="tabpanel" 
                                        aria-labelledby="tab-{{ $config->label }}">
                                        
                                        <div class="row g-4">
                                            <div class="col-lg-5">
                                                <!-- Carte de configuration -->
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header d-flex justify-content-between align-items-center bg-white">
                                                        <h5 class="mb-0">Configuration</h5>
                                                        <span class="badge bg-primary">{{ $config->label }}</span>
                                                    </div>
                                                    <div class="card-body">
                                                        @if(is_numeric($config->numero))
                                                            <!-- Configuration par sélection numérique -->
                                                            <div class="mb-4">
                                                                <label class="form-label fw-bold">Style d'affichage</label>
                                                                <select name="configurations[{{ $config->label }}]" 
                                                                        class="form-select form-select-lg mb-3 disposition-selector" 
                                                                        data-target="preview-{{ $config->label }}"
                                                                        data-type="numeric">
                                                                    @if($config->label == 'first_banner')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            slider défilant
                                                                        </option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            carousel défilant
                                                                        </option>
                                                                        {{--<option value="3" {{ $config->numero == '3' ? 'selected' : '' }}>
                                                                            Bannière avec carrousel
                                                                        </option>--}}
                                                                    @elseif($config->label == 'lastest_prods')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            slider défilant
                                                                        </option>
<<<<<<< HEAD
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Grille défilante
                                                                        </option>
                                                                        {{--<option value="3" {{ $config->numero == '3' ? 'selected' : '' }}>
=======
                                                                        {{--<option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Grille à 4 colonnes
                                                                        </option>
                                                                        <option value="3" {{ $config->numero == '3' ? 'selected' : '' }}>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                                                                            Liste horizontale
                                                                        </option>--}}
                                                                    {{--@elseif($config->label == 'product_details')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            Mode classique
                                                                        </option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Mode moderne
                                                                        </option>
                                                                    @elseif($config->label == 'categ_layout')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            Disposition en grille
                                                                        </option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Disposition en liste
                                                                        </option>--}}
                                                                    {{--@elseif($config->label == 'deal_of_week')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            Affichage avec minuteur
                                                                        </option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Affichage simple
                                                                        </option>--}}
                                                                    @elseif($config->label == 'preloader')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            chargement Panier
                                                                        </option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Cubes animés
                                                                        </option>
                                                                        {{--<option value="3" {{ $config->numero == '3' ? 'selected' : '' }}>
                                                                            Sans préchargeur
                                                                        </option>--}}
                                                                    @else
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>Option 1</option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>Option 2</option>
                                                                        <option value="3" {{ $config->numero == '3' ? 'selected' : '' }}>Option 3</option>
                                                                    @endif
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="alert alert-info">
                                                                <i class="bi bi-info-circle me-2"></i>
                                                                Changer l'option modifiera l'affichage de cette section sur le site.
                                                            </div>
                                                        @else
                                                            <!-- Configuration par texte -->
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Contenu textuel</label>
                                                                <div class="input-group mb-3">
                                                                    <span class="input-group-text"><i class="bi bi-type"></i></span>
                                                                    <textarea name="configurations[{{ $config->label }}]" 
                                                                              class="form-control text-content-editor" 
                                                                              data-target="preview-{{ $config->label }}" 
                                                                              rows="6">{{ $config->numero }}</textarea>
                                                                </div>
                                                                <div class="d-flex justify-content-end mb-3">
                                                                    <div class="btn-group btn-group-sm" role="group">
                                                                        <button type="button" class="btn btn-outline-secondary format-btn" data-format="bold" data-editor="{{ $config->label }}">
                                                                            <i class="bi bi-type-bold"></i>
                                                                        </button>
                                                                        <button type="button" class="btn btn-outline-secondary format-btn" data-format="italic" data-editor="{{ $config->label }}">
                                                                            <i class="bi bi-type-italic"></i>
                                                                        </button>
                                                                        <button type="button" class="btn btn-outline-secondary format-btn" data-format="underline" data-editor="{{ $config->label }}">
                                                                            <i class="bi bi-type-underline"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="alert alert-info">
                                                                    <i class="bi bi-info-circle me-2"></i>
                                                                    Ce texte sera affiché dans la section {{ $config->description }}. 
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-7">
                                                <!-- Carte de prévisualisation -->
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header bg-white">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h5 class="mb-0">
                                                                <i class="bi bi-eye me-2"></i>Prévisualisation
                                                            </h5>
                                                            <span class="badge bg-secondary disposition-text">
                                                                @if(is_numeric($config->numero))
                                                                    Option {{ $config->numero }}
                                                                @else
                                                                    Zone de texte
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div id="preview-{{ $config->label }}" class="preview-container card-body p-0" 
                                                         data-config-type="{{ is_numeric($config->numero) ? 'numeric' : 'text' }}"
                                                         data-config-label="{{ $config->label }}"
                                                         data-config-value="{{ $config->numero }}">
                                                        <div class="preview-content">
                                                            <div class="d-flex justify-content-center align-items-center p-5 bg-light">
                                                                <div class="text-center">
                                                                    <div class="spinner-border text-primary mb-3" role="status">
                                                                        <span class="visually-hidden">Chargement...</span>
                                                                    </div>
                                                                    <p class="mb-0 text-muted">Chargement de l'aperçu...</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="card-footer bg-light">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <small class="text-muted">
                                                                <i class="bi bi-info-circle me-1"></i>
                                                                Aperçu indicatif de la zone concernée
                                                            </small>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary refresh-preview" 
                                                                    data-target="preview-{{ $config->label }}">
                                                                <i class="bi bi-arrow-clockwise me-1"></i>Actualiser
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Aucune configuration disponible.
                            </div>
                        @endif
                        
                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" id="resetConfigBtn">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Réinitialiser
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour la gestion des aperçus dynamiques -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Initialisation des prévisualisations au chargement
    initPreviews();
    
    // Gestion des sélecteurs de disposition
    document.querySelectorAll('.disposition-selector').forEach(select => {
        select.addEventListener('change', function() {
            updateNumericPreview(this);
        });
    });
    
    // Gestion des éditeurs de texte
    document.querySelectorAll('.text-content-editor').forEach(editor => {
        editor.addEventListener('input', function() {
            // Pas d'actualisation en temps réel pour l'aperçu du texte
        });
    });
    
    // Gestion des boutons de formatage
    document.querySelectorAll('.format-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const format = this.getAttribute('data-format');
            const editorId = this.getAttribute('data-editor');
            const textarea = document.querySelector(`textarea[name="configurations[${editorId}]"]`);
            
            if (textarea) {
                applyFormat(textarea, format);
            }
        });
    });
    
    // Gestion des boutons d'actualisation
    document.querySelectorAll('.refresh-preview').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const container = document.getElementById(targetId);
            
            if (container) {
                const configType = container.getAttribute('data-config-type');
                
                if (configType === 'numeric') {
                    const selector = document.querySelector(`.disposition-selector[data-target="${targetId}"]`);
                    if (selector) {
                        updateNumericPreview(selector);
                    }
                } else {
                    const textEditor = document.querySelector(`.text-content-editor[data-target="${targetId}"]`);
                    if (textEditor) {
                        updateTextPreview(container);
                    }
                }
            }
        });
    });
    
    // Gestion du bouton de réinitialisation
    document.getElementById('resetConfigBtn').addEventListener('click', function() {
        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: "Cette action réinitialisera toutes les configurations.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, réinitialiser',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.reload();
            }
        });
    });
    
    // Fonction pour initialiser toutes les prévisualisations
    function initPreviews() {
        document.querySelectorAll('.preview-container').forEach(container => {
            const configType = container.getAttribute('data-config-type');
            
            if (configType === 'numeric') {
                const selector = document.querySelector(`.disposition-selector[data-target="${container.id}"]`);
                if (selector) {
                    updateNumericPreview(selector);
                }
            } else {
                updateTextPreview(container);
            }
        });
    }
    
    // Fonction pour appliquer un format au texte
    function applyFormat(textarea, format) {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        let formattedText = '';
        
        switch(format) {
            case 'bold':
                formattedText = `<strong>${selectedText}</strong>`;
                break;
            case 'italic':
                formattedText = `<em>${selectedText}</em>`;
                break;
            case 'underline':
                formattedText = `<u>${selectedText}</u>`;
                break;
            default:
                formattedText = selectedText;
        }
        
        textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        textarea.focus();
        textarea.selectionStart = start + formattedText.length;
        textarea.selectionEnd = start + formattedText.length;
    }
    
    // Fonction pour mettre à jour l'aperçu numérique
    function updateNumericPreview(selectElement) {
        const targetId = selectElement.getAttribute('data-target');
        const previewContainer = document.getElementById(targetId);
        const previewContent = previewContainer.querySelector('.preview-content');
        const dispositionText = document.querySelector(`#${targetId}`).closest('.card').querySelector('.disposition-text');
        const selectedValue = selectElement.value;
        const selectedText = selectElement.options[selectElement.selectedIndex].text;
        const configLabel = previewContainer.getAttribute('data-config-label');
        
        // Met à jour le texte descriptif
        dispositionText.textContent = `Option ${selectedValue}`;
        
        // Affiche un indicateur de chargement
        showLoadingPreview(previewContent);
        
        // Temporisation pour simuler le chargement
        setTimeout(() => {
<<<<<<< HEAD
            // Structure avec onglets responsive
            previewContent.innerHTML = configLabel == "preloader" 
            ? 
            `
            <div class="d-flex justify-content-center align-items-center p-0 position-relative preview-wrapper">
                <video class="w-100 h-100" autoplay loop muted>
                    <source src="/assets/config/video/${configLabel}_${selectedValue}.mp4" type="video/mp4">
                    Votre navigateur ne supporte pas la lecture vidéo.
                </video>
            </div>
            `
            : `
                <div class="preview-responsive">
                    <!-- Navigation par onglets pour responsive -->
                    <ul class="nav nav-pills nav-fill mb-3 bg-light p-2" id="responsive-tabs-${configLabel}" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" 
                                    id="desktop-tab-${configLabel}" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#desktop-${configLabel}" 
                                    type="button" role="tab" 
                                    aria-selected="true">
                                <i class="bi bi-display me-2"></i>Desktop
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" 
                                    id="tablet-tab-${configLabel}" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#tablet-${configLabel}" 
                                    type="button" role="tab" 
                                    aria-selected="false">
                                <i class="bi bi-tablet me-2"></i>Tablette
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" 
                                    id="mobile-tab-${configLabel}" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#mobile-${configLabel}" 
                                    type="button" role="tab" 
                                    aria-selected="false">
                                <i class="bi bi-phone me-2"></i>Mobile
                            </button>
                        </li>
                    </ul>
                    
                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="responsive-content-${configLabel}" style="max-height:400px;">
                        <!-- Vue Desktop -->
                        <div class="tab-pane fade show active preview-device" 
                            id="desktop-${configLabel}" 
                            role="tabpanel">
                            <div class="device-frame desktop-frame">
                                <video class="w-100 h-100" autoplay loop muted style="width:100%; heigh:100%; object-fit:fill;">
                                    <source src="/assets/config/video/${configLabel}_${selectedValue}_desktop.mp4" type="video/mp4">
                                    Votre navigateur ne supporte pas la lecture vidéo.
                                </video>
                            </div>
                        </div>
                        
                        <!-- Vue Tablette -->
                        <div class="tab-pane fade preview-device" 
                            id="tablet-${configLabel}" 
                            role="tabpanel">
                            <div class="device-frame tablet-frame">
                                <video class="w-100 h-100" autoplay loop muted style="width:100%; heigh:100%; object-fit:fill;">
                                    <source src="/assets/config/video/${configLabel}_${selectedValue}_tablet.mp4" type="video/mp4">
                                    Votre navigateur ne supporte pas la lecture vidéo.
                                </video>
                            </div>
                        </div>
                        
                        <!-- Vue Mobile -->
                        <div class="tab-pane fade preview-device" 
                            id="mobile-${configLabel}" 
                            role="tabpanel">
                            <div class="device-frame mobile-frame">
                                <video class="w-100 h-100" autoplay loop muted style="width:100%; heigh:100%; object-fit:fill;">
                                    <source src="/assets/config/video/${configLabel}_${selectedValue}_mobile.mp4" type="video/mp4">
                                    Votre navigateur ne supporte pas la lecture vidéo.
                                </video>
                            </div>
                        </div>
                    </div>
=======
            // Pour les options numériques, on charge une vidéo
            previewContent.innerHTML = `
                <div class="d-flex justify-content-center align-items-center p-0 position-relative preview-wrapper">
                    <video class="w-100 h-100" autoplay loop muted>
                        <source src="/assets/config/video/${configLabel}_${selectedValue}.mp4" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                </div>
            `;
            
            // Gestion des erreurs de chargement vidéo
<<<<<<< HEAD
            const videos = previewContent.querySelectorAll('video');
            videos.forEach(video => {
                video.addEventListener('error', function() {
                    const tabPane = this.closest('.tab-pane');
                    const deviceType = tabPane.id.split('-')[0]; // desktop, tablet ou mobile
                    
                    // Fallback en cas d'erreur pour chaque appareil
                    tabPane.querySelector('.device-frame').innerHTML = getDeviceFallbackPreview(configLabel, selectedValue, selectedText, deviceType);
                });
            });
        }, 500);
    }

    // Nouvelle fonction pour les fallbacks spécifiques aux appareils
    function getDeviceFallbackPreview(configLabel, value, text, deviceType) {
        let icon = '';
        
        // Sélection d'icône en fonction du label
        switch(configLabel) {
            case 'first_banner':
                icon = 'image-fill';
                break;
            case 'lastest_prods':
                icon = 'grid-3x3-gap-fill';
                break;
            case 'preloader':
                icon = 'hourglass-split';
                break;
            default:
                icon = 'card-text';
        }
        
        let deviceIcon = 'display';
        let deviceName = 'Desktop';
        
        switch(deviceType) {
            case 'tablet':
                deviceIcon = 'tablet';
                deviceName = 'Tablette';
                break;
            case 'mobile':
                deviceIcon = 'phone';
                deviceName = 'Mobile';
                break;
        }
        
        return `
            <div class="d-flex justify-content-center align-items-center bg-secondary p-4 text-white h-100">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="bi bi-${icon}" style="font-size: 2rem;"></i>
                        <i class="bi bi-${deviceIcon}" style="font-size: 1.5rem;"></i>
                    </div>
                    <h4 class="mb-2">${text}</h4>
                    <p class="mb-0">${configLabel} - Option ${value} - Vue ${deviceName}</p>
                </div>
            </div>
        `;
    }
=======
            const video = previewContent.querySelector('video');
            video.addEventListener('error', function() {
                // Fallback en cas d'erreur
                previewContent.innerHTML = getFallbackPreview(configLabel, selectedValue, selectedText);
            });
        }, 500);
    }
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    
    // Fonction pour mettre à jour l'aperçu textuel
    function updateTextPreview(container) {
        const previewContent = container.querySelector('.preview-content');
        const configLabel = container.getAttribute('data-config-label');
        
        // Affiche un indicateur de chargement
        showLoadingPreview(previewContent);
        
        // Temporisation pour simuler le chargement
        setTimeout(() => {
            // Pour les zones de texte, on affiche une image statique
            previewContent.innerHTML = `
                <div class="d-flex justify-content-center align-items-center p-0 position-relative preview-wrapper">
                    <img src="/assets/config/photos/${configLabel}_preview.jpeg" class="img-fluid w-100" style="object-fit:fill;" alt="Aperçu de la zone de texte">
                </div>
            `;
            
            // Gestion des erreurs de chargement d'image
            const img = previewContent.querySelector('img');
            img.addEventListener('error', function() {
                // Fallback en cas d'erreur
                previewContent.innerHTML = getTextFallbackPreview(configLabel);
            });
        }, 500);
    }
    
    // Fonction pour afficher un indicateur de chargement
    function showLoadingPreview(container) {
        container.innerHTML = `
            <div class="d-flex justify-content-center align-items-center p-5 bg-light">
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mb-0 text-muted">Chargement de l'aperçu...</p>
                </div>
            </div>
        `;
    }
    
    // Fonction pour obtenir une prévisualisation de repli pour les options numériques
    function getFallbackPreview(configLabel, value, text) {
        let icon = '';
        
        // Sélection d'icône en fonction du label
        switch(configLabel) {
            case 'First_banner':
                icon = 'image-fill';
                break;
            case 'Lastest_prods':
                icon = 'grid-3x3-gap-fill';
                break;
            case 'Product_details':
                icon = 'info-square-fill';
                break;
            case 'Categ_layout':
                icon = 'collection-fill';
                break;
            case 'Deal_of_week':
                icon = 'clock-fill';
                break;
            case 'Preloader':
                icon = 'hourglass-split';
                break;
            default:
                icon = 'card-text';
        }
        
        return `
            <div class="d-flex justify-content-center align-items-center bg-secondary p-5 text-white">
                <div class="text-center">
                    <i class="bi bi-${icon} mb-3" style="font-size: 3rem;"></i>
                    <h3 class="mb-2">${text}</h3>
                    <p class="mb-0">${configLabel} - Option ${value}</p>
                </div>
            </div>
        `;
    }
    
    // Fonction pour obtenir une prévisualisation de repli pour le texte
    function getTextFallbackPreview(configLabel) {
        let title = '';
        
        // Titre en fonction du label
        switch(configLabel) {
            case 'Categ_description':
                title = 'Description de catégorie';
                break;
            case 'Product_description':
                title = 'Description de produit';
                break;
            case 'Service_description':
                title = 'Description de service';
                break;
            default:
                title = 'Zone de texte';
        }
        
        return `
            <div class="d-flex justify-content-center align-items-center bg-light p-5">
                <div class="text-center">
                    <i class="bi bi-textarea-t mb-3 text-primary" style="font-size: 3rem;"></i>
                    <h3 class="mb-2">${title}</h3>
                    <p class="mb-0 text-muted">Cette zone affichera votre contenu textuel pour ${configLabel}</p>
                </div>
            </div>
        `;
    }
});
</script>

<style>
    /* Styles généraux */
    .card {
        transition: all 0.3s ease;
        border-radius: 0.5rem;
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }
    
    /* Styles pour les onglets */
    .nav-tabs {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    
    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
        padding: 0.8rem 1.2rem;
        border: none;
        border-bottom: 3px solid transparent;
        transition: all 0.2s ease;
    }
    
    .nav-tabs .nav-link:hover {
        border-color: rgba(0,123,255,0.3);
    }
    
    .nav-tabs .nav-link.active {
        color: #007bff;
        background-color: transparent;
        border-bottom: 3px solid #007bff;
    }
    
    /* Styles pour les prévisualisations */
    .preview-container {
        min-height: 300px;
        overflow: hidden;
        background-color: #f8f9fa;
    }

    .preview-wrapper {
        height: 300px;
        overflow: hidden;
    }

    .preview-overlay {
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background-color: rgba(0, 0, 0, 0.5);
        text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
        z-index: 2;
    }

    .preview-content video,
    .preview-content img {
        object-fit: cover;
        height: 100%;
        width: 100%;
    }

<<<<<<< HEAD
    .preview-responsive video {
        object-fit: cover; /* ou contain selon vos besoins */
    }

=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    /* Animation pour le chargement */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .preview-content {
        animation: fadeIn 0.3s ease;
    }
    
    /* Styles pour les boutons et contrôles */
    .btn {
        transition: all 0.2s ease;
    }
    
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    /* Styles spécifiques pour les différents types de prévisualisation */
    .preview-content video {
        background-color: #000;
    }
    
    /* Styles pour les alertes */
    .alert {
        border-radius: 0.5rem;
    }
    
    /* Styles pour les badges */
    .badge {
        font-weight: 500;
        padding: 0.5em 0.8em;
    }
</style>
@endsection