@props([
    'name',
    'label',
    'multiple' => false,
    'accept' => 'image/*',
    'help' => null,
    'required' => false,
    'existingImages' => [],
    'maxSize' => null,
])
@php
    $errorKey = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $fieldId = trim(str_replace(['[]', '[', ']'], ['', '_', ''], $name), '_');
    $errorMessage = $errors->first($errorKey) ?: $errors->first($errorKey.'.*');
@endphp

<div
    class="mb-3 form-group"
    x-data="fileUploadComponent('{{ $multiple ? 'true' : 'false' }}', {{ Js::from(collect($existingImages)->filter()->values()->all()) }})"
>
    <label class="form-label fw-medium text-dark" for="{{ $fieldId }}">
        {{ $label }}
        @if($required) <span class="text-danger">*</span> @endif
    </label>

    <div class="upload-dropzone rounded {{ $errorMessage ? 'border border-danger' : '' }}"
         @dragover.prevent="dragover = true"
         @dragleave.prevent="dragover = false"
         @drop.prevent="handleDrop($event)"
         :class="{ 'border-primary bg-primary bg-opacity-10': dragover, 'bg-light border': !dragover }">

        <input type="file"
               id="{{ $fieldId }}"
               name="{{ $name }}{{ $multiple ? '[]' : '' }}"
               class="d-none"
               data-label="{{ $label }}"
               @if($required) data-required="true" @endif
               @if($maxSize) data-max-size="{{ $maxSize }}" @endif
               x-ref="fileInput"
               accept="{{ $accept }}"
               {{ $multiple ? 'multiple' : '' }}
               @change="handleInputChange($event)">

        <div class="text-center py-4 cursor-pointer" @click="$refs.fileInput.click()">
            <i class="bi bi-cloud-arrow-up fs-1 text-muted mb-2"></i>
            <h6 class="mb-1 text-dark fw-bold">Click to upload or drag and drop</h6>
            <p class="text-muted small mb-0">{{ $help ?? 'JPG, PNG, GIF or WebP (max. 2 MB)' }}</p>
        </div>

        <template x-if="files.length > 0">
            <div class="upload-preview-grid mt-3 px-3 pb-3 d-flex flex-wrap gap-3">
                <template x-for="(file, index) in files" :key="file.key">
                    <div class="upload-preview-item border rounded bg-white position-relative shadow-sm" style="width: 100px; height: 100px; padding: 4px;">
                        <template x-if="file.isImage && file.preview">
                            <img :src="file.preview" class="img-fluid rounded w-100 h-100" style="object-fit: cover;" alt="">
                        </template>
                        <template x-if="file.isImage && !file.preview">
                            <div class="file-icon-preview bg-light rounded d-flex align-items-center justify-content-center w-100 h-100">
                                <div class="spinner-border spinner-border-sm text-muted" role="status"></div>
                            </div>
                        </template>
                        <template x-if="!file.isImage">
                            <div class="file-icon-preview bg-light rounded d-flex align-items-center justify-content-center w-100 h-100">
                                <i class="bi bi-file-earmark-text fs-2 text-muted"></i>
                            </div>
                        </template>
                        <button
                            type="button"
                            class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle p-0"
                            style="width:20px; height:20px; display:flex; align-items:center; justify-content:center; transform: translate(50%, -50%);"
                            x-show="!file.existing"
                            @click.stop="removeFile(index)"
                        >
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                </template>
            </div>
        </template>
    </div>

    @if($errorMessage)
        <div class="text-danger small mt-1 server-feedback">{{ $errorMessage }}</div>
    @endif
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('fileUploadComponent', (isMultiple, existingImages = []) => ({
                    dragover: false,
                    files: [],
                    isMultiple: isMultiple === 'true',
                    nextKey: 0,

                    init() {
                        existingImages.forEach((url) => {
                            this.files.push({
                                key: `existing-${this.nextKey++}`,
                                file: null,
                                isImage: true,
                                preview: url,
                                existing: true,
                            });
                        });
                    },

                    isImageFile(file) {
                        if (file.type?.startsWith('image/')) {
                            return true;
                        }

                        return /\.(jpe?g|png|gif|webp|bmp|svg)$/i.test(file.name || '');
                    },

                    addPreviewEntry(file, existing = false) {
                        const isImage = existing || this.isImageFile(file);
                        const entry = {
                            key: existing ? `existing-${this.nextKey++}` : `new-${this.nextKey++}`,
                            file: existing ? null : file,
                            isImage,
                            preview: existing ? file : (isImage ? URL.createObjectURL(file) : null),
                            existing,
                        };

                        this.files.push(entry);

                        return entry;
                    },

                    handleInputChange(event) {
                        const selected = Array.from(event.target.files || []);

                        if (!this.isMultiple) {
                            this.clearNewPreviews();
                        } else {
                            this.clearNewPreviews();
                        }

                        selected.forEach((file) => this.addPreviewEntry(file));
                    },

                    handleDrop(event) {
                        this.dragover = false;

                        const dropped = Array.from(event.dataTransfer.files || []);
                        if (dropped.length === 0) {
                            return;
                        }

                        if (!this.isMultiple) {
                            this.clearNewPreviews();
                            this.clearInput();
                        }

                        dropped.forEach((file) => this.addPreviewEntry(file));
                        this.syncInput();
                    },

                    removeFile(index) {
                        const entry = this.files[index];
                        if (!entry || entry.existing) {
                            return;
                        }

                        this.revokePreview(entry);
                        this.files.splice(index, 1);

                        const remaining = this.files.filter((item) => item.file && !item.existing);
                        if (remaining.length === 0) {
                            this.clearInput();
                            return;
                        }

                        this.syncInput();
                    },

                    clearNewPreviews() {
                        this.files
                            .filter((entry) => !entry.existing)
                            .forEach((entry) => this.revokePreview(entry));

                        this.files = this.files.filter((entry) => entry.existing);
                    },

                    revokePreview(entry) {
                        if (entry?.preview?.startsWith('blob:')) {
                            URL.revokeObjectURL(entry.preview);
                        }
                    },

                    clearInput() {
                        if (this.$refs.fileInput) {
                            this.$refs.fileInput.value = '';
                        }
                    },

                    syncInput() {
                        const input = this.$refs.fileInput;
                        if (!input) {
                            return;
                        }

                        const dataTransfer = new DataTransfer();
                        this.files
                            .filter((entry) => entry.file && !entry.existing)
                            .forEach((entry) => dataTransfer.items.add(entry.file));

                        input.files = dataTransfer.files;
                    },
                }));
            });
        </script>
    @endpush
@endonce
