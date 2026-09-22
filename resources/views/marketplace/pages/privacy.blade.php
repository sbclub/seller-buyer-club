@extends('marketplace.layouts.app')

@section('title', 'Privacy Policy')
@section('meta_description', 'Learn how Seller Buyer Club protects and manages personal and business information.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">About &amp; Legal</p>
        <h1>Privacy Policy</h1>
        <p class="lead">Your business data security is our top priority. Learn how SBC protects and manages information for our B2B sports goods marketplace.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            <h2>Introduction</h2>
            <p>Seller Buyer Club (SBC) respects the privacy of its users and is committed to protecting personal and business information shared on its platform. This Privacy Policy explains how information is collected, used, stored, shared, and protected when Buyers and Manufacturers access or use the SBC platform. By accessing SBC’s website, creating an account, or using any services offered by SBC, you consent to the practices described in this Privacy Policy.</p>

            <h2>Scope of This Policy</h2>
            <p>This policy applies to Buyers creating accounts or placing orders, Manufacturers onboarding and supplying goods, and visitors interacting with SBC’s website or digital platforms. It applies only to information collected through SBC’s official platforms and communication channels.</p>

            <h2>Information We Collect</h2>
            <h3>Personal &amp; Contact Information</h3>
            <ul>
                <li>Name, phone number, email address, and address details</li>
            </ul>
            <h3>Business or Trade Information</h3>
            <ul>
                <li>Business name (if provided), manufacturing or sourcing details, and order-related information</li>
            </ul>
            <h3>Transactional Information</h3>
            <ul>
                <li>Order details, payment status, and dispatch and delivery information</li>
            </ul>
            <h3>Technical Information</h3>
            <ul>
                <li>IP address, browser type, device information, and website interaction data (for basic analytics)</li>
            </ul>

            <h2>How We Use Your Information</h2>
            <h3>Core Business Operations</h3>
            <ul>
                <li>Account creation and verification</li>
                <li>Order processing and coordination</li>
                <li>Quality inspection, packaging, and dispatch</li>
                <li>Payment handling and reconciliation</li>
            </ul>
            <h3>Platform Enhancement</h3>
            <ul>
                <li>Improve marketplace functionality and user experience</li>
                <li>Customer support and issue resolution</li>
                <li>Platform security and fraud prevention</li>
                <li>Internal operational and performance analysis</li>
            </ul>
            <p>SBC does not sell user data to third parties.</p>

            <h2>Information Sharing &amp; Disclosure</h2>
            <p>We maintain strict control over data sharing and never sell, rent, or trade your information for marketing purposes.</p>
            <h3>Authorized Sharing</h3>
            <ul>
                <li>Trusted service providers and business partners</li>
                <li>Payment processors for transaction security</li>
                <li>Logistics partners for order fulfillment</li>
            </ul>
            <h3>Legal Requirements</h3>
            <ul>
                <li>Law enforcement when legally required</li>
                <li>Regulatory compliance and audits</li>
                <li>Protection of rights and safety</li>
            </ul>
            <p>Buyer and Manufacturer data is not shared directly with each other.</p>

            <h2>Payment Information</h2>
            <p>SBC does not store sensitive payment details such as card numbers or banking credentials. Payment transactions are processed through secure and authorized payment channels, in compliance with applicable regulations.</p>

            <h2>Data Security &amp; Protection</h2>
            <ul>
                <li><strong>Encryption:</strong> End-to-end encryption for data transmission and storage</li>
                <li><strong>Access Control:</strong> Strict access controls and regular security audits</li>
                <li><strong>Monitoring:</strong> Security monitoring and threat detection</li>
                <li><strong>Access Restrictions:</strong> Access to user information is restricted to authorized personnel only</li>
            </ul>
            <p>While industry-standard practices are followed, no system is completely secure.</p>

            <h2>Data Retention</h2>
            <p>Data may be retained to fulfill business purposes, comply with legal or regulatory requirements, and resolve disputes or enforce agreements. Data may be retained even after account termination where required by law or internal compliance needs.</p>

            <h2>Your Data Rights</h2>
            <ul>
                <li>Request a copy of business information we hold</li>
                <li>Update or correct inaccurate business details</li>
                <li>Request removal of your business information</li>
                <li>Control marketing and notification settings</li>
            </ul>
            <p>Users are responsible for providing accurate information and maintaining account credential confidentiality.</p>

            <h2>Communication</h2>
            <p>By using SBC’s platform, users consent to receive transactional communications related to orders, account activity, and service updates. SBC does not engage in unsolicited promotional communication without consent.</p>

            <h2>Cookies &amp; Tracking</h2>
            <p>We use cookies and similar technologies to enhance your B2B marketplace experience, analyze platform usage, and provide personalized business recommendations.</p>
            <ul>
                <li><strong>Essential Cookies</strong> — required for platform functionality and security</li>
                <li><strong>Analytics Cookies</strong> — help us understand usage patterns and improve services</li>
                <li><strong>Preference Cookies</strong> — remember your settings and personalize experience</li>
            </ul>
            <p>Users may manage cookie preferences through their browser settings.</p>

            <h2>Children’s Privacy</h2>
            <p>SBC’s services are intended for users who are legally competent under Indian law. SBC does not knowingly collect data from minors.</p>

            <h2>Changes to This Privacy Policy</h2>
            <p>SBC reserves the right to update or modify this Privacy Policy at any time. Updated versions will be effective upon publication on the platform. Continued use of SBC’s services constitutes acceptance of the revised policy.</p>

            <h2>Governing Law</h2>
            <p>This Privacy Policy shall be governed by and interpreted in accordance with the laws of India, and any disputes shall be subject to the jurisdiction of Indian courts.</p>

            <h2>Questions About Privacy?</h2>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:sellerbuyerclub@gmail.com">sellerbuyerclub@gmail.com</a></li>
                <li><strong>Business Hours:</strong> Monday – Friday, 9:00 AM – 6:00 PM IST</li>
            </ul>

            <div class="sbc-page-note">Last Updated: September 22, 2026</div>
        </div>
    </div>
</section>
@endsection
