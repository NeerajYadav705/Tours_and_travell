@extends('admin.layout.main')

@section('title', 'Dashboard - Admin Panel')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="fas fa-hotel fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Hotels</h6>
                            <h3 class="mb-0 fw-bold">24</h3>
                            <small class="text-success"><i class="fas fa-arrow-up"></i> 12%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="fas fa-car fa-2x text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Cabs</h6>
                            <h3 class="mb-0 fw-bold">18</h3>
                            <small class="text-success"><i class="fas fa-arrow-up"></i> 8%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="fas fa-map-marked-alt fa-2x text-warning"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Tours</h6>
                            <h3 class="mb-0 fw-bold">12</h3>
                            <small class="text-danger"><i class="fas fa-arrow-down"></i> 3%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="admin-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="fas fa-calendar-check fa-2x text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Bookings</h6>
                            <h3 class="mb-0 fw-bold">156</h3>
                            <small class="text-success"><i class="fas fa-arrow-up"></i> 25%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="admin-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-clock me-2 text-primary"></i>Recent Bookings</span>
            <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Tour</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><strong>John Doe</strong></td>
                            <td>Greece Tour</td>
                            <td>Jan 15, 2024</td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                            <td>$980</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><strong>Jane Smith</strong></td>
                            <td>Dubai Tour</td>
                            <td>Jan 14, 2024</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>$850</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td><strong>Mike Johnson</strong></td>
                            <td>Italy Tour</td>
                            <td>Jan 13, 2024</td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                            <td>$1,200</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td><strong>Sarah Wilson</strong></td>
                            <td>Maldives Tour</td>
                            <td>Jan 12, 2024</td>
                            <td><span class="badge bg-danger">Cancelled</span></td>
                            <td>$750</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td><strong>Robert Brown</strong></td>
                            <td>Paris Tour</td>
                            <td>Jan 11, 2024</td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                            <td>$1,100</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection