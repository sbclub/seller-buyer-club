<div x-data="variantBuilder()" class="variant-builder">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-1 text-dark">Generated Variants</h6>
            <p class="text-muted small mb-0">Based on your variant attributes (e.g., Color, Size)</p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary fw-medium" @click="generateVariants"><i class="bi bi-magic me-1"></i> Generate Variants</button>
    </div>

    <div class="table-responsive border rounded" x-show="variants.length > 0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Variant</th>
                    <th>SKU</th>
                    <th>Price (<span class="fw-normal">₹</span>)</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(variant, index) in variants" :key="index">
                    <tr>
                        <td class="fw-medium text-dark">
                            <span x-text="variant.title"></span>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" x-model="variant.sku" placeholder="Auto-generated">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" style="max-width: 120px;" x-model="variant.price" placeholder="Base price">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" style="max-width: 100px;" x-model="variant.stock" placeholder="0">
                        </td>
                        <td>
                            <select class="form-select form-select-sm" x-model="variant.status">
                                <option value="active">Active</option>
                                <option value="draft">Draft</option>
                            </select>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light text-danger border-0" @click="removeVariant(index)"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    
    <div class="text-center py-5 border rounded bg-light" x-show="variants.length === 0">
        <i class="bi bi-diagram-3 fs-1 text-muted mb-3 d-block"></i>
        <h6 class="fw-bold text-dark">No variants generated yet</h6>
        <p class="text-muted small">Click generate to automatically create variations based on attributes.</p>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        if(!window.variantBuilderDefined) {
            window.variantBuilderDefined = true;
            Alpine.data('variantBuilder', () => ({
                variants: [
                    { title: 'Red • M', sku: 'PROD-RED-M', price: 999, stock: 50, status: 'active' },
                    { title: 'Red • L', sku: 'PROD-RED-L', price: 999, stock: 30, status: 'active' },
                    { title: 'Blue • M', sku: 'PROD-BLU-M', price: 999, stock: 20, status: 'active' }
                ],
                generateVariants() {
                    // Mock generation
                    if(this.variants.length === 0) {
                        this.variants = [
                            { title: 'Red • M', sku: '', price: null, stock: 0, status: 'active' },
                            { title: 'Red • L', sku: '', price: null, stock: 0, status: 'active' }
                        ];
                    }
                },
                removeVariant(index) {
                    this.variants.splice(index, 1);
                }
            }));
        }
    });
</script>
@endpush
