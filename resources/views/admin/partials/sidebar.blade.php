<nav class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
    <div class="mb-4">
        <h5 class="text-center text-white-50">Hotel & Tours</h5>
        <hr class="border-secondary">
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'bg-primary rounded' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-hotel"></i> Hotels
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-car"></i> Cabs
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-map-marked-alt"></i> Tour Packages
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-calendar-check"></i> Bookings
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-users"></i> Customers
            </a>
        </li>
        <li class="nav-item">
            <hr class="border-secondary">
        </li>
        <li class="nav-item">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</nav>