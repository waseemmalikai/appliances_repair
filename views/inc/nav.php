<!-- Sticky Navigation -->
<header class="site-header" id="siteHeader">
    <div class="container header-container">
        <div class="logo">
            <a href="<?= site_url() ?>">
                <i class="ph-fill ph-wrench"></i>
                <span class="logo-text">Fix<span class="highlight">Pro</span></span>
            </a>
        </div>

        <nav class="desktop-nav">
            <ul>
                <li><a href="/" class="active">Home</a></li>
                <li>
                    <a href="<?= site_url('/services') ?>">Services <i class="ph ph-caret-down"></i></a>
                    <ul class="dropdown">
                        <li><a href="/services/refrigerator-repair">Refrigerator Repair</a></li>
                        <li><a href="/services/washer-drayer">Washer & Dryer</a></li>
                        <li><a href="/services/oven-repair">Oven Repair</a></li>
                        <li><a href="/services/hvac-and-ac">HVAC & AC</a></li>
                    </ul>
                </li>
                <li><a href="<?= site_url('/about') ?>">Why Us</a></li>
                <li><a href="<?= site_url('/blog') ?>">Blog</a></li>
                <li><a href="<?= site_url('/contact') ?>">Contact</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="tel:+1234567890" class="phone-link">
                <i class="ph ph-phone-call"></i>
                (555) 123-4567
            </a>
            <a href="#booking" class="btn btn-primary">Book Repair</a>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="ph ph-list"></i>
            </button>
        </div>
    </div>
</header>