<nav class="navbar navbar-light bg-light border-bottom p-3">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h5">
            <i class="fas fa-tachometer-alt"></i> Admin Panel
        </span>
        <div class="d-flex align-items-center">
            <span class="me-3">
                <i class="fas fa-user-circle fa-2x text-primary"></i>
            </span>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>