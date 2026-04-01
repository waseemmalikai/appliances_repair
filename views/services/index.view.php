<?php add_partial('header')?>
<section class="page-header">
        <div class="container">
            <h1><?= $heading ?? "REPLACE ME WITH HEADING"?></h1>
            <p><?= $sub_heading ?? "REPLACE ME WITH SUB HEAADING" ?></p>
        </div>
    </section>

    <!-- Detailed Services List -->
    <section class="section-padding">
        <div class="container">
            
            <div class="service-detail-row">
                <div class="service-detail-content">
                    <div class="service-icon-large"><i class="ph ph-thermometer-cold"></i></div>
                    <h2>Refrigerator & Freezer Repair</h2>
                    <p>Maintaining the right temperature is critical. If your fridge is running warm, leaking, or making loud noises, our experts can diagnose and fix the issue promptly. We handle compressors, thermostats, door seals, and ice makers.</p>
                    <ul class="service-checklist mt-3">
                        <li><i class="ph-bold ph-check"></i> Freon Leaks & Recharging</li>
                        <li><i class="ph-bold ph-check"></i> Compressor Replacement</li>
                        <li><i class="ph-bold ph-check"></i> Thermostat Calibration</li>
                    </ul>
                </div>
                <div class="service-detail-image">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=2670&auto=format&fit=crop" class="rounded-image shadow-md" alt="Refrigerator Repair">
                </div>
            </div>

            <div class="service-detail-row reverse">
                <div class="service-detail-content">
                    <div class="service-icon-large"><i class="ph ph-waves"></i></div>
                    <h2>Washer & Dryer Repair</h2>
                    <p>Laundry piling up? We repair top-loading, front-loading washing machines, and all types of gas and electric dryers. From draining issues to broken belts and heating elements, we have the right parts to get you spinning again.</p>
                    <ul class="service-checklist mt-3">
                        <li><i class="ph-bold ph-check"></i> Drum & Belt Repairs</li>
                        <li><i class="ph-bold ph-check"></i> Water Pump Replacement</li>
                        <li><i class="ph-bold ph-check"></i> Heating Element Fixes</li>
                    </ul>
                </div>
                <div class="service-detail-image">
                    <img src="https://images.unsplash.com/photo-1626806787461-102bc0b784e2?q=80&w=2576&auto=format&fit=crop" class="rounded-image shadow-md" alt="Washer Repair">
                </div>
            </div>

            <div class="service-detail-row">
                <div class="service-detail-content">
                    <div class="service-icon-large"><i class="ph ph-fire"></i></div>
                    <h2>Oven, Stove & Range Repair</h2>
                    <p>Don't let a broken oven ruin your dinner plans. We service gas and electric ranges, wall ovens, and cooktops. We specialize in fixing igniters, heating elements, control boards, and gas delivery systems safely.</p>
                    <ul class="service-checklist mt-3">
                        <li><i class="ph-bold ph-check"></i> Igniter Replacement</li>
                        <li><i class="ph-bold ph-check"></i> Gas Leak Detection & Repair</li>
                        <li><i class="ph-bold ph-check"></i> Temperature Sensor Calibration</li>
                    </ul>
                </div>
                <div class="service-detail-image">
                    <img src="https://images.unsplash.com/photo-1620014769062-817ab3fd1532?q=80&w=2670&auto=format&fit=crop" class="rounded-image shadow-md" alt="Oven Repair">
                </div>
            </div>

        </div>
    </section>

    <!-- Brands Section (Services Page) -->
    <section class="brands-section section-padding bg-light border-top border-bottom">
        <div class="container text-center">
            <h3 class="mb-4 text-muted" style="font-size: 1.125rem;">Authorized Repair For Top Brands</h3>
            <div class="brands-logo-grid">
                <div class="brand-logo-item">Whirlpool</div>
                <div class="brand-logo-item">Samsung</div>
                <div class="brand-logo-item">LG</div>
                <div class="brand-logo-item">GE Appliances</div>
                <div class="brand-logo-item">Maytag</div>
                <div class="brand-logo-item">KitchenAid</div>
                <div class="brand-logo-item">Bosch</div>
                <div class="brand-logo-item">Sub-Zero</div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us / Service Process -->
    <section class="process-section section-padding">
        <div class="container text-center">
            <div class="section-header">
                <span class="subtitle">The FixPro Difference</span>
                <h2>Why Trust Us With Your Appliances?</h2>
            </div>
            
            <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 3rem;">
                <div class="feature-box text-center p-4 border rounded-image shadow-sm">
                    <i class="ph-fill ph-clock text-primary mb-3" style="font-size: 3rem;"></i>
                    <h3 class="mb-2">Same-Day Service</h3>
                    <p class="text-muted">We know a broken fridge can't wait. We prioritize emergency calls and aim for same-day resolutions.</p>
                </div>
                <div class="feature-box text-center p-4 border rounded-image shadow-sm">
                    <i class="ph-fill ph-currency-circle-dollar text-primary mb-3" style="font-size: 3rem;"></i>
                    <h3 class="mb-2">Flat-Rate Pricing</h3>
                    <p class="text-muted">No hidden fees or hourly surprises. You approve the final price before we begin any work.</p>
                </div>
                <div class="feature-box text-center p-4 border rounded-image shadow-sm">
                    <i class="ph-fill ph-certificate text-primary mb-3" style="font-size: 3rem;"></i>
                    <h3 class="mb-2">90-Day Guarantee</h3>
                    <p class="text-muted">We stand behind our work. If the same part fails within 90 days, we'll replace it for free.</p>
                </div>
            </div>
        </div>
    </section>

<?php include './views/inc/footer.php' ?>