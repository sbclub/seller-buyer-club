@extends('admin.layouts.app')

@section('title', 'Role Permissions - Product Manager')

@push('styles')
    <link href="{{ asset('assets/admin/css/roles.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4" x-data="permissionsMatrix()">
    
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Roles Management</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Permissions</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Edit Permissions: <span class="text-primary">Product Manager</span></h1>
            <p class="text-muted mb-0">Configure detailed access rights for this role.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light border"><i class="bi bi-x-lg me-1"></i> Cancel</button>
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Save Changes</button>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white p-3 rounded-3 border mb-4 d-flex justify-content-between align-items-center shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <span class="fw-medium text-dark"><i class="bi bi-magic text-warning me-1"></i> Quick Select:</span>
            <button class="btn btn-sm btn-outline-primary" @click="selectAll()">Select All</button>
            <button class="btn btn-sm btn-outline-secondary" @click="deselectAll()">Deselect All</button>
            <button class="btn btn-sm btn-outline-info" @click="selectViewOnly()">View Only Access</button>
        </div>
        <div class="text-muted small">
            <span x-text="selectedCount"></span> permissions selected
        </div>
    </div>

    <!-- Matrix Table -->
    <div class="rm-matrix-container">
        <div class="rm-matrix-header">
            <h5 class="mb-0 fw-bold">Permissions Matrix</h5>
            <div class="d-flex align-items-center gap-3 text-muted small">
                <span class="d-flex align-items-center gap-1"><i class="bi bi-check-square-fill text-primary"></i> Granted</span>
                <span class="d-flex align-items-center gap-1"><i class="bi bi-square"></i> Denied</span>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table rm-matrix-table">
                <thead>
                    <tr>
                        <th class="module-col">Module / Feature Area</th>
                        <th class="action-col">View</th>
                        <th class="action-col">Create</th>
                        <th class="action-col">Update</th>
                        <th class="action-col">Delete</th>
                        <th class="action-col">Approve</th>
                        <th class="action-col">Export</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dashboard -->
                    <tr>
                        <td class="module-name"><i class="bi bi-speedometer2 text-muted me-2"></i> Dashboard</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" disabled></td>
                    </tr>
                    
                    <!-- Users -->
                    <tr>
                        <td class="module-name"><i class="bi bi-people text-muted me-2"></i> Users</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export"></td>
                    </tr>

                    <!-- Manufacturers -->
                    <tr>
                        <td class="module-name"><i class="bi bi-building text-muted me-2"></i> Manufacturers</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" checked></td>
                    </tr>

                    <!-- Buyers -->
                    <tr>
                        <td class="module-name"><i class="bi bi-person-badge text-muted me-2"></i> Buyers</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" checked></td>
                    </tr>

                    <!-- Categories -->
                    <tr>
                        <td class="module-name"><i class="bi bi-tags text-muted me-2"></i> Categories & Attributes</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" disabled></td>
                    </tr>

                    <!-- Products -->
                    <tr>
                        <td class="module-name"><i class="bi bi-boxes text-muted me-2"></i> Products</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" checked></td>
                    </tr>

                    <!-- Orders -->
                    <tr>
                        <td class="module-name"><i class="bi bi-cart3 text-muted me-2"></i> Orders</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" checked></td>
                    </tr>

                    <!-- Inquiries -->
                    <tr>
                        <td class="module-name"><i class="bi bi-chat-dots text-muted me-2"></i> Inquiries & RFQs</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" checked></td>
                    </tr>

                    <!-- Quality Inspection -->
                    <tr>
                        <td class="module-name"><i class="bi bi-clipboard-check text-muted me-2"></i> Quality Inspection</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve"></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export"></td>
                    </tr>

                    <!-- Reports -->
                    <tr>
                        <td class="module-name"><i class="bi bi-graph-up text-muted me-2"></i> Reports & Analytics</td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-view" checked></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-create" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-update" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-delete" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-approve" disabled></td>
                        <td class="action-cell"><input type="checkbox" class="matrix-checkbox perm-export" checked></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('permissionsMatrix', () => ({
            selectedCount: 0,
            
            init() {
                this.updateCount();
                
                // Add event listeners to all checkboxes to update count
                document.querySelectorAll('.matrix-checkbox').forEach(cb => {
                    cb.addEventListener('change', () => this.updateCount());
                });
            },

            updateCount() {
                this.selectedCount = document.querySelectorAll('.matrix-checkbox:checked:not(:disabled)').length;
            },

            selectAll() {
                document.querySelectorAll('.matrix-checkbox:not(:disabled)').forEach(cb => cb.checked = true);
                this.updateCount();
            },

            deselectAll() {
                document.querySelectorAll('.matrix-checkbox:not(:disabled)').forEach(cb => cb.checked = false);
                this.updateCount();
            },

            selectViewOnly() {
                this.deselectAll();
                document.querySelectorAll('.matrix-checkbox.perm-view:not(:disabled)').forEach(cb => cb.checked = true);
                this.updateCount();
            }
        }));
    });
</script>
@endpush
@endsection
