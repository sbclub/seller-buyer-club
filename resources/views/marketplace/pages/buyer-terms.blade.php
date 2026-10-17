@extends('marketplace.layouts.app')

@section('title', 'Buyer Terms & Conditions')
@section('meta_description', 'Buyer Terms & Conditions for account creation on Seller Buyer Club (SBC).')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">About &amp; Legal</p>
        <h1>Buyer Terms &amp; Conditions (Account Creation)</h1>
        <p class="lead">Seller Buyer Club (SBC) — a brand and B2B sourcing platform operated by SBC Trade Solutions LLP. India’s Trusted Sourcing Club.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            <h2>1. Introduction &amp; Scope</h2>
            <p>These Buyer Terms &amp; Conditions (“Terms”) govern the registration, account creation, and use of the Seller Buyer Club (SBC) platform by buyers (“Buyer”, “You”, “User”). SBC is a B2B sourcing and trade facilitation platform operated by SBC Trade Solutions LLP, connecting verified manufacturers with genuine buyers through a controlled and transparent process.</p>
            <p>By creating an account on SBC, you confirm that you have read, understood, and agreed to be bound by these Terms, along with SBC’s Shipping Policy, Return &amp; Exchange Policy, and Privacy Policy. If you do not agree, you must not create or use a Buyer account.</p>

            <h2>2. Eligibility &amp; Buyer Registration</h2>
            <ul>
                <li><strong>2.1</strong> Buyer accounts on Seller Buyer Club (SBC) may be created by individuals, bulk purchasers, traders, retailers, institutions, or business entities intending to procure goods in bulk quantities. Business registration, GST registration, or formal trade licenses are not mandatory for account creation, unless specifically required by applicable law for a particular transaction.</li>
                <li><strong>2.2</strong> Authority &amp; Responsibility by creating an account on SBC, the Buyer confirms that they are legally competent under Indian law to enter into transactions and are responsible for ensuring compliance with any applicable legal, tax, or regulatory requirements related to their purchases. SBC shall not be responsible for determining the Buyer’s tax or regulatory obligations arising from any transaction conducted on the platform.</li>
                <li><strong>2.3</strong> SBC may require submission of business details, identification documents, or other information for verification purposes.</li>
                <li><strong>2.4</strong> SBC reserves the right to approve, reject, suspend, or terminate Buyer accounts at its sole discretion, without obligation to provide reasons.</li>
            </ul>

            <h2>3. Nature of SBC’s Role</h2>
            <ul>
                <li><strong>3.1</strong> SBC acts as a trade facilitator and intermediary and does not manufacture, own, or sell goods directly.</li>
                <li><strong>3.2</strong> SBC manages manufacturer verification, order coordination, quality inspection, payment handling, packaging, and dispatch.</li>
                <li><strong>3.3</strong> Buyers acknowledge that SBC is not responsible for manufacturing delays caused by factors beyond its operational control but will manage coordination as per its internal processes.</li>
            </ul>

            <h2>4. Buyer Account Responsibilities</h2>
            <p>By creating an account, Buyers agree to:</p>
            <ul>
                <li>Provide accurate, complete, and updated information</li>
                <li>Use the platform only for lawful business purposes</li>
                <li>Not misuse, copy, or manipulate platform data</li>
                <li>Not impersonate any individual or entity</li>
            </ul>
            <p>Buyers are solely responsible for maintaining the confidentiality of their account credentials.</p>

            <h2>5. Orders &amp; Sourcing Process</h2>
            <ul>
                <li><strong>5.1</strong> Buyers may either select a verified manufacturer through SBC or assign sourcing responsibility entirely to SBC.</li>
                <li><strong>5.2</strong> All order details, specifications, timelines, and pricing are managed through SBC’s platform and communication channels.</li>
                <li><strong>5.3</strong> Buyers acknowledge that production timelines are indicative and subject to manufacturer capacity and operational factors.</li>
            </ul>

            <h2>6. Payments &amp; Financial Terms</h2>
            <ul>
                <li><strong>6.1</strong> Buyer payments are made to SBC as per the order confirmation process.</li>
                <li><strong>6.2</strong> SBC securely holds payments and releases them to manufacturers in stages as per internal operational policies.</li>
                <li><strong>6.3</strong> Logistics charges, if applicable, are paid separately by the Buyer before dispatch.</li>
                <li><strong>6.4</strong> SBC reserves the right to withhold or adjust payments in case of disputes, quality issues, or non-compliance.</li>
            </ul>

            <h2>7. Quality Inspection &amp; Warehouse Process</h2>
            <ul>
                <li><strong>7.1</strong> All goods are routed through SBC’s warehouse for quality inspection before dispatch.</li>
                <li><strong>7.2</strong> Quality checks are conducted based on agreed specifications and visual/functional assessment.</li>
                <li><strong>7.3</strong> Buyers acknowledge that minor variations inherent to manufacturing processes may occur in B2B trade.</li>
            </ul>

            <h2>8. Communication &amp; Platform Integrity</h2>
            <ul>
                <li><strong>8.1</strong> Direct communication or exchange of contact details between Buyers and Manufacturers is strictly prohibited.</li>
                <li><strong>8.2</strong> Buyers shall not attempt to bypass SBC or conduct off-platform transactions.</li>
                <li><strong>8.3</strong> Any attempt to circumvent SBC may result in account suspension or termination.</li>
            </ul>

            <h2>9. Shipping, Dispatch &amp; Delivery</h2>
            <ul>
                <li><strong>9.1</strong> Goods are dispatched from SBC’s warehouse using trusted logistics partners.</li>
                <li><strong>9.2</strong> Delivery timelines are indicative and may vary due to logistics or external factors.</li>
                <li><strong>9.3</strong> SBC shall not be liable for delays caused by courier partners, force majeure events, or regulatory actions.</li>
            </ul>

            <h2>10. Returns, Exchanges &amp; Disputes</h2>
            <ul>
                <li><strong>10.1</strong> Returns and exchanges are governed strictly by SBC’s Return &amp; Exchange Policy.</li>
                <li><strong>10.2</strong> As this is a B2B platform, casual returns or change-of-mind returns are not permitted.</li>
                <li><strong>10.3</strong> Buyers must report issues within the defined timelines for resolution consideration.</li>
            </ul>

            <h2>11. Account Suspension &amp; Termination</h2>
            <p>SBC reserves the right to suspend or terminate Buyer accounts for:</p>
            <ul>
                <li>Breach of Terms</li>
                <li>Fraudulent activity</li>
                <li>Misuse of platform</li>
                <li>Non-payment or disputes</li>
            </ul>
            <p>Termination does not affect pending obligations or payments.</p>

            <h2>12. Limitation of Liability</h2>
            <p>To the maximum extent permitted under Indian law, SBC shall not be liable for indirect, incidental, or consequential damages, including loss of business or profits.</p>

            <h2>13. Force Majeure</h2>
            <p>SBC shall not be responsible for delays or failures arising from events beyond reasonable control, including natural disasters, strikes, government actions, or logistics disruptions.</p>

            <h2>14. Governing Law &amp; Jurisdiction</h2>
            <p>These Terms shall be governed by the laws of India, and all disputes shall be subject to the exclusive jurisdiction of Indian courts.</p>

            <h2>15. Amendments</h2>
            <p>SBC reserves the right to update or modify these Terms at any time. Continued use of the platform constitutes acceptance of revised Terms.</p>

            <div class="sbc-page-note">
                Seller Buyer Club (SBC) • A brand operated by SBC Trade Solutions LLP — India’s Trusted Sourcing Club.
            </div>
        </div>
    </div>
</section>
@endsection
