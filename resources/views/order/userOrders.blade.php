@extends('layouts.app')

@section('content')
<!-- Order History Banner -->
<section class="py-5" style="background: url('{{ asset('assets/img/banner/banner_order.jpg') }}') no-repeat center center / cover; color: white; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); mix-blend-mode: multiply;"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-3">Mes Commandes</h1>
                <p class="lead">Consultez l'historique et le statut de toutes vos commandes</p>
            </div>
        </div>
    </div>
</section>

<!-- Orders List -->
<section class="py-5">
    <div class="container">
        <!-- Tabs for Order Status Filter -->
        <ul class="nav nav-tabs mb-4 bg-white" id="ordersTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                    Toutes les commandes
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="processing-tab" data-bs-toggle="tab" data-bs-target="#processing" type="button" role="tab">
                    Validées
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="shipped-tab" data-bs-toggle="tab" data-bs-target="#shipped" type="button" role="tab">
                    Expédiées
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="delivered-tab" data-bs-toggle="tab" data-bs-target="#delivered" type="button" role="tab">
                    Livrées
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button" role="tab">
                    Annulées
                </button>
            </li>
        </ul>

        <!-- Search and Filter -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" id="orderSearch" placeholder="Rechercher une commande...">
                    <button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="dateFilter">
                    <option value="">Trier par date</option>
                    <option value="recent">Plus récentes</option>
                    <option value="oldest">Plus anciennes</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="priceFilter">
                    <option value="">Trier par prix</option>
                    <option value="high">Prix décroissant</option>
                    <option value="low">Prix croissant</option>
                </select>
            </div>
        </div>

        <div class="tab-content" id="ordersTabContent">
            <!-- All Orders Tab -->
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                <!-- Orders Cards -->
                <div class="orders-list">
                    @foreach($orders as $order)
                    @php
                        $statusClasses = [
                            'pending' => 'border-warning',
                            'processing' => 'border-info',
                            'shipped' => 'border-primary',
                            'delivered' => 'border-success',
                            'cancelled' => 'border-danger'
                        ];
                        $statusBadge = [
                            'pending' => 'bg-warning',
                            'processing' => 'bg-info',
                            'shipped' => 'bg-primary',
                            'delivered' => 'bg-success',
                            'cancelled' => 'bg-danger'
                        ];
                        $statusClass = $statusClasses[$order->status->value] ?? 'border-secondary';
                        $badgeClass = $statusBadge[$order->status->value] ?? 'bg-secondary';
                    @endphp
                    <div class="card mb-3 shadow-sm {{ $statusClass }} order-card" data-date="{{ $order->created_at }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title">Commande #{{ $order->id }}</h5>
                                    <p class="card-text text-muted mb-2">
                                        <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}
                                    </p>
                                    <span class="badge {{ $badgeClass }}">{{ $order->status->label() }}</span>
                                </div>
                                <div class="col-md-3 text-md-center my-3 my-md-0">
                                    <p class="mb-0 text-muted">Total</p>
                                    <h5 class="fw-bold">{{ number_format($order->total_price) }} FCFA</h5>
                                </div>
                                <div class="col-md-3 d-flex align-items-center justify-content-md-end justify-content-start">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderDetailsModal{{ $order->id }}">
                                        <i class="fas fa-eye me-1"></i> Voir détails
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if(count($orders) == 0)
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-shopping-bag fa-4x text-muted"></i>
                        </div>
                        <h3>Aucune commande trouvée</h3>
                        <p class="text-muted mb-4">Vous n'avez pas encore passé de commande</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">Commencer mes achats</a>
                    </div>
                    @endif
                </div>
                
                <!-- Pagination -->
                @if(count($orders) > 0)
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
            
            <!-- Other status tabs would be implemented similarly -->
            <div class="tab-pane fade" id="processing" role="tabpanel">
                <!-- Orders Cards -->
                <div class="orders-list">
                    @foreach($orders->where('status',App\Enums\OrderStatus::PROCESSING->value) as $order)
                    @php
                        $statusClasses = [
                            'pending' => 'border-warning',
                            'processing' => 'border-info',
                            'shipped' => 'border-primary',
                            'delivered' => 'border-success',
                            'cancelled' => 'border-danger'
                        ];
                        $statusBadge = [
                            'pending' => 'bg-warning',
                            'processing' => 'bg-info',
                            'shipped' => 'bg-primary',
                            'delivered' => 'bg-success',
                            'cancelled' => 'bg-danger'
                        ];
                        $statusClass = $statusClasses[$order->status->value] ?? 'border-secondary';
                        $badgeClass = $statusBadge[$order->status->value] ?? 'bg-secondary';
                    @endphp
                    <div class="card mb-3 shadow-sm {{ $statusClass }} order-card" data-date="{{ $order->created_at }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title">Commande #{{ $order->id }}</h5>
                                    <p class="card-text text-muted mb-2">
                                        <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}
                                    </p>
                                    <span class="badge {{ $badgeClass }}">{{ $order->status->label() }}</span>
                                </div>
                                <div class="col-md-3 text-md-center my-3 my-md-0">
                                    <p class="mb-0 text-muted">Total</p>
                                    <h5 class="fw-bold">{{ number_format($order->total_price) }} FCFA</h5>
                                </div>
                                <div class="col-md-3 d-flex align-items-center justify-content-md-end justify-content-start">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderDetailsModal{{ $order->id }}">
                                        <i class="fas fa-eye me-1"></i> Voir détails
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if(count($orders->where('status',App\Enums\OrderStatus::PROCESSING->value)) == 0)
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-shopping-bag fa-4x text-muted"></i>
                        </div>
                        <h3>Aucune commande trouvée</h3>
                        <p class="text-muted mb-4">Aucune commande n'a ce statut</p>
                    </div>
                    @endif
                </div>
                
                <!-- Pagination -->
                @if(count($orders->where('status',App\Enums\OrderStatus::PROCESSING->value)) > 0)
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
            <div class="tab-pane fade" id="shipped" role="tabpanel">
            <div class="orders-list">
                    @foreach($orders->where('status',App\Enums\OrderStatus::SHIPPED->value) as $order)
                    @php
                        $statusClasses = [
                            'pending' => 'border-warning',
                            'processing' => 'border-info',
                            'shipped' => 'border-primary',
                            'delivered' => 'border-success',
                            'cancelled' => 'border-danger'
                        ];
                        $statusBadge = [
                            'pending' => 'bg-warning',
                            'processing' => 'bg-info',
                            'shipped' => 'bg-primary',
                            'delivered' => 'bg-success',
                            'cancelled' => 'bg-danger'
                        ];
                        $statusClass = $statusClasses[$order->status->value] ?? 'border-secondary';
                        $badgeClass = $statusBadge[$order->status->value] ?? 'bg-secondary';
                    @endphp
                    <div class="card mb-3 shadow-sm {{ $statusClass }} order-card" data-date="{{ $order->created_at }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title">Commande #{{ $order->id }}</h5>
                                    <p class="card-text text-muted mb-2">
                                        <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}
                                    </p>
                                    <span class="badge {{ $badgeClass }}">{{ $order->status->label() }}</span>
                                </div>
                                <div class="col-md-3 text-md-center my-3 my-md-0">
                                    <p class="mb-0 text-muted">Total</p>
                                    <h5 class="fw-bold">{{ number_format($order->total_price) }} FCFA</h5>
                                </div>
                                <div class="col-md-3 d-flex align-items-center justify-content-md-end justify-content-start">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderDetailsModal{{ $order->id }}">
                                        <i class="fas fa-eye me-1"></i> Voir détails
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if(count($orders->where('status',App\Enums\OrderStatus::SHIPPED->value)) == 0)
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-shopping-bag fa-4x text-muted"></i>
                        </div>
                        <h3>Aucune commande trouvée</h3>
                        <p class="text-muted mb-4">Aucune commande n'a ce statut</p>
                    </div>
                    @endif
                </div>
                
                <!-- Pagination -->
                @if(count($orders->where('status',App\Enums\OrderStatus::SHIPPED->value)) > 0)
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
            <div class="tab-pane fade" id="delivered" role="tabpanel">
            <div class="orders-list">
                    @foreach($orders->where('status',App\Enums\OrderStatus::DELIVERED->value) as $order)
                    @php
                        $statusClasses = [
                            'pending' => 'border-warning',
                            'processing' => 'border-info',
                            'shipped' => 'border-primary',
                            'delivered' => 'border-success',
                            'cancelled' => 'border-danger'
                        ];
                        $statusBadge = [
                            'pending' => 'bg-warning',
                            'processing' => 'bg-info',
                            'shipped' => 'bg-primary',
                            'delivered' => 'bg-success',
                            'cancelled' => 'bg-danger'
                        ];
                        $statusClass = $statusClasses[$order->status->value] ?? 'border-secondary';
                        $badgeClass = $statusBadge[$order->status->value] ?? 'bg-secondary';
                    @endphp
                    <div class="card mb-3 shadow-sm {{ $statusClass }} order-card" data-date="{{ $order->created_at }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title">Commande #{{ $order->id }}</h5>
                                    <p class="card-text text-muted mb-2">
                                        <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}
                                    </p>
                                    <span class="badge {{ $badgeClass }}">{{ $order->status->label() }}</span>
                                </div>
                                <div class="col-md-3 text-md-center my-3 my-md-0">
                                    <p class="mb-0 text-muted">Total</p>
                                    <h5 class="fw-bold">{{ number_format($order->total_price) }} FCFA</h5>
                                </div>
                                <div class="col-md-3 d-flex align-items-center justify-content-md-end justify-content-start">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderDetailsModal{{ $order->id }}">
                                        <i class="fas fa-eye me-1"></i> Voir détails
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if(count($orders->where('status',App\Enums\OrderStatus::DELIVERED->value)) == 0)
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-shopping-bag fa-4x text-muted"></i>
                        </div>
                        <h3>Aucune commande trouvée</h3>
                        <p class="text-muted mb-4">Aucune commande n'a ce statut</p>
                    </div>
                    @endif
                </div>
                
                <!-- Pagination -->
                @if(count($orders->where('status',App\Enums\OrderStatus::DELIVERED->value)) > 0)
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
            <div class="tab-pane fade" id="cancelled" role="tabpanel">
            <div class="orders-list">
                    @foreach($orders->where('status',App\Enums\OrderStatus::CANCELED->value) as $order)
                    @php
                        $statusClasses = [
                            'pending' => 'border-warning',
                            'processing' => 'border-info',
                            'shipped' => 'border-primary',
                            'delivered' => 'border-success',
                            'cancelled' => 'border-danger'
                        ];
                        $statusBadge = [
                            'pending' => 'bg-warning',
                            'processing' => 'bg-info',
                            'shipped' => 'bg-primary',
                            'delivered' => 'bg-success',
                            'cancelled' => 'bg-danger'
                        ];
                        $statusClass = $statusClasses[$order->status->value] ?? 'border-secondary';
                        $badgeClass = $statusBadge[$order->status->value] ?? 'bg-secondary';
                    @endphp
                    <div class="card mb-3 shadow-sm {{ $statusClass }} order-card" data-date="{{ $order->created_at }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title">Commande #{{ $order->id }}</h5>
                                    <p class="card-text text-muted mb-2">
                                        <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}
                                    </p>
                                    <span class="badge {{ $badgeClass }}">{{ $order->status->label() }}</span>
                                </div>
                                <div class="col-md-3 text-md-center my-3 my-md-0">
                                    <p class="mb-0 text-muted">Total</p>
                                    <h5 class="fw-bold">{{ number_format($order->total_price) }} FCFA</h5>
                                </div>
                                <div class="col-md-3 d-flex align-items-center justify-content-md-end justify-content-start">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderDetailsModal{{ $order->id }}">
                                        <i class="fas fa-eye me-1"></i> Voir détails
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if(count($orders->where('status',App\Enums\OrderStatus::CANCELED->value)) == 0)
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-shopping-bag fa-4x text-muted"></i>
                        </div>
                        <h3>Aucune commande trouvée</h3>
                        <p class="text-muted mb-4">Aucune commande n'a ce statut</p>
                    </div>
                    @endif
                </div>
                
                <!-- Pagination -->
                @if(count($orders->where('status',App\Enums\OrderStatus::CANCELED->value)) > 0)
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Order Detail Modals -->
@foreach($orders as $order)
    @php
        $statusClasses = [
            'pending' => 'bg-warning',
            'processing' => 'bg-info',
            'shipped' => 'bg-primary',
            'delivered' => 'bg-success',
            'cancelled' => 'bg-danger'
        ];
        $statusClass = $statusClasses[$order->status->value] ?? 'bg-secondary';
    @endphp
    <div class="modal fade" id="orderDetailsModal{{ $order->id }}" tabindex="-1" aria-labelledby="orderDetailsModalLabel{{ $order->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsModalLabel{{ $order->id }}">Détails de la commande #{{ $order->id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Order Status Banner -->
                    <div class="bg-light p-3 rounded mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-2">Statut: <span class="badge {{ $statusClass }}">{{ $order->status->label() }}</span></h6>
                                <p class="mb-0"><i class="far fa-calendar-alt me-1"></i> Commandé le {{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}</p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <h6 class="fw-bold mb-2">Total: {{ number_format($order->total_price) }} FCFA</h6>
                                <p class="mb-0">Paiement: {{ $order->payment_method->label() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Progress -->
                    <div class="order-progress mb-4">
                        <h6 class="fw-bold mb-3">Suivi de la commande</h6>
                        <div class="progress-track">
                            <ul id="progressbar">
                                <li class="step0 active" id="ordered">
                                    <span>Commandée</span>
                                    <small>{{ $order->created_at->format('d/m/Y') }}</small>
                                </li>
                                <li class="step0 {{ in_array($order->status->value, [\App\Enums\OrderStatus::PROCESSING->value, \App\Enums\OrderStatus::SHIPPED->value, \App\Enums\OrderStatus::DELIVERED->value]) ? 'active' : '' }}" id="processing">
                                    <span>En cours</span>
                                    <small>{{ in_array($order->status->value, [\App\Enums\OrderStatus::PROCESSING->value, \App\Enums\OrderStatus::SHIPPED->value, \App\Enums\OrderStatus::DELIVERED->value]) ? $order->updated_at->format('d/m/Y') : '' }}</small>
                                </li>
                                <li class="step0 {{ in_array($order->status->value, [\App\Enums\OrderStatus::SHIPPED->value, \App\Enums\OrderStatus::DELIVERED->value]) ? 'active' : '' }}" id="shipped">
                                    <span>Expédiée</span>
                                    <small>{{ in_array($order->status->value, [\App\Enums\OrderStatus::SHIPPED->value, \App\Enums\OrderStatus::DELIVERED->value]) ? $order->updated_at->format('d/m/Y') : '' }}</small>
                                </li>
                                <li class="step0 {{ $order->status->value == \App\Enums\OrderStatus::DELIVERED->value ? 'active' : '' }}" id="delivered">
                                    <span>Livrée</span>
                                    <small>{{ $order->status->value == \App\Enums\OrderStatus::DELIVERED->value ? $order->updated_at->format('d/m/Y') : '' }}</small>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Products Table -->
                    <h6 class="fw-bold mb-3">Articles commandés</h6>
                    <div class="table-responsive">
                        <div class="overflow-auto">
                            <table class="table align-middle" style="min-width: 600px;">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Produit</th>
                                        <th scope="col">Prix unitaire</th>
                                        <th scope="col">Quantité</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                                <div class="ms-3">
                                                    <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($item->price) }} FCFA</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->price * $item->quantity) }} FCFA</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total</td>
                                        <td class="fw-bold">{{ number_format($order->total_price) }} FCFA</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Shipping Address -->
                    <div class="row mt-4">
                        @if($order->status->value == 'cancelled')
                        <div class="col-md-6 mt-3 mt-md-0">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3 text-danger"><i class="fas fa-ban me-2"></i>Informations d'annulation</h6>
                                    <p class="mb-2"><strong>Motif :</strong> {{ $order->cancellation_reason }}</p>
                                    <p class="mb-0"><strong>Date :</strong> {{ $order->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <a href="#" class="btn btn-outline-primary"><i class="fas fa-file-invoice me-1"></i> Télécharger la facture</a> -->
                    @if($order->status->value == 'pending' || $order->status->value == 'processing')
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal{{ $order->id }}">
                        <i class="fas fa-times-circle me-1"></i> Annuler la commande
                    </button>
                    @endif
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal for Order Cancellation -->
    <div class="modal fade" id="cancelOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Annuler la commande #{{ $order->id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir annuler cette commande ? Cette action ne peut pas être annulée.</p>
                    <form method="POST" id="cancelform" action="{{ route('order.canceled_order', $order->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="cancelReason{{ $order->id }}" class="form-label">Motif d'annulation</label>
                            <select name="cancelled_reason" class="form-select" id="cancelReason{{ $order->id }}" required>
                                <option value="">Sélectionnez un motif</option>
                                <option value="J'ai changé d'avis">J'ai changé d'avis</option>
                                <option value="J'ai trouvé moins cher ailleurs">J'ai trouvé moins cher ailleurs</option>
                                <option value="Erreur de commande">Erreur de commande</option>
                                <option value="Autre raison">Autre raison</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cancelComment{{ $order->id }}" class="form-label">Commentaire (facultatif)</label>
                            <textarea class="form-control" id="cancelComment{{ $order->id }}" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" name="sumit" class="btn btn-danger">Confirmer l'annulation</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@section('styles')
<style>

    .nav-link{
        color : black;
    }
    .nav-link.active {
        color: var(--bs-primary) !important;
        background: gray;
        border:1px solid var(--bs-secondary) !important;
    }
    /* Order Card Styles */
    .order-card {
        transition: all 0.3s ease;
        border-left-width: 5px !important;
    }
    
    .order-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
    }
    
    /* Progress Tracker Styles */
    .progress-track {
        margin-top: 15px;
        margin-bottom: 30px;
        position: relative;
        padding-left: 40px;
        margin-left: 5%;
        margin-right: 5%;
    }
    
    #progressbar {
        margin-bottom: 30px;
        overflow: hidden;
        color: #455a64;
        padding-left: 0;
        margin-top: 30px;
    }
    
    #progressbar li {
        list-style-type: none;
        font-size: 13px;
        width: 25%;
        float: left;
        position: relative;
        font-weight: 400;
    }
    
    #progressbar li:before {
        width: 30px;
        height: 30px;
        line-height: 28px;
        display: block;
        font-size: 16px;
        background: #e9ecef;
        border-radius: 50%;
        margin: auto;
        padding: 0;
        border: 2px solid #e9ecef;
        content: '';
        text-align: center;
        position: relative;
        z-index: 1;
    }
    
    #progressbar li.active:before {
        background: #4bb7a5;
        border-color: #4bb7a5;
        color: white;
        content: '✓';
    }
    
    #progressbar li:after {
        content: '';
        width: 100%;
        height: 3px;
        background: #e9ecef;
        position: absolute;
        left: 0;
        top: 15px;
        z-index: 0;
    }
    
    #progressbar li:first-child:after {
        width: 50%;
        left: 50%;
    }
    
    #progressbar li:last-child:after {
        width: 50%;
    }
    
    #progressbar li.active:after {
        background: #4bb7a5;
    }
    
    #progressbar li span {
        font-weight: 500;
        display: block;
        margin-top: 8px;
        text-align: center;
    }
    
    #progressbar li small {
        display: block;
        text-align: center;
        font-size: 11px;
        color: #6c757d;
    }
    
    /* Responsive styles */
    @media (max-width: 767.98px) {
        #progressbar li {
            font-size: 11px;
        }
        
        #progressbar li:before {
            width: 25px;
            height: 25px;
            line-height: 23px;
            font-size: 14px;
        }
        
        #progressbar li:after {
            top: 12px;
        }
        
        #progressbar li span {
            font-size: 11px;
        }
        
        #progressbar li small {
            font-size: 9px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
 $(document).ready(function() {
    // Gérer correctement l'enchaînement des modales
    $('.modal').on('hidden.bs.modal', function () {
        // Vérifier si une autre modale est encore ouverte
        if ($('.modal:visible').length) {
            // Si une autre modale est visible, conserver les classes nécessaires
            $('body').addClass('modal-open');
            $('.modal-backdrop').last().show();
        } else {
            // Si aucune modale n'est visible, nettoyer complètement
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
        }
    });

    // Gérer l'ouverture de la modale d'annulation depuis la modale de détails
    $('[data-bs-target^="#cancelOrderModal"]').on('click', function() {
        // Récupérer l'ID de la modale de détails parente
        var detailsModalId = $(this).closest('.modal').attr('id');
        
        // Fermer la modale de détails proprement
        $('#' + detailsModalId).modal('hide');
        
        // Stocker l'ID pour pouvoir y revenir si nécessaire
        $($(this).data('bs-target')).data('parent-modal', detailsModalId);
        
        // Petit délai pour éviter les conflits d'animation
        setTimeout(function() {
            // Ouvrir la modale d'annulation
            $($(this).data('bs-target')).modal('show');
        }.bind(this), 150);
    });

    // Gérer le retour à la modale de détails lors de la fermeture de la modale d'annulation
    $('[id^="cancelOrderModal"]').on('hidden.bs.modal', function(e) {
        // Si on ferme avec le bouton "Confirmer l'annulation", ne pas rouvrir la modale de détails
        if ($(e.target).data('confirmed')) {
            return;
        }
        
        // Récupérer l'ID de la modale parente si elle existe
        var parentModalId = $(this).data('parent-modal');
        if (parentModalId) {
            // Réouvrir la modale de détails après un court délai
            setTimeout(function() {
                $('#' + parentModalId).modal('show');
            }, 150);
        }
    });

    checkUrlAndOpenModal();

    // Marquer la modale comme confirmée lors du clic sur le bouton d'annulation
    $('.btn-danger:contains("Confirmer l\'annulation")').on('click', function() {
        $(this).closest('.modal').data('confirmed', true);
        $('#cancelform').submit();
        $(this).closest('.modal').modal('hide');
    });

    // Search functionality - s'applique uniquement à l'onglet actif
    $('#orderSearch').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        const activeTab = $('.tab-pane.active');
        
        activeTab.find('.order-card').each(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
    
    // Date filter - s'applique uniquement à l'onglet actif
    $('#dateFilter').on('change', function() {
        const value = $(this).val();
        const activeTab = $('.tab-pane.active');
        const container = activeTab.find('.orders-list');
        
        if (value === '') return; // Ne rien faire si l'option par défaut est sélectionnée
        
        const items = activeTab.find('.order-card').get();
        
        if (value === 'recent') {
            sortByDate(items, true);
        } else if (value === 'oldest') {
            sortByDate(items, false);
        }
        
        $(container).append(items);
    });
    
    // Price filter - s'applique uniquement à l'onglet actif
    $('#priceFilter').on('change', function() {
        const value = $(this).val();
        const activeTab = $('.tab-pane.active');
        const container = activeTab.find('.orders-list');
        
        if (value === '') return; // Ne rien faire si l'option par défaut est sélectionnée
        
        const items = activeTab.find('.order-card').get();
        
        if (value === 'high') {
            sortByPrice(items, true);
        } else if (value === 'low') {
            sortByPrice(items, false);
        }
        
        $(container).append(items);
    });
    
    // Réinitialiser les filtres lors du changement d'onglet
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
        $('#orderSearch').val('');
        $('#dateFilter').val('');
        $('#priceFilter').val('');
    });
    
    function sortByDate(items, isDesc) {
        items.sort(function(a, b) {
            const dateA = new Date($(a).data('date'));
            const dateB = new Date($(b).data('date'));

            // Comparaison descendante ou ascendante
            return isDesc ? dateB - dateA : dateA - dateB;
        });
        
        return items;
    }
    
    function sortByPrice(items, isDesc) {
        items.sort(function(a, b) {
            // Extraire seulement les chiffres du texte du prix
            const priceA = parseInt($(a).find('.fw-bold:contains("FCFA")').text().replace(/[^\d]/g, ''));
            const priceB = parseInt($(b).find('.fw-bold:contains("FCFA")').text().replace(/[^\d]/g, ''));
            
            return isDesc ? priceB - priceA : priceA - priceB;
        });
        
        return items;
    }

    function checkUrlAndOpenModal() {
        const urlParams = new URLSearchParams(window.location.search);
        const orderId = urlParams.get('id');
        
        if (orderId) {
            const modalId = `#orderDetailsModal${orderId}`;
            
            if ($(modalId).length) {
                setTimeout(function() {
                    $(modalId).modal('show');
                }, 300);
            }
        }
    }
});
</script>
@endsection