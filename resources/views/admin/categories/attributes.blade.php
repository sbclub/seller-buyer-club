@extends('admin.layouts.app')

@section('title', 'Category Attribute Builder')

@push('styles')
    <link href="{{ asset('assets/admin/css/attribute-builder.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4" x-data="attributeBuilder()">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Attribute Builder</h1>
            <p class="text-muted mb-0">Build and manage dynamic attributes for product categories.</p>
        </div>
        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAttributeModal">
                <i class="bi bi-plus-lg me-1"></i> Add Attribute
            </button>
        </div>
    </div>

    <!-- Category Selector -->
    <div class="ab-header-card">
        <div class="ab-category-select">
            <label for="categorySelect"><i class="bi bi-folder2-open text-primary me-2"></i> Select Category</label>
            <select class="form-select" id="categorySelect">
                <option value="">-- Choose Category --</option>
                <option value="1" selected>Industrial Electronics</option>
                <option value="2">Valves & Fittings</option>
                <option value="3">Machinery</option>
                <option value="4">Raw Materials</option>
            </select>
        </div>
        <div class="text-muted small">
            Currently managing attributes for: <strong class="text-dark">Industrial Electronics</strong>
        </div>
    </div>

    <!-- Attributes Table -->
    <div class="ab-table-container">
        <div class="ab-table-header">
            <h5>Assigned Attributes <span class="badge bg-secondary ms-2">4</span></h5>
            <div class="input-group" style="width: 250px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" placeholder="Search attributes...">
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table ab-table">
                <thead>
                    <tr>
                        <th style="width: 40px;"><i class="bi bi-grip-vertical text-muted"></i></th>
                        <th>Attribute Name</th>
                        <th>Type</th>
                        <th class="text-center">Required</th>
                        <th class="text-center">Filterable</th>
                        <th class="text-center">Variant</th>
                        <th>Options</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><i class="bi bi-grip-vertical text-muted" style="cursor: grab;"></i></td>
                        <td>
                            <div class="fw-medium text-dark">Voltage</div>
                            <div class="small text-muted">voltage_rating</div>
                        </td>
                        <td>
                            <span class="ab-type-badge"><i class="bi bi-ui-radios"></i> Select</span>
                        </td>
                        <td class="text-center"><i class="bi bi-check-circle-fill ab-status-icon active"></i></td>
                        <td class="text-center"><i class="bi bi-check-circle-fill ab-status-icon active"></i></td>
                        <td class="text-center"><i class="bi bi-dash-circle ab-status-icon inactive"></i></td>
                        <td><span class="badge bg-light text-dark border">4 Options</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-grip-vertical text-muted" style="cursor: grab;"></i></td>
                        <td>
                            <div class="fw-medium text-dark">Power Output</div>
                            <div class="small text-muted">power_watts</div>
                        </td>
                        <td>
                            <span class="ab-type-badge"><i class="bi bi-123"></i> Number</span>
                        </td>
                        <td class="text-center"><i class="bi bi-check-circle-fill ab-status-icon active"></i></td>
                        <td class="text-center"><i class="bi bi-check-circle-fill ab-status-icon active"></i></td>
                        <td class="text-center"><i class="bi bi-dash-circle ab-status-icon inactive"></i></td>
                        <td><span class="text-muted small">-</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-grip-vertical text-muted" style="cursor: grab;"></i></td>
                        <td>
                            <div class="fw-medium text-dark">Color / Finish</div>
                            <div class="small text-muted">color_finish</div>
                        </td>
                        <td>
                            <span class="ab-type-badge"><i class="bi bi-palette"></i> Color</span>
                        </td>
                        <td class="text-center"><i class="bi bi-dash-circle ab-status-icon inactive"></i></td>
                        <td class="text-center"><i class="bi bi-check-circle-fill ab-status-icon active"></i></td>
                        <td class="text-center"><i class="bi bi-check-circle-fill ab-status-icon active text-primary"></i></td>
                        <td><span class="badge bg-light text-dark border">6 Options</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-grip-vertical text-muted" style="cursor: grab;"></i></td>
                        <td>
                            <div class="fw-medium text-dark">Technical Specifications</div>
                            <div class="small text-muted">tech_specs</div>
                        </td>
                        <td>
                            <span class="ab-type-badge"><i class="bi bi-textarea-t"></i> Textarea</span>
                        </td>
                        <td class="text-center"><i class="bi bi-check-circle-fill ab-status-icon active"></i></td>
                        <td class="text-center"><i class="bi bi-dash-circle ab-status-icon inactive"></i></td>
                        <td class="text-center"><i class="bi bi-dash-circle ab-status-icon inactive"></i></td>
                        <td><span class="text-muted small">-</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Attribute Modal -->
    <div class="modal fade" id="addAttributeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content ab-modal-content">
                <div class="modal-header ab-modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-square text-primary me-2"></i> Create New Attribute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ab-modal-body">
                    <div class="row g-4">
                        <!-- Left Column: Basic Details -->
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Attribute Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="e.g. Material Type" x-model="attrName">
                                <div class="form-text">System code: <code x-text="generateCode(attrName)"></code></div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-medium">Attribute Type <span class="text-danger">*</span></label>
                                <select class="form-select" x-model="attrType">
                                    <optgroup label="Text Inputs">
                                        <option value="text">Single Line Text</option>
                                        <option value="textarea">Multi Line Text (Textarea)</option>
                                        <option value="number">Number</option>
                                    </optgroup>
                                    <optgroup label="Selectable Options">
                                        <option value="select">Dropdown Select</option>
                                        <option value="radio">Radio Buttons</option>
                                        <option value="checkbox">Multiple Checkboxes</option>
                                    </optgroup>
                                    <optgroup label="Special Inputs">
                                        <option value="color">Color Picker</option>
                                        <option value="size">Size Selector</option>
                                        <option value="date">Date Picker</option>
                                    </optgroup>
                                </select>
                            </div>

                            <!-- Dynamic Repeater for Options -->
                            <div class="ab-repeater" x-show="['select', 'radio', 'checkbox', 'color', 'size'].includes(attrType)">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="form-label fw-medium mb-0">Options <span class="text-danger">*</span></label>
                                    <button class="btn btn-sm btn-outline-primary" @click="addOption">
                                        <i class="bi bi-plus"></i> Add Option
                                    </button>
                                </div>
                                
                                <div class="ab-repeater-list">
                                    <template x-for="(option, index) in options" :key="index">
                                        <div class="ab-repeater-item">
                                            <i class="bi bi-grip-vertical ab-repeater-handle"></i>
                                            <input type="text" class="ab-repeater-input" placeholder="Option Value" x-model="option.value">
                                            <button class="ab-repeater-btn" @click="removeOption(index)"><i class="bi bi-x-lg"></i></button>
                                        </div>
                                    </template>
                                </div>
                                <div x-show="options.length === 0" class="text-center text-muted small py-3 border rounded border-dashed bg-light">
                                    No options added yet. Click "Add Option" to begin.
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Settings -->
                        <div class="col-md-5">
                            <h6 class="fw-bold mb-3">Attribute Settings</h6>
                            <div class="ab-toggle-group">
                                
                                <div class="ab-toggle-item">
                                    <div>
                                        <p class="ab-toggle-label">Required Field</p>
                                        <p class="ab-toggle-desc">Seller must provide a value</p>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" style="width: 2.5em; height: 1.25em;">
                                    </div>
                                </div>

                                <div class="ab-toggle-item">
                                    <div>
                                        <p class="ab-toggle-label">Filterable</p>
                                        <p class="ab-toggle-desc">Can be used as a search filter</p>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" checked style="width: 2.5em; height: 1.25em;">
                                    </div>
                                </div>

                                <div class="ab-toggle-item">
                                    <div>
                                        <p class="ab-toggle-label">Variant Attribute</p>
                                        <p class="ab-toggle-desc">Used to create product variations (e.g. Size, Color)</p>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" x-model="isVariant" :disabled="!['select', 'radio', 'color', 'size'].includes(attrType)" style="width: 2.5em; height: 1.25em;">
                                    </div>
                                </div>

                            </div>
                            
                            <div class="alert alert-info mt-3 small mb-0" x-show="isVariant">
                                <i class="bi bi-info-circle me-1"></i> Variant attributes automatically become filterable and required.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer ab-modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary"><i class="bi bi-save me-1"></i> Save Attribute</button>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('attributeBuilder', () => ({
            attrName: '',
            attrType: 'text',
            isVariant: false,
            options: [
                { value: 'Option 1' },
                { value: 'Option 2' }
            ],

            generateCode(name) {
                if(!name) return 'attribute_code';
                return name.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/(^_|_$)/g, '');
            },

            addOption() {
                this.options.push({ value: '' });
            },

            removeOption(index) {
                this.options.splice(index, 1);
            }
        }));
    });
</script>
@endpush
@endsection
