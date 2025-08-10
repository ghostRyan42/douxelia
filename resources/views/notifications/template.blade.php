{{-- notifications-template.blade.php --}}

<!-- Template pour les notifications -->
<div class="notifications-container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Toutes vos notifications</h5>
    <button id="markAllAsRead" class="btn btn-sm btn-outline-primary mark-all-notifs-as-read" onclick="event.stopPropagation(); markAllNotificationsAsRead()">
      <i class="fas fa-check-double me-1"></i> Tout marquer comme lu
    </button>
  </div>

  <div class="nav nav-tabs mb-3" id="notificationTabs" role="tablist">
    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-notifications" type="button" role="tab" aria-controls="all-notifications" aria-selected="true">
      Toutes <span class="badge bg-secondary ms-1 total-count">{{ count($notifications) }}</span>
    </button>
    <button class="nav-link" id="unread-tab" data-bs-toggle="tab" data-bs-target="#unread-notifications" type="button" role="tab" aria-controls="unread-notifications" aria-selected="false">
      Non lues <span class="badge bg-danger ms-1 unread-count">{{ $notifications->where('read_at', null)->count() }}</span>
    </button>
    <button class="nav-link" id="read-tab" data-bs-toggle="tab" data-bs-target="#read-notifications" type="button" role="tab" aria-controls="read-notifications" aria-selected="false">
      Lues <span class="badge bg-success ms-1 read-count">{{ $notifications->whereNotNull('read_at')->count() }}</span>
    </button>
  </div>

  <div class="tab-content" id="notificationTabsContent">
    <div class="tab-pane fade show active" id="all-notifications" role="tabpanel" aria-labelledby="all-tab">
      <div class="notification-list all-list">
        @forelse($notifications as $notification)
          @include('components.notification-item', ['notification' => $notification])
        @empty
          <div class="text-center p-4 text-muted">
            <i class="fas fa-bell-slash mb-2"></i>
            <p class="mb-0">Aucune notification</p>
          </div>
        @endforelse
      </div>
    </div>
    <div class="tab-pane fade" id="unread-notifications" role="tabpanel" aria-labelledby="unread-tab">
      <div class="notification-list unread-list">
        @php $unreadNotifications = $notifications->where('read_at', null) @endphp
        @forelse($unreadNotifications as $notification)
          @include('components.notification-item', ['notification' => $notification])
        @empty
          <div class="text-center p-4 text-muted">
            <i class="fas fa-check-circle mb-2"></i>
            <p class="mb-0">Aucune notification non lue</p>
          </div>
        @endforelse
      </div>
    </div>
    <div class="tab-pane fade" id="read-notifications" role="tabpanel" aria-labelledby="read-tab">
      <div class="notification-list read-list">
        @php $readNotifications = $notifications->whereNotNull('read_at') @endphp
        @forelse($readNotifications as $notification)
          @include('components.notification-item', ['notification' => $notification])
        @empty
          <div class="text-center p-4 text-muted">
            <i class="fas fa-history mb-2"></i>
            <p class="mb-0">Aucune notification lue</p>
          </div>
        @endforelse
      </div>
    </div>
  </div>

  @if(count($notifications) === 0)
  <div class="empty-state text-center p-4">
    <div class="py-5">
      <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
      <h6>Aucune notification</h6>
      <p class="text-muted small">Vous recevrez des notifications pour les activités importantes.</p>
    </div>
  </div>
  @endif
</div>

@section('scripts')

@endsection
