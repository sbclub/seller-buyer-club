{{-- Send Inquiry Modal --}}
<div class="modal fade" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('products.inquiries.store', $product) }}">
                @csrf
                <x-marketplace.submission-token />
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="inquiryModalLabel">Send Inquiry</h5>
                        <p class="text-muted small mb-0">{{ $product->name }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="sbc-pdp-modal-product mb-4">
                        <div class="d-flex align-items-center gap-3">
                            @if($firstGalleryImage['url'] ?? null)
                                <img src="{{ $firstGalleryImage['url'] }}" alt="{{ $product->name }}" class="sbc-pdp-modal-thumb">
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                @include('marketplace.products._facts')
                                <div class="text-muted small">SKU: {{ $product->sku }} · {{ $manufacturer->company_name }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="inquiry-contact_name">Your Name <span class="text-danger">*</span></label>
                            <input type="text" id="inquiry-contact_name" name="contact_name" class="form-control" value="{{ $contactName }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="inquiry-contact_phone">Phone <span class="text-danger">*</span></label>
                            <input type="tel" id="inquiry-contact_phone" name="contact_phone" class="form-control" value="{{ $contactPhone }}" autocomplete="tel" pattern="{{ \App\Rules\PhoneNumber::HTML_PATTERN }}" title="{{ \App\Rules\PhoneNumber::HINT }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="inquiry-contact_email">Email <span class="text-danger">*</span></label>
                            <input type="email" id="inquiry-contact_email" name="contact_email" class="form-control" value="{{ $contactEmail }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="inquiry-quantity">Estimated Quantity</label>
                            <input type="number" id="inquiry-quantity" name="quantity" class="form-control" min="1" value="{{ old('quantity') }}" placeholder="Optional">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="inquiry-message">Inquiry Details <span class="text-danger">*</span></label>
                            <textarea id="inquiry-message" name="message" class="form-control" rows="5" required placeholder="Tell us about your requirements, specifications, or questions...">{{ old('message') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sbc-accent">Submit Inquiry</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Order Sample Modal --}}
<div class="modal fade" id="sampleModal" tabindex="-1" aria-labelledby="sampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('products.sample-requests.store', $product) }}">
                @csrf
                <x-marketplace.submission-token />
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="sampleModalLabel">Order Sample</h5>
                        <p class="text-muted small mb-0">{{ $product->name }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="sbc-pdp-modal-product mb-4">
                        <div class="d-flex align-items-center gap-3">
                            @if($firstGalleryImage['url'] ?? null)
                                <img src="{{ $firstGalleryImage['url'] }}" alt="{{ $product->name }}" class="sbc-pdp-modal-thumb">
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                @include('marketplace.products._facts')
                                <div class="text-muted small">SBC arranges the sample from {{ $manufacturer->company_name }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="sample-contact_name">Your Name <span class="text-danger">*</span></label>
                            <input type="text" id="sample-contact_name" name="contact_name" class="form-control" value="{{ $contactName }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="sample-contact_phone">Phone <span class="text-danger">*</span></label>
                            <input type="tel" id="sample-contact_phone" name="contact_phone" class="form-control" value="{{ $contactPhone }}" autocomplete="tel" pattern="{{ \App\Rules\PhoneNumber::HTML_PATTERN }}" title="{{ \App\Rules\PhoneNumber::HINT }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="sample-contact_email">Email <span class="text-danger">*</span></label>
                            <input type="email" id="sample-contact_email" name="contact_email" class="form-control" value="{{ $contactEmail }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="sample-quantity">Sample Qty <span class="text-danger">*</span></label>
                            <input type="number" id="sample-quantity" name="quantity" class="form-control" min="1" max="10" value="{{ old('quantity', 1) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="sample-shipping_address">Shipping Address <span class="text-danger">*</span></label>
                            <textarea id="sample-shipping_address" name="shipping_address" class="form-control" rows="3" required placeholder="Full delivery address for the sample">{{ old('shipping_address') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="sample-message">Additional Notes</label>
                            <textarea id="sample-message" name="message" class="form-control" rows="3" placeholder="Optional notes for the SBC team">{{ old('message') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sbc-primary">Submit Sample Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Only the sample form sends a shipping address field.
                const wasSample = @json(array_key_exists('shipping_address', session()->getOldInput()));
                const target = wasSample ? 'sampleModal' : 'inquiryModal';
                const modalEl = document.getElementById(target);
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            });
        </script>
    @endpush
@endif
