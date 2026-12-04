<footer class="tw-footer">
    <div class="container">

        <!-- Top 5-Column Grid -->
        <div class="tw-footer-grid">

            <!-- 1. Brand Column -->
            <div class="tw-footer-brand-col">
                <a class="tw-brand text-decoration-none mb-2 d-inline-flex" href="{{ url('/') }}">
                    <div class="tw-brand-bag">
                        <svg width="34" height="34" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 14V11C14 7.68629 16.6863 5 20 5C23.3137 5 26 7.68629 26 11V14" stroke="#38bdf8" stroke-width="2.6" stroke-linecap="round"/>
                            <rect x="6" y="13" width="28" height="23" rx="5" fill="#facc15"/>
                            <path d="M6 18C6 15.2386 8.23858 13 11 13H29C31.7614 13 34 15.2386 34 18V20H6V18Z" fill="#eab308"/>
                            <path d="M15 21H25M20 21V31" stroke="#0f172a" stroke-width="3" stroke-linecap="round"/>
                        </svg>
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
