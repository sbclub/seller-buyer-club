@extends('marketplace.layouts.app')

@section('title', 'Shipping Policy')
@section('meta_description', 'Learn how Seller Buyer Club packs, dispatches, and delivers B2B sports goods orders.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">Customer Service</p>
        <h1>Shipping Policy</h1>
        <p class="lead">Seller Buyer Club (SBC) — a brand and B2B sourcing platform operated by SBC Trade Solutions LLP. India’s Trusted Sourcing Club.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            <h2>1. Purpose of This Shipping Policy</h2>
            <p>This Shipping Policy explains how goods are packed, dispatched, and delivered when orders are placed through Seller Buyer Club (SBC). It is designed to provide clarity to Buyers and Manufacturers regarding shipping timelines, logistics responsibilities, costs, and risk allocation.</p>
            <p>This policy applies to all orders processed through SBC and must be read in conjunction with SBC’s Buyer Terms &amp; Conditions, Checkout Terms, and Return &amp; Exchange Policy.</p>

            <h2>2. Centralized Dispatch Model</h2>
            <ul>
                <li><strong>2.1</strong> All goods supplied through SBC are dispatched only from SBC’s designated warehouse, after completion of quality inspection and standardized packaging.</li>
                <li><strong>2.2</strong> Direct shipment from Manufacturer to Buyer is not permitted under SBC’s operating model.</li>
                <li><strong>2.3</strong> This centralized dispatch process ensures quality control, packaging consistency, and fraud prevention.</li>
            </ul>

            <h2>3. Quality Check Before Shipping</h2>
            <ul>
                <li><strong>3.1</strong> Before dispatch, goods received from manufacturers undergo a quality inspection at SBC’s warehouse.</li>
                <li><strong>3.2</strong> Only goods that meet agreed specifications and basic quality standards are approved for dispatch.</li>
                <li><strong>3.3</strong> Dispatch timelines may be impacted if rework, clarification, or corrective action is required after inspection.</li>
            </ul>

            <h2>4. Packaging Standards</h2>
            <ul>
                <li><strong>4.1</strong> SBC performs standardized packaging at its warehouse to reduce transit damage and handling issues.</li>
                <li><strong>4.2</strong> Packaging type may vary depending on product category, quantity, and logistics requirements.</li>
                <li><strong>4.3</strong> SBC is not responsible for minor cosmetic damage inherent to bulk or long-distance transportation, provided reasonable packaging standards are followed.</li>
            </ul>

            <h2>5. Logistics Partners &amp; Shipping Mode</h2>
            <ul>
                <li><strong>5.1</strong> SBC dispatches goods using trusted third-party logistics partners based on destination, shipment size, and service availability.</li>
                <li><strong>5.2</strong> The selection of logistics partner and shipping mode is at SBC’s discretion, unless specifically agreed otherwise.</li>
                <li><strong>5.3</strong> SBC does not guarantee delivery timelines promised by third-party logistics providers.</li>
            </ul>

            <h2>6. Shipping Charges</h2>
            <ul>
                <li><strong>6.1</strong> Shipping and logistics charges are borne by the Buyer, unless explicitly agreed in writing.</li>
                <li><strong>6.2</strong> Buyers are required to pay applicable logistics charges before dispatch of goods.</li>
                <li><strong>6.3</strong> Failure to pay shipping charges may result in dispatch delays or order hold.</li>
            </ul>

            <h2>7. Dispatch Timelines</h2>
            <ul>
                <li><strong>7.1</strong> Dispatch timelines are calculated after completion of production, quality inspection, and receipt of shipping charges.</li>
                <li><strong>7.2</strong> Estimated dispatch or delivery dates shared with Buyers are indicative only.</li>
                <li><strong>7.3</strong> SBC shall not be held liable for delays caused by:
                    <ul>
                        <li>Courier or transport partner delays</li>
                        <li>Weather conditions</li>
                        <li>Regulatory or government actions</li>
                        <li>Strikes, lockdowns, or force majeure events</li>
                    </ul>
                </li>
            </ul>

            <h2>8. Delivery &amp; Risk Transfer</h2>
            <ul>
                <li><strong>8.1</strong> Once goods are handed over to the logistics partner, the shipment is considered dispatched.</li>
                <li><strong>8.2</strong> Risk of loss or delay during transit lies primarily with the logistics provider.</li>
                <li><strong>8.3</strong> SBC will provide reasonable assistance in tracking or coordination but shall not be liable for transit delays beyond its control.</li>
            </ul>

            <h2>9. Delivery Address &amp; Buyer Responsibility</h2>
            <ul>
                <li><strong>9.1</strong> Buyers are responsible for providing accurate and complete delivery address details.</li>
                <li><strong>9.2</strong> SBC shall not be liable for delays, losses, or additional charges resulting from incorrect or incomplete address information.</li>
                <li><strong>9.3</strong> Any reattempt or re-routing costs due to address issues shall be borne by the Buyer.</li>
            </ul>

            <h2>10. Receipt of Goods</h2>
            <ul>
                <li><strong>10.1</strong> Buyers are advised to inspect packages at the time of delivery for visible damage.</li>
                <li><strong>10.2</strong> Any transit-related issues should be reported promptly as per SBC’s Return &amp; Exchange Policy.</li>
                <li><strong>10.3</strong> Acceptance of delivery without objection may be considered confirmation of receipt in acceptable condition, subject to policy terms.</li>
            </ul>

            <h2>11. International or Special Shipments</h2>
            <ul>
                <li><strong>11.1</strong> If international or special shipping arrangements are required, such terms must be agreed separately in writing.</li>
                <li><strong>11.2</strong> Buyers are responsible for customs duties, import regulations, and compliance where applicable.</li>
            </ul>

            <h2>12. Limitation of Liability</h2>
            <p>To the maximum extent permitted under Indian law, SBC shall not be liable for indirect, incidental, or consequential damages arising from shipping delays, courier failures, or transit-related issues.</p>

            <h2>13. Policy Updates</h2>
            <p>SBC reserves the right to update or modify this Shipping Policy at any time. Updated versions shall be effective upon publication on the platform.</p>

            <div class="sbc-page-note">
                Seller Buyer Club (SBC) • A brand and B2B sourcing platform operated by SBC Trade Solutions LLP — India’s Trusted Sourcing Club.
            </div>
        </div>
    </div>
</section>
@endsection
