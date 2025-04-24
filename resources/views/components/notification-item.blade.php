{{-- notification-item.blade.php --}}

@php
    $isUnread = !$notification->read_at;
    
    // Déterminer l'icône en fonction du type
    $iconClass = 'fas fa-bell';
    if (isset($notification->data['type'])) {
        switch ($notification->data['type']) {
            case 'order':
                $iconClass = 'fas fa-shopping-cart';
                break;
            case 'user':
                $iconClass = 'fas fa-user';
                break;
            case 'message':
                $iconClass = 'fas fa-envelope';
                break;
            case 'alert':
                $iconClass = 'fas fa-exclamation-triangle';
                break;
        }
    }
@endphp

<div class="notification-item p-3 border-bottom position-relative {{ $isUnread ? 'unread bg-light' : '' }}" 
     data-id="{{ $notification->id }}" 
     @if(isset($notification->data['url'])) style="cursor: pointer;" onclick="handleNotificationClick(event, '{{ $notification->id }}', '{{ $notification->data['url'] ?? '#' }}')" @endif>
    
    <div class="d-flex align-items-start">
        <div class="notification-icon {{ $isUnread ? 'bg-primary text-white' : 'bg-light text-secondary' }} rounded-circle p-2 me-3">
            <i class="{{ $iconClass }}"></i>
        </div>
        <div class="notification-content flex-grow-1">
            <h6 class="mb-1 notification-title {{ $isUnread ? 'fw-bold' : 'fw-normal' }}">
                {{ $notification->data['titre'] ?? 'Notification' }}
            </h6>
            <p class="mb-1 small text-muted notification-text">
                {{ $notification->data['message'] ?? 'Pas de détails disponibles' }}
            </p>
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="far fa-clock me-1"></i>
                    {{ \Carbon\Carbon::parse($notification->created_at)->locale('fr')->diffForHumans() }}
                </small>
                @if($isUnread)
                <button class="btn btn-sm text-primary  mark-as-read" data-id="{{ $notification->id }}" onclick="event.stopPropagation(); markNotificationAsRead('{{ $notification->id }}')">
                    Marquer comme lu
                </button>
                @endif
            </div>
        </div>
    </div>
    
    @if($isUnread)
        <span class="position-absolute top-0 end-0 mt-2 me-2 bg-primary rounded-circle" style="width: 8px; height: 8px;"></span>
    @endif
</div>