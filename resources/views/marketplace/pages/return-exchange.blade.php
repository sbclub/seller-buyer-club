@extends('marketplace.layouts.app')

@section('title', 'Returns & Exchanges')
@section('meta_description', 'Return and exchange policy for Seller Buyer Club B2B bulk orders.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@php
    $window = config('sbc.returns.report_window_hours');
    $evidence = config('sbc.returns.evidence');
    $team = config('sbc.support.teams.returns');
    $perFile = \App\Support\UploadLimits::perFileKb($evidence['max_kb']);
    $total = \App\Support\UploadLimits::totalKb();
    $now = now(config('app.display_timezone'));
@endphp

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">Customer Service</p>
        <h1>Return &amp; Exchange Policy</h1>
        <p class="lead">A B2B policy designed for fairness, quality accountability, and operational feasibility on the SBC platform.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        @include('marketplace.partials.submission-receipt')

        <div class="sbc-page-card sbc-page-content">
            <h2>1. Purpose of This Policy</h2>
            <p>This Return &amp; Exchange Policy outlines the conditions under which returns, replacements, or exchanges may be considered for orders placed through Seller Buyer Club (SBC). As SBC operates primarily as a bulk and B2B sourcing platform, this policy is designed to balance fairness, quality accountability, and operational feasibility. This policy must be read along with SBC’s Buyer Terms &amp; Conditions, Checkout Terms, and Shipping Policy.</p>

            <h2>2. Nature of Products &amp; B2B Understanding</h2>
            <ul>
                <li>Most products sourced through SBC are bulk, made-to-order, or customized based on buyer specifications.</li>
                <li>Buyers acknowledge that B2B and bulk trade does not operate on a retail return model.</li>
                <li>Change-of-mind, preference-based, or non-defective returns are not permitted.</li>
            </ul>

            <h2>3. Quality Inspection as Primary Safeguard</h2>
            <ul>
                <li>SBC conducts a quality inspection at its warehouse before dispatch.</li>
                <li>This inspection ensures goods broadly match agreed specifications and acceptable quality standards.</li>
                <li>Inspection significantly reduces defective or incorrect shipments; however, it does not eliminate all risks.</li>
            </ul>

            <h2>4. Eligible Cases for Return or Exchange</h2>
            <ul>
                <li>Material deviation from confirmed specifications</li>
                <li>Manufacturing defects affecting usability</li>
                <li>Incorrect quantity supplied</li>
                <li>Damage caused prior to dispatch from SBC’s warehouse</li>
            </ul>
            <p>Approval of any return or exchange is at SBC’s sole discretion after internal review.</p>

            <h2>5. Non-Eligible Cases</h2>
            <ul>
                <li>Change of mind or buyer preference</li>
                <li>Minor variations inherent to bulk manufacturing</li>
                <li>Wear and tear or damage during transit (subject to courier claims)</li>
                <li>Delay in delivery caused by logistics partners or force majeure</li>
                <li>Issues reported after the defined reporting timeline</li>
                <li>Orders where goods have been used, altered, or resold</li>
            </ul>

            <h2>6. Reporting Timeline &amp; Procedure</h2>
            <ul>
                <li>Buyers must report eligible issues within <strong>{{ $window }} hours</strong> of delivery.</li>
                <li>Complaints must be submitted through SBC’s official channels and include order details (invoice or reference number), clear images, and a description of the concern.</li>
                <li>The form accepts up to {{ $evidence['max_files'] }} photos or PDF files. Send videos by email to <a href="mailto:{{ $team['email'] }}">{{ $team['email'] }}</a> and quote the reference you receive.</li>
            </ul>
            <p>Failure to report within the specified timeline may result in rejection of the request.</p>
            <div class="mb-4" id="return-form">
                <button type="button" class="btn sbc-return-form-btn" data-bs-toggle="modal" data-bs-target="#returnRequestModal">
                    Fill Return Request Form
                </button>
            </div>

            <h2>7. Review &amp; Resolution Process</h2>
            <ul>
                <li>SBC will review complaints internally, which may include consultation with the manufacturer.</li>
                <li>Buyers may be required to provide additional evidence for verification.</li>
                <li>Possible outcomes: approve replacement, approve partial adjustment, or reject the claim.</li>
            </ul>
            <p>No automatic returns or refunds are guaranteed.</p>

            <h2>8. Return Logistics (If Approved)</h2>
            <ul>
                <li>If approved, SBC will communicate the return process clearly.</li>
                <li>Unauthorized returns sent without SBC approval will not be accepted.</li>
                <li>Logistics arrangements for approved returns will be communicated case-by-case.</li>
            </ul>

            <h2>9. Refunds &amp; Adjustments</h2>
            <ul>
                <li>Refunds, if approved, are processed through the original payment method or adjusted against future orders.</li>
                <li>SBC may deduct applicable costs related to logistics, handling, or damages.</li>
                <li>Refund timelines may vary depending on the nature of the resolution.</li>
            </ul>

            <h2>10. Manufacturer Accountability</h2>
            <ul>
                <li>Approved returns or exchanges due to manufacturing defects may be adjusted against the concerned manufacturer.</li>
                <li>SBC retains full authority to determine responsibility and settlement methods.</li>
            </ul>

            <h2>11. Misuse &amp; Fraud Prevention</h2>
            <ul>
                <li>SBC strictly monitors return requests to prevent misuse or fraudulent claims.</li>
                <li>Repeated false or exaggerated claims may result in account suspension or termination.</li>
            </ul>

            <h2>12. Limitation of Liability</h2>
            <p>To the maximum extent permitted under Indian law, SBC shall not be liable for indirect or consequential losses arising from return or exchange disputes.</p>

            <h2>13. Policy Updates</h2>
            <p>SBC reserves the right to amend or update this Return &amp; Exchange Policy at any time. Updated versions shall be effective upon publication on the platform.</p>

            <h2>B2B Support Team</h2>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:{{ $team['email'] }}">{{ $team['email'] }}</a> ({{ lcfirst($team['response']) }})</li>
                <li><strong>Report window:</strong> Within {{ $window }} hours of delivery via official channels</li>
                <li><strong>Business hours:</strong> {{ $team['hours'] }}</li>
            </ul>

            <div class="sbc-page-note">
                Last Updated: 22/09/2026 | Seller Buyer Club (SBC) • A brand operated by SBC Trade Solutions LLP — India’s Trusted Sourcing Club.
            </div>
        </div>
    </div>
</section>

{{-- Return / Exchange Form Modal --}}
<div class="modal fade" id="returnRequestModal" tabindex="-1" aria-labelledby="returnRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content sbc-return-modal">
            <button type="button" class="btn-close sbc-return-modal__close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="sbc-return-modal__body">
                <div class="sbc-return-modal__brand text-center">
                    <div class="sbc-return-modal__logo">SBC</div>
                    <div class="sbc-return-modal__tagline">where Buyers meets Sellers</div>
                    <p class="sbc-return-modal__kicker">Submit Return or Exchange Request</p>
                    <h2 class="sbc-return-modal__title" id="returnRequestModalLabel">Return / Exchange Form</h2>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pages.return-exchange.store') }}" method="POST" enctype="multipart/form-data" data-return-form data-window-hours="{{ $window }}">
                    @csrf
                    <x-marketplace.submission-token />
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="return_name">Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="return_name" name="name" value="{{ old('name') }}" placeholder="Your full name" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="return_email">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="return_email" name="email" value="{{ old('email') }}" placeholder="Your email address" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="return_phone">Phone Number</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="return_phone" name="phone" value="{{ old('phone') }}" placeholder="Your phone number" autocomplete="tel" pattern="{{ \App\Rules\PhoneNumber::HTML_PATTERN }}" title="{{ \App\Rules\PhoneNumber::HINT }}" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="return_order_id">Order ID</label>
                            <input type="text" class="form-control @error('order_id') is-invalid @enderror" id="return_order_id" name="order_id" value="{{ old('order_id') }}" placeholder="Your Order ID" required>
                            @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="return_delivered_at">Delivered on (date and time, IST)</label>
                            <input type="datetime-local" class="form-control @error('delivered_at') is-invalid @enderror" id="return_delivered_at" name="delivered_at" value="{{ old('delivered_at') }}" max="{{ $now->format('Y-m-d\TH:i') }}" data-now="{{ $now->format('Y-m-d\TH:i:s') }}" aria-describedby="return_deadline" required>
                            @error('delivered_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text" id="return_deadline" data-return-deadline role="status">Problems must be reported within {{ $window }} hours of delivery.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="return_reason">Reason for Return / Exchange</label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" id="return_reason" name="reason" rows="4" placeholder="Describe the issue or reason for return" required>{{ old('reason') }}</textarea>
                            @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="return_evidence">Photos or documents of the problem</label>
                            <input type="file" class="form-control @if($errors->has('evidence') || $errors->has('evidence.*')) is-invalid @endif" id="return_evidence" name="evidence[]" multiple accept="{{ '.'.implode(',.', $evidence['extensions']) }}" data-max-files="{{ $evidence['max_files'] }}" data-max-kb="{{ $perFile }}" data-total-kb="{{ $total }}" aria-describedby="return_evidence_help return_evidence_status">
                            <div class="invalid-feedback" id="return_evidence_status" data-evidence-status role="alert">{{ $errors->first('evidence') ?: $errors->first('evidence.*') }}</div>
                            <div class="form-text" id="return_evidence_help">Up to {{ $evidence['max_files'] }} files: JPG, PNG, WEBP or PDF, {{ \App\Support\UploadLimits::label($perFile) }} each{{ $total ? ' and '.\App\Support\UploadLimits::label($total).' together' : '' }}. Show the defect, the carton label and the quantity. The confirmation tells you how many files we received.</div>
                        </div>
                    </div>
                    <button type="submit" class="btn sbc-return-submit-btn w-100 mt-4">Submit Request</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if($errors->any())
            const modal = new bootstrap.Modal(document.getElementById('returnRequestModal'));
            modal.show();
        @endif
    });
</script>
@endpush
