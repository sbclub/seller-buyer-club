@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Top KPI Cards -->
    <div class="row">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="bi bi-building"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-title">Total Manufacturers</div>
                    <div class="stat-value">1,248</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-title">Total Buyers</div>
                    <div class="stat-value">8,392</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon info">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-title">Total Products</div>
                    <div class="stat-value">45.2K</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="bi bi-cart3"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-title">Total Orders</div>
                    <div class="stat-value">12,490</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row KPI Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="card bg-warning bg-opacity-10 border-warning border-opacity-25 h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-warning mb-1">Pending Manufacturers</h6>
                            <h3 class="mb-0 text-dark">42</h3>
                        </div>
                        <div class="fs-1 text-warning opacity-50"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="card bg-info bg-opacity-10 border-info border-opacity-25 h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-info mb-1">Pending Products</h6>
                            <h3 class="mb-0 text-dark">156</h3>
                        </div>
                        <div class="fs-1 text-info opacity-50"><i class="bi bi-tags"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="card bg-primary bg-opacity-10 border-primary border-opacity-25 h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-primary mb-1">Pending Sample Requests</h6>
                            <h3 class="mb-0 text-dark">28</h3>
                        </div>
                        <div class="fs-1 text-primary opacity-50"><i class="bi bi-box"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="card bg-danger bg-opacity-10 border-danger border-opacity-25 h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-danger mb-1">Orders in Quality Check</h6>
                            <h3 class="mb-0 text-dark">15</h3>
                        </div>
                        <div class="fs-1 text-danger opacity-50"><i class="bi bi-clipboard-check"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Approval Queue Widget -->
        <div class="col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Approval Queue</h5>
                    <button class="btn btn-sm btn-outline-primary">View All</button>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded p-2">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Apex Manufacturing Ltd.</h6>
                                    <small class="text-muted">Manufacturer Registration</small>
                                </div>
                            </div>
                            <span class="badge badge-pending">Pending</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info bg-opacity-10 text-info rounded p-2">
                                    <i class="bi bi-tag"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Industrial Steel Pipes 50mm</h6>
                                    <small class="text-muted">Product Approval</small>
                                </div>
                            </div>
                            <span class="badge badge-pending">Pending</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-10 text-warning rounded p-2">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Sample Req #SR-8923</h6>
                                    <small class="text-muted">Global Buyers Inc.</small>
                                </div>
                            </div>
                            <span class="badge badge-pending">Pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Manufacturers Widget -->
        <div class="col-xl-8 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Recent Manufacturers</h5>
                    <button class="btn btn-sm btn-outline-primary">View All</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Company Name</th>
                                    <th>Contact Person</th>
                                    <th>Registration Date</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="company-cell">
                                            <div class="company-logo">TG</div>
                                            <div>
                                                <div class="fw-semibold text-dark">TechGear Electronics</div>
                                                <div class="text-muted small">Shenzhen, China</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Michael Chen</td>
                                    <td>Oct 24, 2023</td>
                                    <td><span class="badge badge-active">Active</span></td>
                                    <td class="text-end">
                                        <button class="table-action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="company-cell">
                                            <div class="company-logo">GP</div>
                                            <div>
                                                <div class="fw-semibold text-dark">Global Plastics Co.</div>
                                                <div class="text-muted small">Mumbai, India</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rajesh Kumar</td>
                                    <td>Oct 23, 2023</td>
                                    <td><span class="badge badge-pending">Pending</span></td>
                                    <td class="text-end">
                                        <button class="table-action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="company-cell">
                                            <div class="company-logo">ET</div>
                                            <div>
                                                <div class="fw-semibold text-dark">EuroTextiles GmbH</div>
                                                <div class="text-muted small">Berlin, Germany</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Sarah Weber</td>
                                    <td>Oct 22, 2023</td>
                                    <td><span class="badge badge-active">Active</span></td>
                                    <td class="text-end">
                                        <button class="table-action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Recent Orders</h5>
                    <button class="btn btn-sm btn-outline-primary">View All</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Order Number</th>
                                    <th>Buyer</th>
                                    <th>Manufacturer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><a href="#" class="fw-semibold">#ORD-90234</a></td>
                                    <td>North American Retailers</td>
                                    <td>TechGear Electronics</td>
                                    <td class="fw-semibold text-dark">$12,450.00</td>
                                    <td><span class="badge badge-pending">Quality Check</span></td>
                                    <td class="text-end">
                                        <button class="table-action-btn"><i class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="fw-semibold">#ORD-90233</a></td>
                                    <td>EuroMart Group</td>
                                    <td>Global Plastics Co.</td>
                                    <td class="fw-semibold text-dark">$8,900.00</td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Production</span></td>
                                    <td class="text-end">
                                        <button class="table-action-btn"><i class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="fw-semibold">#ORD-90232</a></td>
                                    <td>Middle East Traders LLC</td>
                                    <td>EuroTextiles GmbH</td>
                                    <td class="fw-semibold text-dark">$45,200.00</td>
                                    <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">Ready to Ship</span></td>
                                    <td class="text-end">
                                        <button class="table-action-btn"><i class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
