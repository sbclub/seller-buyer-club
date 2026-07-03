@extends('admin.layouts.app')

@section('title', 'Product Approval Queue')

@push('styles')
    <link href="{{ asset('assets/admin/css/approval.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4" x-data="approvalQueue()">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Product Approval Queue</h1>
            <p class="text-muted mb-0">Review and moderate new product submissions from manufacturers.</p>
        </div>
        <div>
            <button class="btn btn-outline-primary"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="aq-stats-grid">
        <div class="aq-stat-card">
            <div class="aq-stat-icon warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="aq-stat-info">
                <h4>Pending Products</h4>
                <div class="value">42</div>
            </div>
        </div>
        <div class="aq-stat-card">
            <div class="aq-stat-icon success">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div class="aq-stat-info">
                <h4>Approved Today</h4>
                <div class="value">15</div>
            </div>
        </div>
        <div class="aq-stat-card">
            <div class="aq-stat-icon danger">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="aq-stat-info">
                <h4>Rejected Today</h4>
                <div class="value">3</div>
            </div>
        </div>
        <div class="aq-stat-card">
            <div class="aq-stat-icon primary">
                <i class="bi bi-boxes"></i>
            </div>
            <div class="aq-stat-info">
                <h4>Total Products</h4>
                <div class="value">1,245</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="aq-filters">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small text-muted">Manufacturer</label>
                <select class="form-select">
                    <option value="">All Manufacturers</option>
                    <option value="1">TechCorp Industries</option>
                    <option value="2">Global Machineries</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">Category</label>
                <select class="form-select">
                    <option value="">All Categories</option>
                    <option value="1">Valves & Fittings</option>
                    <option value="2">Industrial Electronics</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">Submission Date</label>
                <input type="date" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">Status</label>
                <select class="form-select">
                    <option value="pending">Pending</option>
                    <option value="resubmitted">Resubmitted</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Search</button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="aq-table-wrapper">
        <div class="table-responsive">
            <table class="table aq-table table-hover">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                            </div>
                        </th>
                        <th>Product</th>
                        <th>Manufacturer</th>
                        <th>Category</th>
                        <th>Submitted Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                            </div>
                        </td>
                        <td>
                            <div class="aq-product-cell">
                                <img src="https://placehold.co/48x48" class="aq-product-img" alt="Product">
                                <div class="aq-product-info">
                                    <div class="title">Heavy Duty Actuator Series 5</div>
                                    <div class="sku">SKU: HDA-500-X</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 10px;">TC</div>
                                <span>TechCorp Industries</span>
                            </div>
                        </td>
                        <td>Industrial Electronics</td>
                        <td>Oct 24, 2023 <br> <span class="text-muted small">10:30 AM</span></td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle">Pending</span></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <button class="btn btn-sm btn-light border" @click="openQuickView(1)" title="Quick View"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                <button class="btn btn-sm btn-danger" title="Reject"><i class="bi bi-x-lg"></i></button>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-up-right me-2 text-muted"></i> View Full Details</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-chat-dots me-2 text-muted"></i> Message Seller</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                            </div>
                        </td>
                        <td>
                            <div class="aq-product-cell">
                                <img src="https://placehold.co/48x48" class="aq-product-img" alt="Product">
                                <div class="aq-product-info">
                                    <div class="title">Stainless Steel Flange Valve</div>
                                    <div class="sku">SKU: SS-FV-200</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 10px;">GM</div>
                                <span>Global Machineries</span>
                            </div>
                        </td>
                        <td>Valves & Fittings</td>
                        <td>Oct 24, 2023 <br> <span class="text-muted small">09:15 AM</span></td>
                        <td><span class="badge bg-info bg-opacity-10 text-info border border-info-subtle">Resubmitted</span></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <button class="btn btn-sm btn-light border" @click="openQuickView(2)" title="Quick View"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                <button class="btn btn-sm btn-danger" title="Reject"><i class="bi bi-x-lg"></i></button>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-up-right me-2 text-muted"></i> View Full Details</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-clock-history me-2 text-muted"></i> View History</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div class="sbc-pagination-wrapper border-top p-3">
                <nav class="sbc-pagination d-flex justify-content-between align-items-center flex-wrap gap-3" aria-label="Pagination">
                    <div class="sbc-pagination-summary text-muted small">Showing <span class="fw-medium text-dark">1</span> to <span class="fw-medium text-dark">2</span> of <span class="fw-medium text-dark">42</span> records</div>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i><span class="d-none d-sm-inline ms-1">Previous</span></span></li>
                        <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><span class="d-none d-sm-inline me-1">Next</span><i class="bi bi-chevron-right"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Quick Review Drawer -->
    <div class="offcanvas offcanvas-end aq-drawer" tabindex="-1" id="quickReviewDrawer" aria-labelledby="quickReviewLabel">
        <div class="aq-drawer-header d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" id="quickReviewLabel">Quick Review</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        
        <div class="aq-drawer-body">
            <!-- Loading State -->
            <div x-show="loading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <!-- Content -->
            <div x-show="!loading">
                <img src="https://placehold.co/400x300" class="aq-preview-img" alt="Product Preview">
                
                <h4 class="fw-bold mb-1">Heavy Duty Actuator Series 5</h4>
                <div class="text-muted small mb-3">SKU: HDA-500-X &bull; TechCorp Industries</div>
                
                <p class="text-muted text-sm mb-4">High-performance industrial actuator designed for heavy-duty applications. Constructed with premium grade materials to ensure durability.</p>

                <div class="aq-preview-section">
                    <h5>Key Details</h5>
                    <ul class="aq-preview-list">
                        <li><span class="label">Category</span> <span class="value">Industrial Electronics</span></li>
                        <li><span class="label">Base Price</span> <span class="value text-primary">₹12,500.00</span></li>
                        <li><span class="label">MOQ</span> <span class="value">10 units</span></li>
                        <li><span class="label">Available Stock</span> <span class="value">250 units</span></li>
                    </ul>
                </div>

                <div class="aq-preview-section">
                    <h5>Attributes</h5>
                    <ul class="aq-preview-list">
                        <li><span class="label">Voltage</span> <span class="value">220V AC</span></li>
                        <li><span class="label">Torque</span> <span class="value">500 Nm</span></li>
                        <li><span class="label">IP Rating</span> <span class="value">IP67</span></li>
                    </ul>
                </div>

                <!-- Reject Reason Box -->
                <div class="aq-reject-reason" :class="{ 'show': showRejectBox }">
                    <label class="form-label text-danger fw-medium small">Reason for Rejection *</label>
                    <textarea class="form-control border-danger" rows="3" placeholder="Please specify why this product is being rejected..."></textarea>
                </div>
            </div>
        </div>

        <div class="aq-drawer-footer">
            <div x-show="!showRejectBox" class="d-flex gap-2">
                <button class="btn btn-outline-danger flex-grow-1" @click="showRejectBox = true">Reject</button>
                <button class="btn btn-success flex-grow-1">Approve Product</button>
            </div>
            
            <div x-show="showRejectBox" class="d-flex gap-2">
                <button class="btn btn-light border flex-grow-1" @click="showRejectBox = false">Cancel</button>
                <button class="btn btn-danger flex-grow-1">Confirm Reject</button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('approvalQueue', () => ({
            loading: false,
            showRejectBox: false,
            drawerInstance: null,

            init() {
                this.drawerInstance = new bootstrap.Offcanvas(document.getElementById('quickReviewDrawer'));
            },

            openQuickView(id) {
                this.loading = true;
                this.showRejectBox = false;
                this.drawerInstance.show();
                
                // Simulate API call
                setTimeout(() => {
                    this.loading = false;
                }, 600);
            }
        }));
    });
</script>
@endpush
@endsection
