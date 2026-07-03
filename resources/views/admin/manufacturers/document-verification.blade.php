@extends('admin.layouts.app')

@section('title', 'Document Verification Center')

@push('styles')
    <link href="{{ asset('assets/admin/css/verification.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4" x-data="documentVerification()">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Document Verification Center</h1>
            <p class="text-muted mb-0">Review and approve KYC documents uploaded by manufacturers.</p>
        </div>
        <div>
            <button class="btn btn-outline-primary"><i class="bi bi-arrow-clockwise me-1"></i> Refresh</button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="vc-stats-grid">
        <div class="vc-stat-card">
            <div class="vc-stat-icon warning">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="vc-stat-info">
                <h4>Pending Documents</h4>
                <div class="value">28</div>
            </div>
        </div>
        <div class="vc-stat-card">
            <div class="vc-stat-icon primary">
                <i class="bi bi-buildings"></i>
            </div>
            <div class="vc-stat-info">
                <h4>Awaiting Review</h4>
                <div class="value">12 <span class="fs-6 text-muted fw-normal">Mfg.</span></div>
            </div>
        </div>
        <div class="vc-stat-card">
            <div class="vc-stat-icon success">
                <i class="bi bi-check2-all"></i>
            </div>
            <div class="vc-stat-info">
                <h4>Verified Today</h4>
                <div class="value">45</div>
            </div>
        </div>
        <div class="vc-stat-card">
            <div class="vc-stat-icon danger">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="vc-stat-info">
                <h4>Rejected Today</h4>
                <div class="value">4</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-3 rounded-3 border mb-4 shadow-sm">
        <div class="row g-3">
            <div class="col-md-3">
                <select class="form-select">
                    <option value="">All Document Types</option>
                    <option value="gst">GST Certificate</option>
                    <option value="pan">PAN Card</option>
                    <option value="registration">Business Registration</option>
                    <option value="cheque">Cancelled Cheque</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option value="pending">Status: Pending</option>
                    <option value="verified">Status: Verified</option>
                    <option value="rejected">Status: Rejected</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0" placeholder="Search by manufacturer name or ID...">
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-secondary w-100">Apply Filters</button>
            </div>
        </div>
    </div>

    <!-- Verification Table -->
    <div class="vc-table-container">
        <div class="vc-table-header">
            <h5 class="mb-0 fw-bold">Verification Queue</h5>
            <div class="text-muted small">Showing oldest first</div>
        </div>
        <div class="table-responsive">
            <table class="table vc-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Document Details</th>
                        <th>Manufacturer</th>
                        <th>Upload Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="vc-doc-type">
                                <i class="bi bi-file-earmark-pdf-fill vc-doc-icon pdf"></i>
                                <div class="vc-doc-info">
                                    <div class="name">GST Certificate</div>
                                    <div class="meta">gst_cert_techcorp.pdf (2.4 MB)</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="vc-manufacturer-cell">
                                <div class="avatar-sm bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 12px;">TC</div>
                                <div>
                                    <div class="vc-mfg-name">TechCorp Industries</div>
                                    <div class="text-muted small">MFG-2023-089</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            Oct 25, 2023<br>
                            <span class="text-muted small">10:15 AM</span>
                        </td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle">Pending Review</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#verifyModal">Review Document</button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="vc-doc-type">
                                <i class="bi bi-file-earmark-image-fill vc-doc-icon img"></i>
                                <div class="vc-doc-info">
                                    <div class="name">PAN Card</div>
                                    <div class="meta">pan_front.jpg (1.1 MB)</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="vc-manufacturer-cell">
                                <div class="avatar-sm bg-info text-white rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 12px;">GM</div>
                                <div>
                                    <div class="vc-mfg-name">Global Machineries</div>
                                    <div class="text-muted small">MFG-2023-092</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            Oct 25, 2023<br>
                            <span class="text-muted small">09:30 AM</span>
                        </td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle">Pending Review</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#verifyModal">Review Document</button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="vc-doc-type">
                                <i class="bi bi-file-earmark-pdf-fill vc-doc-icon pdf"></i>
                                <div class="vc-doc-info">
                                    <div class="name">Business Registration</div>
                                    <div class="meta">incorporation_cert.pdf (4.5 MB)</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="vc-manufacturer-cell">
                                <div class="avatar-sm bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 12px;">IE</div>
                                <div>
                                    <div class="vc-mfg-name">Industrial Equipments Ltd.</div>
                                    <div class="text-muted small">MFG-2023-085</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            Oct 24, 2023<br>
                            <span class="text-muted small">04:45 PM</span>
                        </td>
                        <td><span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle">Rejected</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-eye text-primary"></i> View Details</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div class="sbc-pagination-wrapper border-top p-3 bg-white">
                <nav class="sbc-pagination d-flex justify-content-between align-items-center flex-wrap gap-3" aria-label="Pagination">
                    <div class="sbc-pagination-summary text-muted small">Showing <span class="fw-medium text-dark">1</span> to <span class="fw-medium text-dark">3</span> of <span class="fw-medium text-dark">28</span> records</div>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i><span class="d-none d-sm-inline ms-1">Previous</span></span></li>
                        <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#"><span class="d-none d-sm-inline me-1">Next</span><i class="bi bi-chevron-right"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Document Verification Modal -->
    <div class="modal fade" id="verifyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content vc-modal-content">
                <div class="modal-header vc-modal-header">
                    <h5 class="modal-title fw-bold">Document Verification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body vc-modal-body">
                    
                    <!-- Document Preview Area -->
                    <div class="vc-doc-preview">
                        <!-- Placeholder for PDF/Image viewer -->
                        <img src="https://placehold.co/800x1100?text=GST+Certificate+Document" alt="Document Preview">
                    </div>

                    <!-- Sidebar Details -->
                    <div class="vc-doc-sidebar">
                        <div class="vc-sidebar-section">
                            <h6 class="vc-sidebar-title">Manufacturer Details</h6>
                            <ul class="vc-detail-list">
                                <li>
                                    <span class="vc-detail-label">Company Name</span>
                                    <span class="vc-detail-value">TechCorp Industries</span>
                                </li>
                                <li>
                                    <span class="vc-detail-label">Manufacturer ID</span>
                                    <span class="vc-detail-value">MFG-2023-089</span>
                                </li>
                                <li>
                                    <span class="vc-detail-label">Registration Date</span>
                                    <span class="vc-detail-value">Oct 15, 2023</span>
                                </li>
                            </ul>
                        </div>

                        <div class="vc-sidebar-section">
                            <h6 class="vc-sidebar-title">Document Information</h6>
                            <ul class="vc-detail-list">
                                <li>
                                    <span class="vc-detail-label">Document Type</span>
                                    <span class="vc-detail-value">GST Certificate</span>
                                </li>
                                <li>
                                    <span class="vc-detail-label">File Name</span>
                                    <span class="vc-detail-value">gst_cert_techcorp.pdf</span>
                                </li>
                                <li>
                                    <span class="vc-detail-label">Upload Date</span>
                                    <span class="vc-detail-value">Oct 25, 2023 10:15 AM</span>
                                </li>
                            </ul>
                            
                            <div class="alert alert-info py-2 px-3 mt-3 mb-0 small">
                                <i class="bi bi-info-circle me-1"></i> Ensure the GST number on the document matches the number provided in the application: <strong>22AAAAA0000A1Z5</strong>
                            </div>
                        </div>

                        <div class="vc-sidebar-section">
                            <h6 class="vc-sidebar-title">Verification Action</h6>
                            
                            <div class="vc-action-buttons">
                                <button class="btn btn-outline-danger flex-grow-1" @click="showReject = true">Reject</button>
                                <button class="btn btn-success flex-grow-1"><i class="bi bi-check-lg me-1"></i> Approve</button>
                            </div>

                            <div class="vc-notes-area" :class="{ 'show': showReject }">
                                <label class="form-label text-danger fw-medium small mb-1">Rejection Reason *</label>
                                <textarea class="form-control form-control-sm border-danger mb-2" rows="3" placeholder="Explain why the document is rejected. This will be sent to the manufacturer."></textarea>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-light border flex-grow-1" @click="showReject = false">Cancel</button>
                                    <button class="btn btn-sm btn-danger flex-grow-1">Confirm Reject</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('documentVerification', () => ({
            showReject: false
        }));
    });
</script>
@endpush
@endsection
