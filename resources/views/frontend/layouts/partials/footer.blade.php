<footer class="tw-footer">
    <div class="container">

        <!-- Top 5-Column Grid -->
        <div class="tw-footer-grid">

            <!-- 1. Brand Column -->
            <div class="tw-footer-brand-col">
                <a class="tw-brand text-decoration-none mb-2 d-inline-flex" href="{{ url('/') }}">
                    <div class="tw-brand-bag">
                        <img src="{{ asset('assets/img/logo-img/logo.png') }}" alt="TrendWear" class="tw-brand-logo tw-brand-logo--sm">
                    </div>
                    <div class="tw-brand-text">
                        <div class="tw-brand-name">Trend<strong>Wear</strong></div>
                        <div class="tw-brand-tagline">STYLE FOR EVERY YOU</div>
                    </div>
                </a>

                <p class="tw-footer-desc">
                    Your one-stop destination for fashion, electronics, home essentials and more.
                </p>

                <div class="tw-footer-socials">
                    <a href="#" class="tw-social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="tw-social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="tw-social-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="tw-social-btn" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="tw-social-btn" aria-label="Pinterest"><i class="bi bi-pinterest"></i></a>
                </div>
            </div>

            <!-- 2. Quick Links -->
            <div>
                <h6 class="tw-footer-heading">Quick Links</h6>
                <ul class="tw-footer-links">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="#">Shop</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQ's</a></li>
                </ul>
            </div>

            <!-- 3. Categories -->
            <div>
                <h6 class="tw-footer-heading">Categories</h6>
                <ul class="tw-footer-links">
                    <li><a href="#">Men</a></li>
                    <li><a href="#">Women</a></li>
                    <li><a href="#">Kids</a></li>
                    <li><a href="#">Electronics</a></li>
                    <li><a href="#">Home &amp; Living</a></li>
                </ul>
            </div>

            <!-- 4. Customer Service -->
            <div>
                <h6 class="tw-footer-heading">Customer Service</h6>
                <ul class="tw-footer-links">
                    <li><a href="#">Track Order</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Returns &amp; Refunds</a></li>
                    <li><a href="#">Payment Methods</a></li>
                    <li><a href="#">Help &amp; Support</a></li>
                </ul>
            </div>

            <!-- 5. Download App -->
            <div>
                <h6 class="tw-footer-heading">Download App</h6>
                <div class="tw-footer-apps">
                    <a href="#" class="tw-footer-store-btn">
                        <i class="bi bi-google-play"></i>
                        <div>
                            <small>GET IT ON</small>
                            <strong>Google Play</strong>
                        </div>
                    </a>
                    <a href="#" class="tw-footer-store-btn">
                        <i class="bi bi-apple"></i>
                        <div>
                            <small>Download on the</small>
                            <strong>App Store</strong>
                        </div>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright Bar -->
        <div class="tw-footer-bottom">
            <p class="tw-footer-copy">&copy; {{ date('Y') }} TrendWear. All rights reserved.</p>
            <div class="tw-footer-legal">
                <a href="#">Privacy Policy</a>
                <span>|</span>
                <a href="#">Terms &amp; Conditions</a>
                <span>|</span>
                <a href="#">Cookie Policy</a>
            </div>
        </div>

    </div>
</footer>
