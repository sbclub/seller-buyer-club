@extends('marketplace.layouts.app')

@section('title', 'Seller Panel Terms & Conditions')
@section('meta_description', 'Seller Panel Terms & Conditions for manufacturers using Seller Buyer Club (SBC).')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">About &amp; Legal</p>
        <h1>Seller Panel Terms &amp; Conditions</h1>
        <p class="lead">Seller Buyer Club (SBC) — a brand and B2B sourcing platform operated by SBC Trade Solutions LLP. India’s Trusted Sourcing Club.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            <h2>1. Introduction &amp; Acceptance of Terms</h2>
            <p>These Terms &amp; Conditions (“Terms”) govern the access and use of the Seller Panel of Seller Buyer Club (SBC) by manufacturers, suppliers, and sellers (“Seller”, “Manufacturer”, “You”). SBC is a B2B trade facilitation platform operated by SBC Trade Solutions LLP, that connects verified manufacturers with genuine buyers through a controlled and transparent process.</p>
            <p>By registering, onboarding, or supplying goods through SBC, you agree to be legally bound by these Terms, SBC’s policies, and applicable Indian laws. If you do not agree, you must not access or use the Seller Panel.</p>

            <h2>2. Eligibility &amp; Manufacturer Verification</h2>
            <ul>
                <li><strong>2.1</strong> Only manufacturers and suppliers of sports goods eligible under Indian law may register on SBC.</li>
                <li><strong>2.2</strong> SBC conducts document verification before onboarding, which may include business registration documents, identity proofs, and other relevant records.</li>
                <li><strong>2.3</strong> SBC reserves the sole discretion to approve, reject, suspend, or terminate any Seller account without obligation to disclose internal verification criteria.</li>
                <li><strong>2.4</strong> Submission of false, misleading, or incomplete information may result in immediate termination.</li>
            </ul>

            <h2>3. Nature of SBC’s Role</h2>
            <ul>
                <li><strong>3.1</strong> SBC acts strictly as a trade facilitator and intermediary, not as a buyer, seller, distributor, or agent of the Manufacturer.</li>
                <li><strong>3.2</strong> SBC controls communication, order execution, payment handling, quality checks, packaging, and dispatch as part of its platform operations.</li>
                <li><strong>3.3</strong> Sellers acknowledge that all transactions must be executed only through SBC systems and processes.</li>
            </ul>

            <h2>4. Orders &amp; Production Obligations</h2>
            <ul>
                <li><strong>4.1</strong> Sellers shall manufacture goods strictly as per buyer specifications communicated through SBC.</li>
                <li><strong>4.2</strong> Any deviation in quality, quantity, specifications, or timelines must be immediately disclosed to SBC.</li>
                <li><strong>4.3</strong> Sellers are responsible for ensuring that goods comply with applicable laws, safety standards, and industry norms.</li>
                <li><strong>4.4</strong> Production delays, defects, or non-compliance may lead to order cancellation or penalties as determined by SBC.</li>
            </ul>

            <h2>5. Quality Responsibility &amp; Warehouse Inspection</h2>
            <ul>
                <li><strong>5.1</strong> All goods supplied by Sellers must pass through SBC’s warehouse for quality inspection and final packaging.</li>
                <li><strong>5.2</strong> SBC reserves the right to inspect, reject, or request rectification of goods that fail quality checks.</li>
                <li><strong>5.3</strong> Rejected goods may be returned to the Seller or handled as per SBC’s internal quality process.</li>
                <li><strong>5.4</strong> Costs arising from quality failures may be borne by the Seller.</li>
            </ul>

            <h2>6. Pricing, Commission &amp; Payments</h2>
            <ul>
                <li><strong>6.1</strong> SBC operates on a commission-based model, typically ranging between 3%–15%, depending on category and order size.</li>
                <li><strong>6.2</strong> Seller payments are released upon buyer order confirmation and as per SBC’s internal process. SBC may release an advance payment ranging between 20% to 50% of the order value to the Seller to enable production. The remaining balance amount shall be released within five (5) working days after the goods are dispatched to the buyer, subject to successful quality inspection, dispatch confirmation, and compliance with SBC’s operational requirements. SBC reserves the right to withhold, adjust, or delay payments in case of quality issues, order disputes, non-compliance, or breach of these Terms.</li>
                <li><strong>6.3</strong> Sellers acknowledge that buyer payments are securely held by SBC until dispatch conditions are met.</li>
                <li><strong>6.4</strong> SBC reserves the right to deduct applicable commissions, charges, or adjustments before releasing payments.</li>
            </ul>

            <h2>7. Communication &amp; Non-Circumvention</h2>
            <ul>
                <li><strong>7.1</strong> Direct communication or exchange of contact details between Sellers and Buyers is strictly prohibited.</li>
                <li><strong>7.2</strong> Sellers shall not attempt to bypass SBC, solicit buyers directly, or conduct off-platform transactions.</li>
                <li><strong>7.3</strong> Any circumvention attempt may result in immediate account termination and withholding of dues.</li>
            </ul>

            <h2>8. Packaging, Dispatch &amp; Logistics</h2>
            <ul>
                <li><strong>8.1</strong> All goods are packed and dispatched from SBC’s warehouse using standardized processes.</li>
                <li><strong>8.2</strong> Sellers must deliver goods to the designated SBC warehouse within agreed timelines.</li>
                <li><strong>8.3</strong> SBC coordinates logistics through trusted partners; Sellers are not authorized to dispatch goods directly to buyers.</li>
            </ul>

            <h2>9. Seller Conduct &amp; Compliance</h2>
            <p>Sellers agree to:</p>
            <ul>
                <li>Act in good faith</li>
                <li>Maintain consistent quality standards</li>
                <li>Comply with Indian laws and regulations</li>
                <li>Avoid misrepresentation, fraud, or unethical practices</li>
            </ul>
            <p>Any violation may result in suspension or termination.</p>

            <h2>10. Account Suspension &amp; Termination</h2>
            <ul>
                <li><strong>10.1</strong> SBC may suspend or terminate Seller access for breach of Terms, quality issues, fraud, or misconduct.</li>
                <li><strong>10.2</strong> Termination does not affect SBC’s right to settle pending orders, recover losses, or withhold payments where applicable.</li>
            </ul>

            <h2>11. Limitation of Liability</h2>
            <p>To the maximum extent permitted by Indian law, SBC shall not be liable for indirect, incidental, or consequential damages, including loss of profit, reputation, or business opportunities.</p>

            <h2>12. Force Majeure</h2>
            <p>SBC shall not be liable for delays or failures caused by events beyond reasonable control, including natural disasters, government actions, strikes, or logistics disruptions.</p>

            <h2>13. Governing Law &amp; Jurisdiction</h2>
            <p>These Terms shall be governed by the laws of India. All disputes shall be subject to the exclusive jurisdiction of Indian courts.</p>

            <h2>14. Amendments</h2>
            <p>SBC reserves the right to modify these Terms at any time. Continued use of the Seller Panel constitutes acceptance of updated Terms.</p>

            <div class="sbc-page-note">
                Seller Buyer Club (SBC) • A brand operated by SBC Trade Solutions LLP — India’s Trusted Sourcing Club.
            </div>
        </div>
    </div>
</section>
@endsection
