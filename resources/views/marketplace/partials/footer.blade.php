<footer class="sbc-footer" id="contact">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-3">
                <div class="sbc-footer-brand mb-3">Seller Buyer Club</div>
                <p class="small mb-3 opacity-75">India's trusted B2B marketplace connecting document-verified manufacturers with wholesale buyers across the country.</p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:0;line-height:34px"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:0;line-height:34px"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:0;line-height:34px"><i class="bi bi-envelope"></i></a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-white mb-3 fw-bold">Explore</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                    <li class="mb-2"><a href="{{ route('manufacturers.index') }}">Manufacturers</a></li>
                    <li class="mb-2"><a href="{{ route('products.index') }}">Products</a></li>
                    <li class="mb-2"><a href="{{ route('blog.index') }}">Blog</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-white mb-3 fw-bold">Customer Service</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('pages.shipping-policy') }}">Shipping Policy</a></li>
                    <li class="mb-2"><a href="{{ route('pages.return-exchange') }}">Returns &amp; Exchanges</a></li>
                    <li class="mb-2"><a href="{{ route('pages.faq') }}">FAQ</a></li>
                    <li class="mb-2"><a href="{{ route('pages.contact') }}">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-white mb-3 fw-bold">Useful Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('register.manufacturer') }}">Become a Seller</a></li>
                    <li class="mb-2"><a href="{{ route('login') }}">Join as Buyer</a></li>
                    <li class="mb-2"><a href="{{ route('pages.buyer-terms') }}">Buyer Terms</a></li>
                    <li class="mb-2"><a href="{{ route('pages.checkout-terms') }}">Checkout Terms</a></li>
                    <li class="mb-2"><a href="{{ route('pages.seller-panel-terms') }}">Seller Panel Terms</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <h6 class="text-white mb-3 fw-bold">About &amp; Legal</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('pages.about') }}">About Us</a></li>
                    <li class="mb-2"><a href="{{ route('pages.careers') }}">Careers</a></li>
                    <li class="mb-2"><a href="{{ route('pages.privacy') }}">Privacy Policy</a></li>
                    <li class="mb-2"><a href="{{ route('pages.terms') }}">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-light opacity-25">
        <p class="small text-center mb-0 opacity-75">&copy; {{ date('Y') }} Seller Buyer Club. All rights reserved.</p>
    </div>
</footer>
