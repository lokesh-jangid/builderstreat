<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/admin/assets/css/seller-dashboard.css') }}" rel="stylesheet">
    
    <style>
        .seller-sidebar {
            background: #fff;
            min-height: 100vh;
            border-right: 1px solid #e9ecef;
            padding-top: 2rem;
        }
        .seller-sidebar .nav-link {
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.05rem;
        }
        .seller-sidebar .nav-link.active, .seller-sidebar .nav-link:hover {
            color: #198754;
            background: #f8f9fa;
            border-radius: 0.375rem;
        }
        .seller-topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .seller-logo {
            height: 48px;
        }
        .seller-search {
            width: 350px;
            max-width: 100%;
        }
        .seller-profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .seller-stat-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 2px 16px rgba(33,37,41,0.08);
            background: #fff;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 2rem;
        }
        .seller-stat-icon {
            font-size: 2.5rem;
            background: #f8f9fa;
            border-radius: 50%;
            padding: 0.75rem;
            color: #198754;
        }
        @media (max-width: 991px) {
            .seller-sidebar { min-height: auto; padding-top: 1rem; }
            .seller-topbar { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .seller-search { width: 100%; }
        }

            .notification-item {
    background-color: var(--abstack-secondary-bg);
    position: relative;
    cursor: pointer;
    font-size: 13px;
    white-space: normal;
    font-weight: 300;
}
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block seller-sidebar p-0">
            <div class="text-center mb-4">
                <img src="{{ asset('assets/frontend/images/logo.png') }}" alt="Logo" class="seller-logo">
            </div>
            <ul class="nav flex-column px-3">
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('seller.dashboard') ? ' active' : '' }}" href="{{ route('seller.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('seller.products.*') ? ' active' : '' }}" href="{{ route('seller.products.index') }}"><i class="fa-solid fa-box"></i> Products</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('seller.orders.*') ? ' active' : '' }}" href="{{ route('seller.orders.index') }}"><i class="fa-solid fa-box"></i> Orders</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('seller.payments.*') ? ' active' : '' }}" href="{{ route('seller.payments.index') }}"><i class="fa-solid fa-box"></i> Payments</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('seller.inquiries.index') ? ' active' : '' }}" href="{{ route('seller.inquiries.index') }}"><i class="fa-solid fa-question-circle"></i> RFQs</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('seller.plan.index') ? ' active' : '' }}" href="{{ route('seller.plan.index') }}"><i class="fa-solid fa-question-circle"></i> Plan</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('seller.profile.edit') ? ' active' : '' }}" href="{{ route('seller.profile.edit') }}"><i class="fa-solid fa-user"></i> Profile</a>
                </li>
                <li class="nav-item mt-4">
                    <form method="POST" action="{{ route('seller.logout') }}">
                        @csrf
                        <button class="btn btn-outline-danger w-100"><i class="fa-solid fa-right-from-bracket"></i> Log Out</button>
                    </form>
                </li>
            </ul>
        </nav>
        <main class="col-md-10 ms-sm-auto p-0">
            <div class="seller-topbar d-flex align-items-center justify-content-between">
                 <div>
    @if(Auth::check())
        @if(Auth::user()->hasActiveSubscription())
            {{-- Already subscribed & active, so no button --}}
            <a href="{{ route('seller.plan.index') }}" class="btn btn-sm btn-success">
                Active Subscription
            </a>
        @elseif(Auth::user()->subscriptions()->exists())
            {{-- User has purchased a plan before but it's expired --}}
            <a href="{{ route('seller.payments.index') }}" class="btn btn-sm btn-primary">
                Renew Subscription
            </a>
        @else
            {{-- User never purchased a plan --}}
            <a href="{{ route('pricing') }}" class="btn btn-sm btn-warning">
                Buy Subscription Plan
            </a>
        @endif
    @endif
</div>
                <div class="d-flex align-items-center gap-3">

                @php
                    $notifications = App\Models\Notification::where('connection_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

                    $unreadCount = App\Models\Notification::where('connection_id', Auth::id())
                        ->where('is_read', 0)
                        ->count();
                    @endphp
                    <div class="dropdown">
                        <!-- Notification Icon with Badge -->
<a href="#" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fa-solid fa-envelope{{ $unreadCount > 0 ? '' : '-open' }}" style="font-size: 1.5rem;"></i>
    
    @if($unreadCount > 0)
        <span class="badge bg-danger">{{ $unreadCount }}</span>
    @endif
</a>

<!-- Dropdown Menu -->
<ul class="dropdown-menu dropdown-menu-end p-2 shadow" aria-labelledby="notificationDropdown" style="width: 300px; max-height: 400px; overflow-y: auto;">
    <li class="dropdown-header">Notifications</li>

    @foreach($notifications as $notification)
        <li>
            <a class="dropdown-item d-flex align-items-start gap-2 notification-item" href="#" data-id="{{ $notification->id }}" data-message="{{ $notification->message }}">
                <i class="fa-solid fa-envelope{{ $notification->is_read ? '-open' : '' }} text-primary"></i>
                <div>
                    <strong>{{ $notification->message }}</strong><br>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
            </a>
        </li>
    @endforeach

    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item text-center text-primary" href="{{ route('notifications.all') }}">View All</a>
    </li>
</ul>

<!-- Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="notificationModalLabel">Notification</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="notificationContent">
        <!-- Filled dynamically -->
      </div>
    </div>
  </div>
</div>

                        </div>

                    <div class="dropdown">
                        @php 
                        $user = Auth::user();
                        @endphp
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://static.vecteezy.com/system/resources/previews/000/439/863/original/vector-users-icon.jpg" alt="Profile" class="seller-profile-img">
                            <span class="ms-2">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('seller.profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('seller.logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">Log Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="p-4">
                @yield('content')
            </div>
        </main>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const notificationItems = document.querySelectorAll('.notification-item');

    notificationItems.forEach(item => {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const message = this.getAttribute('data-message');

            // Show message in modal
            document.getElementById('notificationContent').innerText = message;
            let modal = new bootstrap.Modal(document.getElementById('notificationModal'));
            modal.show();

            // Mark as read
            fetch(route('notifications.read', { id: id }), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Optionally refresh notification UI or remove badge
                    location.reload(); // Or dynamically update badge/icon
                }
            });
        });
    });
});
</script>

</body>
</html> 