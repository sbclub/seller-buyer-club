<div x-data="attributeBuilder()" class="attribute-builder">
    <template x-for="(attr, index) in attributes" :key="index">
        <div class="card border mb-3 attribute-card">
            <div class="card-body p-3">
                <div class="row g-3 align-items-start">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Attribute Name</label>
                        <input type="text" class="form-control form-control-sm" x-model="attr.name" placeholder="e.g. Color">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Attribute Type</label>
                        <select class="form-select form-select-sm" x-model="attr.type">
                            <option value="text">Text</option>
                            <option value="select">Select / Dropdown</option>
                            <option value="color">Color Swatch</option>
                            <option value="size">Size</option>
                            <option value="number">Number</option>
                            <option value="checkbox">Checkbox</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-muted">Settings</label>
                        <div class="d-flex flex-wrap gap-3 mt-1">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" :id="'req-'+index" x-model="attr.required">
                                <label class="form-check-label small" :for="'req-'+index">Required</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" :id="'filt-'+index" x-model="attr.filterable">
                                <label class="form-check-label small" :for="'filt-'+index">Filterable</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" :id="'var-'+index" x-model="attr.isVariant">
                                <label class="form-check-label small" :for="'var-'+index">Variant</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-1 text-end mt-4 pt-2">
                        <button type="button" class="btn btn-sm btn-outline-danger" @click="removeAttribute(index)"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                
                <template x-if="['select', 'color', 'size'].includes(attr.type)">
                    <div class="mt-3 bg-light rounded p-3 border border-light">
                        <label class="form-label small fw-bold text-muted mb-2">Options</label>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <template x-for="(opt, optIndex) in attr.options" :key="optIndex">
                                <span class="badge bg-white text-dark border d-flex align-items-center gap-2 p-2 fw-normal">
                                    <span x-text="opt"></span>
                                    <i class="bi bi-x fs-6 cursor-pointer text-muted m-0 p-0 line-height-1" @click="removeOption(index, optIndex)" style="cursor: pointer;"></i>
                                </span>
                            </template>
                        </div>
                        <div class="input-group input-group-sm w-auto mt-2" style="max-width: 300px;">
                            <input type="text" class="form-control" placeholder="Add option (press Enter)" x-model="attr.newOption" @keydown.enter.prevent="addOption(index)">
                            <button class="btn btn-primary" type="button" @click="addOption(index)">Add</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>
    
    <button type="button" class="btn btn-light border fw-medium" @click="addAttribute">
        <i class="bi bi-plus-circle me-2 text-primary"></i> Add Custom Attribute
    </button>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        if(!window.attributeBuilderDefined) {
            window.attributeBuilderDefined = true;
            Alpine.data('attributeBuilder', () => ({
                attributes: [
                    { name: 'Color', type: 'color', required: true, filterable: true, isVariant: true, options: ['Red', 'Blue', 'Black'], newOption: '' }
                ],
                addAttribute() {
                    this.attributes.push({ name: '', type: 'text', required: false, filterable: false, isVariant: false, options: [], newOption: '' });
                },
                removeAttribute(index) {
                    this.attributes.splice(index, 1);
                },
                addOption(index) {
                    const opt = this.attributes[index].newOption.trim();
                    if(opt && !this.attributes[index].options.includes(opt)) {
                        this.attributes[index].options.push(opt);
                    }
                    this.attributes[index].newOption = '';
                },
                removeOption(attrIndex, optIndex) {
                    this.attributes[attrIndex].options.splice(optIndex, 1);
                }
            }));
        }
    });
</script>
@endpush
