@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <h2 class="mb-2 mb-md-0"><i class="bi bi-gear-fill me-2"></i>Configuration des Sections</h2>
                <nav aria-label="breadcrumb" class="mt-2 mt-md-0">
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
                            <!-- Navigation par onglets - Responsive avec dropdown sur mobile -->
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
                                        
                                        <div class="row g-3 g-lg-4">
                                            <!-- Configuration - Mobile d'abord, Desktop ensuite -->
                                            <div class="col-12 col-xl-5 order-2 order-xl-1">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center bg-white">
                                                        <h5 class="mb-2 mb-sm-0">Configuration</h5>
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
                                                                    @elseif($config->label == 'lastest_prods')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            slider défilant
                                                                        </option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Grille défilante
                                                                        </option>
                                                                    @elseif($config->label == 'preloader')
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>
                                                                            chargement Panier
                                                                        </option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>
                                                                            Cubes animés
                                                                        </option>
                                                                    @else
                                                                        <option value="1" {{ $config->numero == '1' ? 'selected' : '' }}>Option 1</option>
                                                                        <option value="2" {{ $config->numero == '2' ? 'selected' : '' }}>Option 2</option>
                                                                        <option value="3" {{ $config->numero == '3' ? 'selected' : '' }}>Option 3</option>
                                                                    @endif
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="alert alert-info">
                                                                <i class="bi bi-info-circle me-2"></i>
                                                                <span class="d-none d-sm-inline">Changer l'option modifiera l'affichage de cette section sur le site.</span>
                                                                <span class="d-sm-none">Modifie l'affichage de cette section.</span>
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
                                                                            <span class="d-none d-sm-inline ms-1">Gras</span>
                                                                        </button>
                                                                        <button type="button" class="btn btn-outline-secondary format-btn" data-format="italic" data-editor="{{ $config->label }}">
                                                                            <i class="bi bi-type-italic"></i>
                                                                            <span class="d-none d-sm-inline ms-1">Italique</span>
                                                                        </button>
                                                                        <button type="button" class="btn btn-outline-secondary format-btn" data-format="underline" data-editor="{{ $config->label }}">
                                                                            <i class="bi bi-type-underline"></i>
                                                                            <span class="d-none d-sm-inline ms-1">Souligné</span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="alert alert-info">
                                                                    <i class="bi bi-info-circle me-2"></i>
                                                                    <span class="d-none d-md-inline">Ce texte sera affiché dans la section {{ $config->description }}.</span>
                                                                    <span class="d-md-none">Texte affiché dans {{ $config->description }}.</span>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Prévisualisation - Mobile d'abord, Desktop ensuite -->
                                            <div class="col-12 col-xl-7 order-1 order-xl-2">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header bg-white">
                                                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                                                            <h5 class="mb-2 mb-sm-0">
                                                                <i class="bi bi-eye me-2"></i>
                                                                <span class="d-none d-sm-inline">Prévisualisation</span>
                                                                <span class="d-sm-none">Aperçu</span>
                                                            </h5>
                                                            <span class="badge bg-secondary disposition-text">
                                                                @if(is_numeric($config->numero))
                                                                    <span class="d-none d-sm-inline">Option {{ $config->numero }}</span>
                                                                    <span class="d-sm-none">Opt. {{ $config->numero }}</span>
                                                                @else
                                                                    <span class="d-none d-sm-inline">Zone de texte</span>
                                                                    <span class="d-sm-none">Texte</span>
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div id="preview-{{ $config->label }}" class="preview-container card-body p-0" 
                                                         data-config-type="{{ is_numeric($config->numero) ? 'numeric' : 'text' }}"
                                                         data-config-label="{{ $config->label }}"
                                                         data-config-value="{{ $config->numero }}">
                                                        <div class="preview-content">
                                                            <div class="d-flex justify-content-center align-items-center p-3 p-md-5 bg-light">
                                                                <div class="text-center">
                                                                    <div class="spinner-border text-primary mb-3" role="status">
                                                                        <span class="visually-hidden">Chargement...</span>
                                                                    </div>
                                                                    <p class="mb-0 text-muted small">
                                                                        <span class="d-none d-sm-inline">Chargement de l'aperçu...</span>
                                                                        <span class="d-sm-none">Chargement...</span>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="card-footer bg-light">
                                                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                                                            <small class="text-muted mb-2 mb-sm-0">
                                                                <i class="bi bi-info-circle me-1"></i>
                                                                <span class="d-none d-md-inline">Aperçu indicatif de la zone concernée</span>
                                                                <span class="d-md-none">Aperçu indicatif</span>
                                                            </small>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary refresh-preview align-self-end align-self-sm-center" 
                                                                    data-target="preview-{{ $config->label }}">
                                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                                <span class="d-none d-sm-inline">Actualiser</span>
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
                        
                        <div class="mt-4 d-flex flex-column flex-sm-row justify-content-between gap-2">
                            <button type="button" class="btn btn-outline-secondary order-2 order-sm-1" id="resetConfigBtn">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>
                                <span class="d-none d-sm-inline">Réinitialiser</span>
                                <span class="d-sm-none">Reset</span>
                            </button>
                            <button type="submit" class="btn btn-primary order-1 order-sm-2">
                                <i class="bi bi-save me-2"></i>
                                <span class="d-none d-sm-inline">Enregistrer les modifications</span>
                                <span class="d-sm-none">Sauvegarder</span>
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

    // Initialisation forcée des dropdowns
    const dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    const dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });
        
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
    const resetBtn = document.getElementById('resetConfigBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if (typeof Swal !== 'undefined') {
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
            } else {
                if (confirm('Êtes-vous sûr de vouloir réinitialiser toutes les configurations ?')) {
                    window.location.reload();
                }
            }
        });
    }
    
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
        
        // Met à jour le texte descriptif de manière responsive
        if (window.innerWidth < 576) {
            dispositionText.innerHTML = `<span class="d-sm-none">Opt. ${selectedValue}</span><span class="d-none d-sm-inline">Option ${selectedValue}</span>`;
        } else {
            dispositionText.textContent = `Option ${selectedValue}`;
        }
        
        // Affiche un indicateur de chargement
        showLoadingPreview(previewContent);
        
        // Temporisation pour simuler le chargement
        setTimeout(() => {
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
                    <ul class="nav nav-pills nav-fill mb-2 bg-light p-1 p-md-2" id="responsive-tabs-${configLabel}" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active small" 
                                    id="desktop-tab-${configLabel}" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#desktop-${configLabel}" 
                                    type="button" role="tab" 
                                    aria-selected="true">
                                <i class="bi bi-display me-1"></i>
                                <span class="d-none d-sm-inline">Desktop</span>
                                <span class="d-sm-none">PC</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link small" 
                                    id="tablet-tab-${configLabel}" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#tablet-${configLabel}" 
                                    type="button" role="tab" 
                                    aria-selected="false">
                                <i class="bi bi-tablet me-1"></i>
                                <span class="d-none d-sm-inline">Tablette</span>
                                <span class="d-sm-none">Tab</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link small" 
                                    id="mobile-tab-${configLabel}" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#mobile-${configLabel}" 
                                    type="button" role="tab" 
                                    aria-selected="false">
                                <i class="bi bi-phone me-1"></i>
                                <span class="d-none d-sm-inline">Mobile</span>
                                <span class="d-sm-none">Mob</span>
                            </button>
                        </li>
                    </ul>
                    
                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="responsive-content-${configLabel}" style="max-height:250px;">
                        <!-- Vue Desktop -->
                        <div class="tab-pane fade show active preview-device" 
                            id="desktop-${configLabel}" 
                            role="tabpanel">
                            <div class="device-frame desktop-frame">
                                <video class="w-100 h-100" autoplay loop muted style="width:100%; height:100%; object-fit:fill;">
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
                                <video class="w-100 h-100" autoplay loop muted style="width:100%; height:100%; object-fit:fill;">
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
                                <video class="w-100 h-100" autoplay loop muted style="width:100%; height:100%; object-fit:fill;">
                                    <source src="/assets/config/video/${configLabel}_${selectedValue}_mobile.mp4" type="video/mp4">
                                    Votre navigateur ne supporte pas la lecture vidéo.
                                </video>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Gestion des erreurs de chargement vidéo
            const videos = previewContent.querySelectorAll('video');
            videos.forEach(video => {
                video.addEventListener('error', function() {
                    const tabPane = this.closest('.tab-pane');
                    const deviceType = tabPane ? tabPane.id.split('-')[0] : 'desktop';
                    
                    // Fallback en cas d'erreur pour chaque appareil
                    if (tabPane) {
                        tabPane.querySelector('.device-frame').innerHTML = getDeviceFallbackPreview(configLabel, selectedValue, selectedText, deviceType);
                    }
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
        
        const isMobile = window.innerWidth < 576;
        
        return `
            <div class="d-flex justify-content-center align-items-center bg-secondary p-2 p-md-4 text-white h-100">
                <div class="text-center">
                    <div class="mb-2 mb-md-3">
                        <i class="bi bi-${icon}" style="font-size: ${isMobile ? '1.5rem' : '2rem'};"></i>
                        <i class="bi bi-${deviceIcon}" style="font-size: ${isMobile ? '1rem' : '1.5rem'};"></i>
                    </div>
                    <h4 class="mb-1 mb-md-2 ${isMobile ? 'h6' : 'h4'}">${text}</h4>
                    <p class="mb-0 small">${configLabel} - Option ${value} - Vue ${deviceName}</p>
                </div>
            </div>
        `;
    }
    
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
        const isMobile = window.innerWidth < 576;
        
        container.innerHTML = `
            <div class="d-flex justify-content-center align-items-center p-3 p-md-5 bg-light">
                <div class="text-center">
                    <div class="spinner-border text-primary mb-2 mb-md-3 ${isMobile ? 'spinner-border-sm' : ''}" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mb-0 text-muted ${isMobile ? 'small' : ''}">
                        ${isMobile ? 'Chargement...' : 'Chargement de l\'aperçu...'}
                    </p>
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
        
        const isMobile = window.innerWidth < 576;
        
        return `
            <div class="d-flex justify-content-center align-items-center bg-secondary p-3 p-md-5 text-white">
                <div class="text-center">
                    <i class="bi bi-${icon} mb-2 mb-md-3" style="font-size: ${isMobile ? '2rem' : '3rem'};"></i>
                    <h3 class="mb-1 mb-md-2 ${isMobile ? 'h5' : 'h3'}">${text}</h3>
                    <p class="mb-0 ${isMobile ? 'small' : ''}">${configLabel} - Option ${value}</p>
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
        
        const isMobile = window.innerWidth < 576;
        
        return `
            <div class="d-flex justify-content-center align-items-center bg-light p-3 p-md-5">
                <div class="text-center">
                    <i class="bi bi-textarea-t mb-2 mb-md-3 text-primary" style="font-size: ${isMobile ? '2rem' : '3rem'};"></i>
                    <h3 class="mb-1 mb-md-2 ${isMobile ? 'h6' : 'h3'}">${title}</h3>
                    <p class="mb-0 text-muted ${isMobile ? 'small' : ''}">
                        ${isMobile ? 'Contenu textuel pour ' + configLabel : 'Cette zone affichera votre contenu textuel pour ' + configLabel}
                    </p>
                </div>
            </div>
        `;
    }
    
    // Gestion du redimensionnement de la fenêtre
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            // Actualise les aperçus lors du redimensionnement pour s'adapter au nouvel affichage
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
        }, 250);
    });
});
</script>

