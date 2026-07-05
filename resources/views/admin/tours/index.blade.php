@extends('admin.layout.main')

@section('title', 'Manage Tours - Admin Panel')
@section('page-title', 'Manage Tours')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Manage all your tour packages from here</p>
        <a href="{{ route('admin.tours.create') }}" class="btn btn-primary-gradient">
            <i class="fas fa-plus me-2"></i> Add New Tour
        </a>
    </div>

    <!-- Search -->
    <div class="admin-card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" placeholder="Search tours...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option>All Categories</option>
                        <option>Adventure</option>
                        <option>Beach</option>
                        <option>City Tour</option>
                        <option>Cultural</option>
                        <option>Wildlife</option>
                        <option>Mountain</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select">
                        <option>Sort By</option>
                        <option>Newest</option>
                        <option>Oldest</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tours Table -->
    <div class="admin-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="width: 80px;">Image</th>
                            <th>Tour Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $tours = [
                                ['id' => 1, 'name' => 'Greece Tour Package', 'category' => 'Adventure', 'price' => '$980', 'duration' => '7 Days', 'status' => 'Active', 'image' => 'tour_4_1.jpg'],
                                ['id' => 2, 'name' => 'Dubai Tour Package', 'category' => 'City Tour', 'price' => '$850', 'duration' => '5 Days', 'status' => 'Active', 'image' => 'tour_4_2.jpg'],
                                ['id' => 3, 'name' => 'Italy Tour Package', 'category' => 'Cultural', 'price' => '$1,200', 'duration' => '10 Days', 'status' => 'Inactive', 'image' => 'tour_4_3.jpg'],
                                ['id' => 4, 'name' => 'Maldives Tour Package', 'category' => 'Beach', 'price' => '$750', 'duration' => '6 Days', 'status' => 'Active', 'image' => 'tour_4_4.jpg'],
                                ['id' => 5, 'name' => 'Paris Tour Package', 'category' => 'City Tour', 'price' => '$1,100', 'duration' => '8 Days', 'status' => 'Active', 'image' => 'tour_4_5.jpg'],
                                ['id' => 6, 'name' => 'Switzerland Tour Package', 'category' => 'Adventure', 'price' => '$1,350', 'duration' => '9 Days', 'status' => 'Inactive', 'image' => 'tour_4_6.jpg'],
                                ['id' => 7, 'name' => 'Bali Tour Package', 'category' => 'Beach', 'price' => '$690', 'duration' => '5 Days', 'status' => 'Active', 'image' => 'tour_4_7.jpg'],
                                ['id' => 8, 'name' => 'Belgium Tour Package', 'category' => 'Cultural', 'price' => '$920', 'duration' => '6 Days', 'status' => 'Active', 'image' => 'tour_4_8.jpg'],
                            ];
                        @endphp

                        @foreach($tours as $tour)
                        <tr>
                            <td class="fw-semibold">{{ $tour['id'] }}</td>
                            <td>
                                <img src="{{ asset('front/assets/img/tour/' . $tour['image']) }}" 
                                     alt="{{ $tour['name'] }}" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            </td>
                            <td>
                                <a href="#" class="text-decoration-none fw-semibold text-dark">
                                    {{ $tour['name'] }}
                                </a>
                            </td>
                            <td><span class="badge bg-info bg-opacity-10 text-info">{{ $tour['category'] }}</span></td>
                            <td class="fw-bold text-primary">{{ $tour['price'] }}</td>
                            <td><i class="far fa-clock me-1"></i>{{ $tour['duration'] }}</td>
                            <td>
                                <span class="badge {{ $tour['status'] == 'Active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $tour['status'] }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.tours.edit', $tour['id']) }}" 
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="#" class="btn btn-outline-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" title="Delete"
                                            onclick="confirmDelete({{ $tour['id'] }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0">Showing 1-8 of 24 tours</p>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <style>
        .page-link {
            border-radius: 8px;
            margin: 0 2px;
            color: #6c757d;
            border: none;
        }
        .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .page-link:hover {
            background: #f8f9fa;
            color: #667eea;
        }
        .table th {
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            padding: 12px 16px;
        }
        .table td {
            padding: 12px 16px;
            vertical-align: middle;
            font-size: 14px;
        }
        .btn-group .btn {
            padding: 4px 10px;
        }
        .badge {
            padding: 6px 12px;
            font-weight: 500;
            border-radius: 8px;
        }
    </style>

    <script>
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this tour?')) {
                alert('Tour #' + id + ' deleted successfully!');
            }
        }
    </script>
@endsection