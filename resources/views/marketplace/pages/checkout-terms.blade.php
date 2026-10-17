@extends('marketplace.layouts.app')

@section('title', 'Checkout Terms & Conditions')
@section('meta_description', 'Checkout Terms & Conditions for placing orders on Seller Buyer Club (SBC).')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">About &amp; Legal</p>
        <h1>Buyer Terms &amp; Conditions (Checkout Page)</h1>
        <p class="lead">Seller Buyer Club (SBC) — a brand and B2B sourcing platform operated by SBC Trade Solutions LLP. India’s Trusted Sourcing Club.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            <h2>1. Purpose &amp; Applicability</h2>
            <p>These Checkout Terms &amp; Conditions (“Checkout Terms”) apply specifically to Buyers at the time of placing an order, confirming specifications, and making payment on the Seller Buyer Club (SBC) platform.</p>
            <p>By proceeding with checkout and making payment, the Buyer expressly agrees to these Checkout Terms in addition to SBC’s Buyer Account Terms, Shipping Policy, Return &amp; Exchange Policy, and Privacy Policy.</p>

            <h2>2. Order Confirmation &amp; Finality</h2>
            <ul>
                <li><strong>2.1</strong> Once an order is placed and payment is initiated or completed, the order is considered confirmed and entered into production planning.</li>
                <li><strong>2.2</strong> Buyers acknowledge that most orders placed through SBC are custom, bulk, or made-to-order, and therefore cannot be modified or cancelled once production has commenced.</li>
                <li><strong>2.3</strong> SBC reserves the right to reject or cancel an order in case of pricing errors, specification conflicts, unavailability, or compliance concerns.</li>
            </ul>

            <h2>3. Product Specifications &amp; Buyer Responsibility</h2>
            <ul>
                <li><strong>3.1</strong> Buyers are solely responsible for confirming product specifications, quantities, designs, sizes, materials, and other requirements before checkout.</li>
                <li><strong>3.2</strong> SBC shall execute the order based on specifications confirmed at checkout and subsequent written communication through SBC channels.</li>
                <li><strong>3.3</strong> Any ambiguity or missing details may impact timelines or outcomes, for which SBC shall not be held liable.</li>
            </ul>

            <h2>4. Pricing, Taxes &amp; Charges</h2>
            <ul>
                <li><strong>4.1</strong> All prices displayed or communicated are exclusive of logistics charges unless expressly stated otherwise.</li>
                <li><strong>4.2</strong> Applicable taxes, if any, shall be charged as per prevailing Indian laws and transaction requirements.</li>
                <li><strong>4.3</strong> Buyers without GST or business registration acknowledge that they are responsible for any tax implications arising from their purchase.</li>
            </ul>

            <h2>5. Payments &amp; Order Processing</h2>
            <ul>
                <li><strong>5.1</strong> Payments made at checkout are collected by SBC Trade Solutions LLP as part of its role as a trade facilitator.</li>
                <li><strong>5.2</strong> Buyer payments are used to initiate production and operational processes, including advance payments to manufacturers.</li>
                <li><strong>5.3</strong> SBC may hold payments securely and release them in stages as per its internal operational and risk-control processes.</li>
                <li><strong>5.4</strong> SBC reserves the right to delay or withhold processing in case of suspected fraud, discrepancies, or compliance issues.</li>
            </ul>

            <h2>6. Production Timelines</h2>
            <ul>
                <li><strong>6.1</strong> Production timelines shared at checkout are indicative estimates based on manufacturer capacity and order complexity.</li>
                <li><strong>6.2</strong> Delays may occur due to raw material availability, production load, force majeure events, or quality requirements.</li>
                <li><strong>6.3</strong> SBC will coordinate with manufacturers and keep Buyers informed where reasonably possible.</li>
            </ul>

            <h2>7. Quality Inspection &amp; Warehouse Handling</h2>
            <ul>
                <li><strong>7.1</strong> All goods are routed through SBC’s warehouse for quality inspection prior to dispatch.</li>
                <li><strong>7.2</strong> Quality inspection is conducted based on agreed specifications and reasonable industry standards.</li>
                <li><strong>7.3</strong> Buyers acknowledge that minor variations inherent to bulk manufacturing may occur and do not automatically qualify as defects.</li>
            </ul>

            <h2>8. Shipping, Dispatch &amp; Risk</h2>
            <ul>
                <li><strong>8.1</strong> Goods are dispatched from SBC’s warehouse using trusted third-party logistics partners.</li>
                <li><strong>8.2</strong> Buyers are required to pay logistics charges before dispatch, where applicable.</li>
                <li><strong>8.3</strong> Risk of delay or damage during transit lies with logistics providers; SBC will provide reasonable support but shall not be liable for courier delays beyond its control.</li>
            </ul>

            <h2>9. Returns, Exchanges &amp; Disputes</h2>
            <ul>
                <li><strong>9.1</strong> Returns and exchanges are governed strictly by SBC’s Return &amp; Exchange Policy.</li>
                <li><strong>9.2</strong> As a bulk/B2B sourcing platform, change-of-mind or casual returns are not permitted.</li>
                <li><strong>9.3</strong> Buyers must raise any quality or order-related issues within the defined timelines for review and resolution.</li>
            </ul>

            <h2>10. Prohibited Conduct</h2>
            <p>Buyers shall not:</p>
            <ul>
                <li>Attempt to bypass SBC</li>
                <li>Contact manufacturers directly</li>
                <li>Misuse platform data</li>
                <li>Raise false disputes or chargebacks</li>
            </ul>
            <p>Any such activity may result in account suspension or legal action.</p>

            <h2>11. Limitation of Liability</h2>
            <p>To the maximum extent permitted under Indian law, SBC shall not be liable for indirect, incidental, or consequential losses arising from order delays, manufacturing variations, or logistics disruptions.</p>

            <h2>12. Governing Law &amp; Jurisdiction</h2>
            <p>These Checkout Terms shall be governed by the laws of India, and all disputes shall be subject to the exclusive jurisdiction of Indian courts.</p>

            <h2>13. Acceptance</h2>
            <p>By clicking “Place Order”, “Pay Now”, or proceeding with checkout, the Buyer confirms acceptance of these Checkout Terms.</p>

            <div class="sbc-page-note">
                Seller Buyer Club (SBC) • A brand operated by SBC Trade Solutions LLP — India’s Trusted Sourcing Club.
            </div>
        </div>
    </div>
</section>
@endsection