<style>
    /* Styles généraux responsifs */
    .card {
        transition: all 0.3s ease;
        border-radius: 0.5rem;
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }
    
    /* Styles pour les onglets desktop */
    .nav-tabs {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    
    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
        padding: 0.6rem 0.8rem;
        border: none;
        border-bottom: 3px solid transparent;
        transition: all 0.2s ease;
        font-size: 0.9rem;
    }
    
    @media (min-width: 1200px) {
        .nav-tabs .nav-link {
            padding: 0.8rem 1.2rem;
            font-size: 1rem;
        }
    }
    
    .nav-tabs .nav-link:hover {
        border-color: rgba(0,123,255,0.3);
    }
    
    .nav-tabs .nav-link.active {
        color: #007bff;
        background-color: transparent;
        border-bottom: 3px solid #007bff;
    }
    
    /* Styles pour le dropdown mobile */
    .dropdown-menu {
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .dropdown-item.active {
        background-color: #007bff;
        color: white;
    }
    
    /* Styles pour les prévisualisations responsives */
    .preview-container {
        min-height: 250px;
        overflow: hidden;
        background-color: #f8f9fa;
    }
    
    @media (min-width: 768px) {
        .preview-container {
            min-height: 300px;
        }
    }
    
    @media (min-width: 1200px) {
        .preview-container {
            min-height: 350px;
        }
    }

    .preview-wrapper {
        height: 200px;
        overflow: hidden;
    }
    
    @media (min-width: 768px) {
        .preview-wrapper {
            height: 250px;
        }
    }
    
    @media (min-width: 1200px) {
        .preview-wrapper {
            height: 300px;
        }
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

    .preview-responsive video {
        object-fit: cover;
    }
    
    /* Styles pour les onglets de prévisualisation responsive */
    .preview-responsive .nav-pills .nav-link {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
        border-radius: 0.25rem;
    }
    
    @media (min-width: 768px) {
        .preview-responsive .nav-pills .nav-link {
            padding: 0.5rem 0.8rem;
            font-size: 0.9rem;
        }
    }
    
    .preview-responsive .nav-pills .nav-link.active {
        background-color: #007bff;
    }
    
    /* Frames d'appareils responsives */
    .device-frame {
        width: 100%;
        height: 180px;
        border-radius: 0.375rem;
        overflow: hidden;
        background-color: #000;
    }
    
    @media (min-width: 768px) {
        .device-frame {
            height: 200px;
        }
    }
    
    .desktop-frame {
        border: 2px solid #333;
    }
    
    .tablet-frame {
        border: 1px solid #666;
        border-radius: 0.5rem;
    }
    
    .mobile-frame {
        border: 1px solid #999;
        border-radius: 1rem;
    }

    /* Animation pour le chargement */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .preview-content {
        animation: fadeIn 0.3s ease;
    }
    
    /* Styles pour les boutons et contrôles responsifs */
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.4rem;
        font-size: 0.8rem;
    }
    
    @media (min-width: 576px) {
        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    }
    
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    /* Styles spécifiques pour les différents types de prévisualisation */
    .preview-content video {
        background-color: #000;
    }
    
    /* Styles pour les alertes responsives */
    .alert {
        border-radius: 0.5rem;
        font-size: 0.9rem;
    }
    
    @media (max-width: 575.98px) {
        .alert {
            font-size: 0.8rem;
            padding: 0.5rem 0.75rem;
        }
    }
    
    /* Styles pour les badges responsifs */
    .badge {
        font-weight: 500;
        padding: 0.4em 0.6em;
        font-size: 0.8em;
    }
    
    @media (min-width: 576px) {
        .badge {
            padding: 0.5em 0.8em;
            font-size: 0.85em;
        }
    }
    
    /* Styles pour les breadcrumbs responsifs */
    .breadcrumb {
        margin-bottom: 0;
        font-size: 0.85rem;
    }
    
    @media (max-width: 575.98px) {
        .breadcrumb {
            font-size: 0.75rem;
        }
    }
    
    /* Styles pour les titres responsifs */
    h2 {
        font-size: 1.5rem;
    }
    
    @media (min-width: 768px) {
        h2 {
            font-size: 1.75rem;
        }
    }
    
    @media (min-width: 1200px) {
        h2 {
            font-size: 2rem;
        }
    }
    
    h5.card-title {
        font-size: 1rem;
    }
    
    @media (min-width: 768px) {
        h5.card-title {
            font-size: 1.1rem;
        }
    }
    
    @media (min-width: 1200px) {
        h5.card-title {
            font-size: 1.25rem;
        }
    }
    
    /* Optimisations pour les petits écrans */
    @media (max-width: 575.98px) {
        .container-fluid {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .card-header {
            padding: 0.75rem 1rem;
        }
        
        .card-footer {
            padding: 0.75rem 1rem;
        }
        
        .btn {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
        }
        
        .form-select-lg {
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
        }
        
        .input-group-text {
            padding: 0.4rem 0.6rem;
            font-size: 0.8rem;
        }
        
        textarea.form-control {
            font-size: 0.85rem;
        }
    }
    
    /* Améliorations pour les tablettes */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .nav-tabs .nav-link {
            font-size: 0.9rem;
            padding: 0.7rem 1rem;
        }
        
        .btn {
            font-size: 0.9rem;
        }
    }
    
    /* Styles spéciaux pour les écrans ultra-larges */
    @media (min-width: 1400px) {
        .container-fluid {
            max-width: 1320px;
            margin: 0 auto;
        }
        
        .preview-container {
            min-height: 400px;
        }
        
        .preview-wrapper {
            height: 350px;
        }
        
        .device-frame {
            height: 250px;
        }
    }
    
    /* Styles pour l'accessibilité et la lisibilité */
    @media (prefers-reduced-motion: reduce) {
        .card,
        .btn,
        .nav-tabs .nav-link,
        .preview-content {
            transition: none;
        }
        
        .preview-content {
            animation: none;
        }
    }
    
    /* Styles pour le mode sombre (si activé par l'utilisateur) */
    @media (prefers-color-scheme: dark) {
        .bg-light {
            background-color: #343a40 !important;
        }
        
        .text-muted {
            color: #adb5bd !important;
        }
        
        .card {
            background-color: #495057;
            border-color: #6c757d;
        }
        
        .card-header {
            background-color: #6c757d !important;
            border-bottom-color: #adb5bd;
        }
    }
</style>
@endsection