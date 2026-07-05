@extends('admin.layout.main')

@section('title', 'Edit Tour - Admin Panel')
@section('page-title', 'Edit Tour')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Update tour package details</p>
        <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Tours
        </a>
    </div>

    <div class="admin-card">
        <div class="card-body p-4">
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tour Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="Greece Tour Package" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Adventure" selected>Adventure</option>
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
                            <input type="number" class="form-control" value="980.00" step="0.01" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Duration <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="7 Days" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select">
                            <option value="Active" selected>Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" rows="4" placeholder="Enter tour description...">Explore the beauty of Greece with our exclusive tour package.</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Current Image</label>
                        <div class="mb-2">
                            <img src="{{ asset('front/assets/img/tour/tour_4_1.jpg') }}" 
                                 alt="Current Image" 
                                 style="width: 120px; height: 80px; object-fit: cover; border-radius: 8px;">
                        </div>
                        <label class="form-label fw-semibold">Change Image</label>
                        <input type="file" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gallery Images</label>
                        <div class="d-flex gap-2 mb-2 flex-wrap">
                            <img src="{{ asset('front/assets/img/gallery/gallery_5_1.jpg') }}" 
                                 alt="Gallery" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            <img src="{{ asset('front/assets/img/gallery/gallery_5_2.jpg') }}" 
                                 alt="Gallery" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            <img src="{{ asset('front/assets/img/gallery/gallery_5_3.jpg') }}" 
                                 alt="Gallery" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        </div>
                        <input type="file" class="form-control" accept="image/*" multiple>
                        <small class="text-muted">Add more images or replace existing</small>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h6 class="fw-semibold"><i class="fas fa-list me-2 text-primary"></i>Tour Highlights</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" value="Visit most popular locations">
                                <input type="text" class="form-control mb-2" value="Buffet Breakfast included">
                                <input type="text" class="form-control" value="Expert tour guide">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control mb-2" value="Best hotels with great food">
                                <input type="text" class="form-control mb-2" value="Money exchange assistance">
                                <input type="text" class="form-control" value="24/7 customer support">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <hr>
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary-gradient">
                                <i class="fas fa-save me-2"></i> Update Tour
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