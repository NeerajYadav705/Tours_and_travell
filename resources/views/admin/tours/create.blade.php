@extends('admin.layout.main')

@section('title', 'Add New Tour - Admin Panel')
@section('page-title', 'Add New Tour')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Create a new tour package</p>
        <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Tours
        </a>
    </div>

    <div class="admin-card">
        <div class="card-body p-4">
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tour Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter tour name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Beach">Beach</option>
                            <option value="City Tour">City Tour</option>
                            <option value="Cultural">Cultural</option>
                            <option value="Wildlife">Wildlife</option>
                            <option value="Mountain">Mountain</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" placeholder="0.00" step="0.01" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Duration <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g. 7 Days" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" rows="4" placeholder="Enter tour description..."></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tour Image</label>
                        <input type="file" class="form-control" accept="image/*">
                        <small class="text-muted">Recommended size: 800x600px</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gallery Images</label>
                        <input type="file" class="form-control" accept="image/*" multiple>
                        <small class="text-muted">You can select multiple images</small>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h6 class="fw-semibold"><i class="fas fa-list me-2 text-primary"></i>Tour Highlights</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" placeholder="Highlight 1">
                                <input type="text" class="form-control mb-2" placeholder="Highlight 2">
                                <input type="text" class="form-control" placeholder="Highlight 3">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" placeholder="Highlight 4">
                                <input type="text" class="form-control mb-2" placeholder="Highlight 5">
                                <input type="text" class="form-control" placeholder="Highlight 6">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h6 class="fw-semibold"><i class="fas fa-check-circle me-2 text-success"></i>Included</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" placeholder="Hotel Fair">
                                <input type="text" class="form-control mb-2" placeholder="Transportation">
                                <input type="text" class="form-control" placeholder="Breakfast">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" placeholder="Sightseeing">
                                <input type="text" class="form-control mb-2" placeholder="Travel Tax">
                                <input type="text" class="form-control" placeholder="Seasonal Food">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h6 class="fw-semibold"><i class="fas fa-times-circle me-2 text-danger"></i>Excluded</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" placeholder="WIFI">
                                <input type="text" class="form-control mb-2" placeholder="Swimming Pool">
                                <input type="text" class="form-control" placeholder="GYM">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" placeholder="Travel Insurance">
                                <input type="text" class="form-control mb-2" placeholder="Family Expenses">
                                <input type="text" class="form-control" placeholder="Personal Expenses">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <hr>
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary-gradient">
                                <i class="fas fa-save me-2"></i> Save Tour
                            </button>
                            <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .form-label {
            font-size: 14px;
            color: #2d3436;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 14px;
            border: 2px solid #e9ecef;
            font-size: 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }
        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }
        hr {
            opacity: 0.1;
        }
    </style>
@endsection