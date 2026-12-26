@extends('marketplace.layouts.app')

@section('title', 'FAQ')
@section('meta_description', 'Frequently asked questions about Seller Buyer Club for buyers and manufacturers.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">Customer Service</p>
        <h1>Frequently Asked Questions (FAQ)</h1>
        <p class="lead">Seller Buyer Club (SBC) — a brand and B2B sourcing platform operated by SBC Trade Solutions LLP.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            <h2>General Questions</h2>
            <div class="sbc-page-faq-item">
                <strong>1. What is Seller Buyer Club (SBC)?</strong>
                <p>SBC is a B2B sourcing and trade facilitation platform that connects verified sports goods manufacturers with genuine bulk buyers. SBC manages the complete trade process, including verification, order coordination, quality inspection, payment handling, packaging, and dispatch.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>2. Is Seller Buyer Club a marketplace?</strong>
                <p>No. SBC is not an open marketplace. It operates as a controlled sourcing platform where all transactions, communications, and payments are managed through SBC to ensure trust, transparency, and accountability.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>3. Who operates Seller Buyer Club?</strong>
                <p>Seller Buyer Club is a brand and platform operated by SBC Trade Solutions LLP, a registered limited liability partnership in India.</p>
            </div>

            <h2>Buyer FAQs</h2>
            <div class="sbc-page-faq-item">
                <strong>4. Who can place an order on SBC?</strong>
                <p>Any individual, trader, retailer, institution, distributor, or bulk buyer can place an order on SBC. GST registration or formal business registration is not mandatory, unless required by law for a specific transaction.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>5. How do I place an order?</strong>
                <p>Send a <a href="{{ route('quote.create') }}">Request a Quote</a> or an inquiry from a product page. You may name a verified manufacturer or leave the choice to SBC. The SBC team then confirms the price, specifications and payment with you through its official channels. Orders are not placed or paid for on this website.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>6. Are buyers allowed to contact manufacturers directly?</strong>
                <p>No. Direct communication between buyers and manufacturers is strictly prohibited. All coordination is handled by SBC to prevent misuse, pricing manipulation, and fraud.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>7. How are payments handled?</strong>
                <p>Buyers make payments to SBC. Payments are securely held and released to manufacturers in stages as per SBC’s internal process. This ensures protection for both buyers and manufacturers.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>8. Do I need to pay shipping charges separately?</strong>
                <p>Yes. Logistics and shipping charges are borne by the buyer and must be paid before dispatch, unless explicitly agreed otherwise.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>9. How is product quality ensured?</strong>
                <p>All goods pass through SBC’s warehouse for quality inspection before dispatch. This helps ensure that products broadly match agreed specifications before being shipped.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>10. Can I cancel or modify my order after payment?</strong>
                <p>Most orders are bulk or made-to-order. Once production has commenced, orders cannot be cancelled or modified, except at SBC’s sole discretion.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>11. Are returns or exchanges allowed?</strong>
                <p>Returns and exchanges are limited and governed strictly by SBC’s <a href="{{ route('pages.return-exchange') }}">Return &amp; Exchange Policy</a>. Report a problem within {{ config('sbc.returns.report_window_hours') }} hours of delivery. Change-of-mind or preference-based returns are not permitted in bulk/B2B trade.</p>
            </div>

            <h2>Manufacturer (Seller) FAQs</h2>
            <div class="sbc-page-faq-item">
                <strong>12. Who can register as a manufacturer on SBC?</strong>
                <p>Manufacturers and suppliers of sports goods who can provide valid documents and meet SBC’s verification requirements may apply for onboarding.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>13. How does manufacturer verification work?</strong>
                <p>SBC conducts document verification before onboarding manufacturers. Only verified manufacturers are allowed to supply goods through the platform.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>14. How do manufacturers receive orders?</strong>
                <p>Orders are assigned through SBC after buyer confirmation. Manufacturers produce goods strictly as per specifications communicated by SBC.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>15. Do manufacturers need to handle logistics?</strong>
                <p>No. Manufacturers deliver goods to SBC’s designated warehouse. SBC handles quality inspection, packaging, and dispatch.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>16. Can manufacturers contact buyers directly?</strong>
                <p>No. Direct contact with buyers is strictly prohibited. All communication is managed by SBC.</p>
            </div>

            <h2>Shipping &amp; Logistics FAQs</h2>
            <div class="sbc-page-faq-item">
                <strong>17. From where are goods shipped?</strong>
                <p>All goods are dispatched from SBC’s warehouse after quality inspection and packaging.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>18. Does SBC guarantee delivery timelines?</strong>
                <p>No. Delivery timelines are indicative. SBC is not responsible for delays caused by logistics partners, weather conditions, regulatory actions, or force majeure events.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>19. What happens if goods are damaged during transit?</strong>
                <p>Transit-related issues are handled as per SBC’s Shipping and Return policies. SBC provides reasonable support but is not liable for courier-related delays or damage beyond its control.</p>
            </div>

            <h2>Account &amp; Platform FAQs</h2>
            <div class="sbc-page-faq-item">
                <strong>20. Can SBC suspend or terminate accounts?</strong>
                <p>Yes. SBC reserves the right to suspend or terminate buyer or manufacturer accounts for policy violations, misuse, fraud, or non-compliance.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>21. Is my data safe on SBC?</strong>
                <p>Yes. SBC follows reasonable data protection practices and does not share buyer or manufacturer data directly with each other. Details are handled as per SBC’s Privacy Policy.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>22. Does SBC charge any registration fees?</strong>
                <p>Any applicable fees, commissions, or charges are communicated transparently. SBC does not authorize any third party to collect unofficial fees.</p>
            </div>
            <div class="sbc-page-faq-item">
                <strong>23. How can I contact SBC for support?</strong>
                <p>Use the phone number, email addresses or form on the <a href="{{ route('pages.contact') }}">Contact page</a>. It lists each team and its hours. SBC does not entertain support requests through unofficial or third-party sources.</p>
            </div>

            <h2>Final Note</h2>
            <p>Seller Buyer Club is built on process discipline, trust, and transparency. We encourage all users to read and understand our policies before engaging on the platform.</p>
        </div>
    </div>
</section>
@endsection
