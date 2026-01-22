<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buyer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/admin/assets/css/seller-dashboard.css') }}" rel="stylesheet">
    <style>
        .buyer-sidebar {
            background: #fff;
            min-height: 100vh;
            border-right: 1px solid #e9ecef;
            padding-top: 2rem;
        }
        .buyer-sidebar .nav-link {
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.05rem;
        }
        .buyer-sidebar .nav-link.active, .buyer-sidebar .nav-link:hover {
            color: #198754;
            background: #f8f9fa;
            border-radius: 0.375rem;
        }
        .buyer-topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .buyer-logo {
            height: 48px;
        }
        .buyer-profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        @media (max-width: 991px) {
            .buyer-sidebar { min-height: auto; padding-top: 1rem; }
            .buyer-topbar { flex-direction: column; align-items: flex-start; gap: 1rem; }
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
        <nav class="col-md-2 d-none d-md-block buyer-sidebar p-0">
            <div class="text-center mb-4">
                <img src="{{ asset('assets/frontend/images/logo.png') }}" alt="Logo" class="buyer-logo">
            </div>
            <ul class="nav flex-column px-3">
                <li class="nav-item mb-2">
                    <a class="nav-link" href="{{ route('listing') }}"><i class="fa-solid fa-list"></i> Product Listing</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('buyer.inquiries.index') ? ' active' : '' }}" href="{{ route('buyer.category.index') }}"><i class="fa-solid fa-box"></i> Category</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('buyer.orders.index') ? ' active' : '' }}" href="{{ route('buyer.orders.index') }}"><i class="fa-solid fa-box"></i> Orders</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('buyer.inquiries.index') ? ' active' : '' }}" href="{{ route('buyer.inquiries.index') }}"><i class="fa-solid fa-box"></i> My RFQs</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('buyer.wishlist.*') ? ' active' : '' }}" href="{{ route('buyer.wishlist.index') }}">
                        <i class="fa-solid fa-heart"></i> Wishlist
                        <span class="badge bg-danger ms-2" id="wishlist-count">0</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('buyer.payments.*') ? ' active' : '' }}" href="{{ route('buyer.payments.index') }}"><i class="fa-solid fa-credit-card"></i>Plan Payment History</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('buyer.order.payments.*') ? ' active' : '' }}" href="{{ route('buyer.order.payments.index') }}"><i class="fa-solid fa-credit-card"></i>Order Payment History</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link{{ request()->routeIs('buyer.profile.edit') ? ' active' : '' }}" href="{{ route('buyer.profile.edit') }}"><i class="fa-solid fa-user"></i> Profile</a>
                </li>
                <li class="nav-item mt-4">
                    <form method="POST" action="{{ route('buyer.logout') }}">
                        @csrf
                        <button class="btn btn-outline-danger w-100"><i class="fa-solid fa-right-from-bracket"></i> Log Out</button>
                    </form>
                </li>
            </ul>
        </nav>
        <main class="col-md-10 ms-sm-auto p-0">
            <div class="buyer-topbar d-flex align-items-center justify-content-between">
               <div>
    @if(Auth::check())
        @if(Auth::user()->hasActiveSubscription())
            {{-- Already subscribed & active, so no button --}}
            <a href="{{ route('buyer.payments.index') }}" class="btn btn-sm btn-success">
                Active Subscription
            </a>
        @elseif(Auth::user()->subscriptions()->exists())
            {{-- User has purchased a plan before but it's expired --}}
            <a href="{{ route('buyer.payments.index') }}" class="btn btn-sm btn-primary">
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
        <a class="dropdown-item text-center text-primary" href="{{ route('buyer.notifications.all') }}">View All</a>
    </li>
</ul>
                    </div>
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
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://static.vecteezy.com/system/resources/previews/000/439/863/original/vector-users-icon.jpg" alt="Profile" class="buyer-profile-img">
                            <span class="ms-2">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('buyer.profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('buyer.logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">Log Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            
            <div class="p-4">
                @yield('content')
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Update wishlist count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateWishlistCount();
});

function updateWishlistCount() {
    fetch('{{ route('wishlist.count') }}')
        .then(response => response.json())
        .then(data => {
            const countElement = document.getElementById('wishlist-count');
            if (countElement) {
                countElement.textContent = data.count;
            }
        })
        .catch(error => {
            console.error('Error updating wishlist count:', error);
        });
}

// Function to be called from other pages when wishlist is updated
function refreshWishlistCount() {
    updateWishlistCount();
}
</script>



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