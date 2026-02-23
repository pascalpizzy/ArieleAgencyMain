<x-ui.header />

<style>
    /* ===== WELCOME PAGE CUSTOM STYLES ===== */
    :root {
        --brand-navy: #0B1E3D;
        --brand-gold: #C9A84C;
        --brand-blue: #1A6FC4;
        --brand-light: #F4F7FC;
        --brand-white: #FFFFFF;
        --brand-muted: #6B7A99;
        --brand-dark: #060F1E;
    }

    /* Google Font */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    body {
        font-family: 'Inter', sans-serif;
    }

    /* ---- Section label ---- */
    .section-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--brand-gold);
        background: rgba(201, 168, 76, 0.12);
        border: 1px solid rgba(201, 168, 76, 0.35);
        border-radius: 50px;
        padding: 6px 18px;
        margin-bottom: 16px;
    }

    /* ---- Gradient underline divider ---- */
    .gradient-divider {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--brand-gold), var(--brand-blue));
        border-radius: 4px;
        margin: 0 auto 0;
    }

    /* ---- Stats Banner ---- */
    .stats-banner {
        background: linear-gradient(120deg, var(--brand-dark) 0%, #0d2248 55%, #0b1e3d 100%);
        position: relative;
        overflow: hidden;
    }

    .stats-banner::before {
        content: '';
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201, 168, 76, 0.10) 0%, transparent 70%);
        top: -120px;
        left: -100px;
        pointer-events: none;
    }

    .stats-banner::after {
        content: '';
        position: absolute;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(26, 111, 196, 0.13) 0%, transparent 70%);
        bottom: -100px;
        right: -60px;
        pointer-events: none;
    }

    .stat-item {
        text-align: center;
        padding: 36px 28px;
        position: relative;
        z-index: 2;
    }

    .stat-item+.stat-item {
        border-left: 1px solid rgba(255, 255, 255, 0.08);
    }

    .stat-number {
        font-size: clamp(2.8rem, 5vw, 4rem);
        font-weight: 800;
        color: var(--brand-white);
        line-height: 1;
        letter-spacing: -1px;
        margin-bottom: 6px;
        background: linear-gradient(135deg, #fff 40%, var(--brand-gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-separator {
        width: 36px;
        height: 2px;
        background: linear-gradient(90deg, var(--brand-gold), transparent);
        border-radius: 2px;
        margin: 10px auto 12px;
    }

    .stat-label {
        font-size: 0.88rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.60);
        letter-spacing: 0.5px;
        text-transform: uppercase;
        line-height: 1.5;
    }

    .stat-icon-top {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: rgba(201, 168, 76, 0.14);
        border: 1px solid rgba(201, 168, 76, 0.28);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .stat-icon-top i {
        color: var(--brand-gold);
        font-size: 1.15rem;
    }

    /* ---- About section ---- */
    .about-section {
        background: var(--brand-white);
    }

    .about-img-wrap {
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 20px 60px rgba(11, 30, 61, 0.18);
    }

    .about-img-wrap img {
        width: 100%;
        height: 520px;
        object-fit: cover;
        display: block;
    }

    .about-img-badge {
        position: absolute;
        bottom: 28px;
        left: 28px;
        background: linear-gradient(135deg, var(--brand-gold), #e8c06a);
        color: var(--brand-navy);
        border-radius: 14px;
        padding: 16px 24px;
        font-weight: 700;
        font-size: 0.9rem;
        box-shadow: 0 8px 24px rgba(201, 168, 76, 0.40);
    }

    .about-img-badge span {
        display: block;
        font-size: 2rem;
        font-weight: 800;
    }

    .contact-mini {
        display: flex;
        align-items: center;
        gap: 18px;
        background: var(--brand-light);
        border-radius: 14px;
        padding: 20px 24px;
        margin-top: 28px;
        border: 1px solid rgba(201, 168, 76, 0.20);
    }

    .contact-mini .icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        flex-shrink: 0;
        background: linear-gradient(135deg, var(--brand-gold), #e8c06a);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .contact-mini .icon-wrap i {
        color: var(--brand-white);
        font-size: 1.1rem;
    }

    /* ---- Service cards ---- */
    .service-wrap {
        background: var(--brand-light);
    }

    .service-card {
        background: var(--brand-white);
        border-radius: 18px;
        padding: 36px 28px;
        box-shadow: 0 4px 24px rgba(11, 30, 61, 0.07);
        border: 1px solid rgba(11, 30, 61, 0.07);
        transition: all .3s ease;
        height: 100%;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 60px rgba(11, 30, 61, 0.15);
        border-color: rgba(201, 168, 76, 0.35);
    }

    .service-icon {
        width: 68px;
        height: 68px;
        border-radius: 18px;
        background: linear-gradient(135deg, var(--brand-navy), var(--brand-blue));
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        transition: transform .3s ease;
    }

    .service-card:hover .service-icon {
        transform: scale(1.08) rotate(4deg);
    }

    .service-icon i {
        font-size: 1.5rem;
        color: var(--brand-gold);
    }

    .service-card h5 {
        font-weight: 700;
        color: var(--brand-navy);
        margin-bottom: 12px;
    }

    .service-card p {
        color: var(--brand-muted);
        font-size: 0.92rem;
        line-height: 1.75;
        margin: 0;
    }

    /* ---- Why Us ---- */
    .why-section {
        background: var(--brand-white);
    }

    .why-img-wrap {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(11, 30, 61, 0.16);
        height: 520px;
    }

    .why-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .check-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid rgba(11, 30, 61, 0.06);
    }

    .check-item:last-child {
        border-bottom: none;
    }

    .check-dot {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        flex-shrink: 0;
        background: linear-gradient(135deg, var(--brand-gold), #e8c06a);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }

    .check-dot i {
        font-size: 0.75rem;
        color: var(--brand-navy);
    }

    .check-item span {
        color: #2d3a50;
        font-size: 0.95rem;
        font-weight: 500;
        line-height: 1.5;
    }

    /* ---- Testimonials ---- */
    .testimonial-section {
        background: var(--brand-light);
    }

    /* Force equal heights across all carousel items */
    .owl-carousel.testimonial-carousel .owl-stage {
        display: flex !important;
    }
    .owl-carousel.testimonial-carousel .owl-item {
        display: flex;
        flex: 1 0 auto;
    }
    .owl-carousel.testimonial-carousel .testimonial-item {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    .owl-carousel.testimonial-carousel .testimonial-item .quote-body {
        flex: 1;             /* stretch to fill remaining height */
        display: flex;
        flex-direction: column;
    }
    .owl-carousel.testimonial-carousel .testimonial-item .quote-body .quote-text {
        flex: 1;
    }

    .testimonial-item {
        background: var(--brand-white) !important;
        border-radius: 18px !important;
        border: 1px solid rgba(201, 168, 76, 0.18);
        box-shadow: 0 6px 30px rgba(11, 30, 61, 0.08);
        overflow: hidden;
    }

    .testimonial-item .border-bottom {
        border-color: rgba(11, 30, 61, 0.08) !important;
    }

    .testimonial-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--brand-navy), var(--brand-blue));
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        color: var(--brand-gold);
        flex-shrink: 0;
        margin-right: 14px;
    }

    .testimonial-item h4 {
        color: var(--brand-navy) !important;
        font-weight: 700;
    }

    .testimonial-item small {
        color: var(--brand-muted) !important;
        font-size: 0.78rem;
    }

    .testimonial-item .quote-text {
        color: #3a4a60;
        font-size: 0.95rem;
        line-height: 1.8;
        font-style: italic;
        margin-bottom: 0;
    }

    .quote-mark {
        color: var(--brand-gold);
        font-size: 2.8rem;
        line-height: .6;
        font-family: Georgia, serif;
    }

    /* ---- How It Works ---- */
    .how-section {
        background: linear-gradient(150deg, var(--brand-dark) 0%, #0d2045 60%, #0b1e3d 100%);
    }

    .step-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        flex-shrink: 0;
        border: 2px solid rgba(201, 168, 76, 0.45);
        background: rgba(201, 168, 76, 0.10);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--brand-gold);
    }

    .step-connector {
        width: 2px;
        height: 44px;
        background: linear-gradient(to bottom, rgba(201, 168, 76, 0.4), rgba(201, 168, 76, 0.05));
        margin: 6px auto;
    }

    .step-text {
        color: rgba(255, 255, 255, 0.88);
        font-size: 1rem;
        line-height: 1.65;
        padding-top: 10px;
    }

    .how-tagline {
        font-size: 1.05rem;
        color: var(--brand-gold);
        border-left: 3px solid var(--brand-gold);
        padding-left: 16px;
        font-weight: 500;
    }

    .how-img-wrap {
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 0 70px rgba(201, 168, 76, 0.20);
        border: 1px solid rgba(201, 168, 76, 0.18);
    }

    .how-img-wrap img {
        width: 100%;
        height: 460px;
        object-fit: cover;
        display: block;
    }

    /* ---- Pricing ---- */
    .pricing-section {
        background: var(--brand-light);
    }

    .pricing-card {
        background: var(--brand-white);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(11, 30, 61, 0.08);
        box-shadow: 0 6px 30px rgba(11, 30, 61, 0.07);
        height: 100%;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .pricing-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 56px rgba(11, 30, 61, 0.14);
    }

    .pricing-header {
        padding: 32px 28px 24px;
        border-bottom: 1px solid rgba(11, 30, 61, 0.07);
    }

    .pricing-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--brand-blue);
        margin-bottom: 10px;
    }

    .pricing-amount {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--brand-navy);
        line-height: 1;
    }

    .pricing-desc {
        font-size: 0.88rem;
        color: var(--brand-muted);
        line-height: 1.6;
        margin-top: 8px;
    }

    .pricing-body {
        padding: 28px;
    }

    .pricing-feature {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 0.9rem;
        color: #3a4a60;
    }

    .pricing-feature i {
        color: var(--brand-blue);
        margin-top: 2px;
        flex-shrink: 0;
    }

    /* Featured pricing card */
    .pricing-card.featured {
        background: linear-gradient(155deg, var(--brand-navy) 0%, #153060 100%);
        border-color: rgba(201, 168, 76, 0.30);
        box-shadow: 0 16px 50px rgba(11, 30, 61, 0.30);
    }

    .pricing-card.featured .pricing-header {
        border-color: rgba(255, 255, 255, 0.10);
    }

    .pricing-card.featured .pricing-label {
        color: var(--brand-gold);
    }

    .pricing-card.featured .pricing-amount {
        color: var(--brand-white);
    }

    .pricing-card.featured .pricing-desc {
        color: rgba(255, 255, 255, 0.65);
    }

    .pricing-card.featured .pricing-feature {
        color: rgba(255, 255, 255, 0.85);
    }

    .pricing-card.featured .pricing-feature i {
        color: var(--brand-gold);
    }

    .popular-badge {
        background: linear-gradient(90deg, var(--brand-gold), #e8c06a);
        color: var(--brand-navy);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 50px;
    }

    /* Custom plan */
    .custom-plan-box {
        background: var(--brand-navy);
        border: 1px solid rgba(201, 168, 76, 0.20);
        border-radius: 18px;
        padding: 40px 48px;
    }

    /* ---- CTA strip ---- */
    .cta-strip {
        background: linear-gradient(100deg, var(--brand-navy) 0%, var(--brand-blue) 100%);
        position: relative;
        overflow: hidden;
    }

    .cta-strip::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(201, 168, 76, 0.12);
    }

    .cta-strip::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: 10%;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
    }

    /* ---- Btn overrides ---- */
    .btn-gold {
        background: linear-gradient(135deg, var(--brand-gold), #e8c06a);
        color: var(--brand-navy);
        font-weight: 700;
        border: none;
        transition: all .3s ease;
    }

    .btn-gold:hover {
        background: linear-gradient(135deg, #e8c06a, var(--brand-gold));
        color: var(--brand-navy);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(201, 168, 76, 0.45);
    }

    .btn-outline-gold {
        border: 2px solid var(--brand-gold);
        color: var(--brand-gold);
        font-weight: 600;
        background: transparent;
        transition: all .3s ease;
    }

    .btn-outline-gold:hover {
        background: var(--brand-gold);
        color: var(--brand-navy);
    }

    .btn-navy {
        background: var(--brand-navy);
        color: var(--brand-white);
        font-weight: 700;
        border: none;
        transition: all .3s ease;
    }

    .btn-navy:hover {
        background: #0d2045;
        color: var(--brand-white);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(11, 30, 61, 0.35);
    }
</style>


<!-- ===================== STATS BANNER ===================== -->
<section class="stats-banner py-0 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container-fluid px-0">
        <div class="row g-0">

            <!-- Happy Clients -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.1s">
                <div class="stat-item">
                    <div class="stat-icon-top">
                        <i class="fa fa-users"></i>
                    </div>
                    <div class="stat-number">100+</div>
                    <div class="stat-separator"></div>
                    <div class="stat-label">Happy Clients<br>Worldwide</div>
                </div>
            </div>

            <!-- Projects Done -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.25s">
                <div class="stat-item">
                    <div class="stat-icon-top">
                        <i class="fa fa-check-double"></i>
                    </div>
                    <div class="stat-number">950+</div>
                    <div class="stat-separator"></div>
                    <div class="stat-label">Projects Successfully<br>Delivered</div>
                </div>
            </div>

            <!-- Global Reach -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.4s">
                <div class="stat-item">
                    <div class="stat-icon-top">
                        <i class="fa fa-globe"></i>
                    </div>
                    <div class="stat-number">Global</div>
                    <div class="stat-separator"></div>
                    <div class="stat-label">Reach Across<br>Multiple Regions</div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ===================== STATS BANNER END ===================== -->


<!-- ===================== ABOUT ===================== -->
<section class="about-section py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <!-- Text -->
            <div class="col-lg-7">
                <div class="section-badge">About Us</div>
                <h1 class="fw-bold mb-4"
                    style="color: var(--brand-navy); font-size: clamp(1.8rem, 3vw, 2.5rem); line-height: 1.25;">
                    Build systems. Run projects. Support customers. Scale operations —&nbsp;without hiring full-time
                    staff.
                </h1>
                <p class="mb-4" style="color: var(--brand-muted); font-size: 1.02rem; line-height: 1.85;">
                    Ariele Agency provides trained virtual professionals who work as an extension of your business. From
                    executive and operational support to data services, digital marketing, and customer management, we
                    help companies streamline workflows, execute projects, and maintain consistency across teams.
                </p>
                <p class="mb-4" style="color: var(--brand-muted); font-size: 1.02rem; line-height: 1.7;">
                    We don't just "assist." &nbsp;<strong style="color: var(--brand-navy);">We help your business run
                        better.</strong>
                </p>

                <div class="contact-mini wow fadeIn" data-wow-delay="0.4s">
                    <div class="icon-wrap"><i class="fa fa-phone-alt"></i></div>
                    <div>
                        <p class="mb-1 fw-600" style="color: var(--brand-navy); font-weight: 600;">Call or send a mail
                            to ask any question:</p>
                        <p class="mb-0" style="color: var(--brand-muted); font-size: 0.92rem;">+234 706 304 5411
                            &nbsp;|&nbsp; <span style="color: var(--brand-blue);">info@arieleagency.com</span></p>
                    </div>
                </div>

                <a href="/contact-us" class="btn btn-gold py-3 px-5 mt-4 wow zoomIn rounded-pill" data-wow-delay="0.6s">
                    Send a Mail &nbsp;<i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <!-- Image -->
            <div class="col-lg-5 wow zoomIn" data-wow-delay="0.5s">
                <div class="about-img-wrap">
                    <img src="img/ariele3.jpg" alt="Ariele Agency Team">
                    <div class="about-img-badge">
                        <span>3+</span> Years of Excellence
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ===================== ABOUT END ===================== -->


<!-- ===================== SERVICES ===================== -->
<section class="service-wrap py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <!-- Title -->
        <div class="text-center mb-5">
            <div class="section-badge">Our Services</div>
            <h2 class="fw-bold" style="color: var(--brand-navy); font-size: clamp(1.7rem, 2.8vw, 2.3rem);">What We
                Support</h2>
            <div class="gradient-divider mt-3"></div>
        </div>

        <div class="row g-4 mb-5">
            <!-- Admin & Executive -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-card">
                    <div class="service-icon"><i class="fa fa-briefcase"></i></div>
                    <h5>Administrative &amp; Executive Assistance</h5>
                    <p>End-to-end operational support for founders, executives, and teams. Keep projects moving and
                        priorities clear.</p>
                </div>
            </div>
            <!-- Data Management -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="service-card">
                    <div class="service-icon"><i class="fa fa-database"></i></div>
                    <h5>Data Management Services</h5>
                    <p>Accurate, structured, and scalable data support — handled with precision and confidentiality.</p>
                </div>
            </div>
            <!-- Digital Marketing -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-card">
                    <div class="service-icon"><i class="fa fa-bullhorn"></i></div>
                    <h5>Digital Marketing Support</h5>
                    <p>Execution support for your digital presence. Your strategy shouldn't sit idle — we help get it
                        done.</p>
                </div>
            </div>
            <!-- Customer Management -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="service-card">
                    <div class="service-icon"><i class="fa fa-headset"></i></div>
                    <h5>Customer Management &amp; Call Center</h5>
                    <p>Professional customer communication across all channels — fast, structured, and human.</p>
                </div>
            </div>
        </div>

        <div class="text-center wow fadeInUp" data-wow-delay="0.5s">
            <a href="/service" class="btn btn-navy py-3 px-5 rounded-pill">
                See Full Service Details &nbsp;<i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<!-- ===================== SERVICES END ===================== -->


<!-- ===================== WHY CHOOSE US ===================== -->
<section class="why-section py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <!-- Image -->
            <div class="col-lg-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="why-img-wrap">
                    <img src="img/ariele16.jpg" alt="Why Choose Ariele Agency">
                </div>
            </div>
            <!-- Content -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="section-badge">Why Choose Us</div>
                <h2 class="fw-bold mb-4" style="color: var(--brand-navy); font-size: clamp(1.7rem, 2.8vw, 2.3rem);">
                    Why Companies Choose Ariele Agency
                </h2>
                <p class="mb-4" style="color: var(--brand-muted); line-height: 1.8;">
                    We integrate into your existing tools and workflows — Slack, email, CRM systems, project management
                    platforms, and more.
                </p>

                <div class="check-item">
                    <div class="check-dot"><i class="fa fa-check"></i></div>
                    <span>Operations-focused assistants, not task runners</span>
                </div>
                <div class="check-item">
                    <div class="check-dot"><i class="fa fa-check"></i></div>
                    <span>Flexible monthly subscriptions</span>
                </div>
                <div class="check-item">
                    <div class="check-dot"><i class="fa fa-check"></i></div>
                    <span>No hiring, HR, or long-term contracts</span>
                </div>
                <div class="check-item">
                    <div class="check-dot"><i class="fa fa-check"></i></div>
                    <span>Professionals trained for real business environments</span>
                </div>
                <div class="check-item">
                    <div class="check-dot"><i class="fa fa-check"></i></div>
                    <span>Excellent support that grows with your company</span>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ===================== WHY CHOOSE US END ===================== -->


<!-- ===================== TESTIMONIALS ===================== -->
<section class="testimonial-section py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="text-center mb-5">
            <div class="section-badge">Client Reviews</div>
            <h2 class="fw-bold" style="color: var(--brand-navy); font-size: clamp(1.7rem, 2.8vw, 2.3rem);">
                What Our Clients Say
            </h2>
            <div class="gradient-divider mt-3"></div>
        </div>

        <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.4s">

            <!-- Tracy -->
            <div class="testimonial-item my-3" style="border-radius:18px;">
                <div class="d-flex align-items-center pt-4 pb-3 px-4 border-bottom">
                    <div class="testimonial-avatar">T</div>
                    <div>
                        <h4 class="mb-1" style="font-size:1rem;">Tracy</h4>
                        <small>United Kingdom</small>
                    </div>
                </div>
                <div class="p-4 quote-body">
                    <div class="quote-mark">"</div>
                    <p class="quote-text mt-1">Ariele guys are absolute stars when it comes to content management. Their
                        expertise and attention to detail have truly elevated our projects, and we couldn't be more
                        grateful!</p>
                </div>
            </div>

            <!-- Favour -->
            <div class="testimonial-item my-3" style="border-radius:18px;">
                <div class="d-flex align-items-center pt-4 pb-3 px-4 border-bottom">
                    <div class="testimonial-avatar"
                        style="background: linear-gradient(135deg, var(--brand-gold), #e8c06a); color: var(--brand-navy);">
                        F</div>
                    <div>
                        <h4 class="mb-1" style="font-size:1rem;">Favour</h4>
                        <small>Nigeria</small>
                    </div>
                </div>
                <div class="p-4 quote-body">
                    <div class="quote-mark">"</div>
                    <p class="quote-text mt-1">I tried out project management with the Ariele team and it was delivered
                        excellently with detailed progress reports. They even took strategic initiatives outside what we
                        planned and helped me spend less than I budgeted. Their agile approach works beautifully.</p>
                </div>
            </div>

            <!-- Peter -->
            <div class="testimonial-item my-3" style="border-radius:18px;">
                <div class="d-flex align-items-center pt-4 pb-3 px-4 border-bottom">
                    <div class="testimonial-avatar">P</div>
                    <div>
                        <h4 class="mb-1" style="font-size:1rem;">Peter</h4>
                        <small>United States</small>
                    </div>
                </div>
                <div class="p-4 quote-body">
                    <div class="quote-mark">"</div>
                    <p class="quote-text mt-1">The agency has done a great job with us so far! I am pleased with the
                        progress on our first project and excited to share more ideas that can strengthen our
                        collaboration even further.</p>
                </div>
            </div>

            <!-- Jacob -->
            <div class="testimonial-item my-3" style="border-radius:18px;">
                <div class="d-flex align-items-center pt-4 pb-3 px-4 border-bottom">
                    <div class="testimonial-avatar"
                        style="background: linear-gradient(135deg, var(--brand-gold), #e8c06a); color: var(--brand-navy);">
                        J</div>
                    <div>
                        <h4 class="mb-1" style="font-size:1rem;">Jacob</h4>
                        <small>United Kingdom</small>
                    </div>
                </div>
                <div class="p-4 quote-body">
                    <div class="quote-mark">"</div>
                    <p class="quote-text mt-1">Overall, the Ariele team has done an excellent job! I'm thoroughly
                        impressed with the quality of work and am excited to see them continue managing our content with
                        the same level of detail and expertise. I surely recommend their services!</p>
                </div>
            </div>

            <!-- Eamonn -->
            <div class="testimonial-item my-3" style="border-radius:18px;">
                <div class="d-flex align-items-center pt-4 pb-3 px-4 border-bottom">
                    <div class="testimonial-avatar">E</div>
                    <div>
                        <h4 class="mb-1" style="font-size:1rem;">Eamonn</h4>
                        <small>Thailand</small>
                    </div>
                </div>
                <div class="p-4 quote-body">
                    <div class="quote-mark">"</div>
                    <p class="quote-text mt-1">Candidly, Ariele agency does great work! Everything is going smoothly,
                        and I've had no issues. I am glad to even be setting up more projects with them. Thanks for the
                        excellent service so far!</p>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ===================== TESTIMONIALS END ===================== -->


<!-- ===================== HOW IT WORKS ===================== -->
<section class="how-section py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row align-items-center g-5">

            <!-- Steps -->
            <div class="col-lg-6">
                <div class="section-badge"
                    style="color: var(--brand-gold); background: rgba(201,168,76,0.12); border-color: rgba(201,168,76,0.3);">
                    Process</div>
                <h2 class="fw-bold text-white mb-5" style="font-size: clamp(1.8rem, 3vw, 2.5rem);">How It Works</h2>

                <div class="d-flex wow fadeInLeft" data-wow-delay="0.1s">
                    <div class="d-flex flex-column align-items-center me-4">
                        <div class="step-circle">1</div>
                        <div class="step-connector"></div>
                    </div>
                    <div>
                        <p class="step-text">Tell us what you need — tasks, outcomes, hours, or a mix</p>
                    </div>
                </div>

                <div class="d-flex wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="d-flex flex-column align-items-center me-4">
                        <div class="step-circle">2</div>
                        <div class="step-connector"></div>
                    </div>
                    <div>
                        <p class="step-text">We assign the right support professional(s)</p>
                    </div>
                </div>

                <div class="d-flex wow fadeInLeft" data-wow-delay="0.3s">
                    <div class="d-flex flex-column align-items-center me-4">
                        <div class="step-circle">3</div>
                        <div class="step-connector"></div>
                    </div>
                    <div>
                        <p class="step-text">Onboarding &amp; workflow alignment</p>
                    </div>
                </div>

                <div class="d-flex wow fadeInLeft" data-wow-delay="0.4s">
                    <div class="d-flex flex-column align-items-center me-4">
                        <div class="step-circle">4</div>
                    </div>
                    <div>
                        <p class="step-text">Ongoing execution, reporting, and optimization</p>
                    </div>
                </div>

                <div class="mt-5 pt-2 wow fadeInUp" data-wow-delay="0.5s">
                    <p class="how-tagline">You focus on growth. We support the execution.</p>
                </div>
            </div>

            <!-- Image -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="how-img-wrap">
                    <img src="img/ariele3.jpg" alt="How Ariele Agency Works">
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ===================== HOW IT WORKS END ===================== -->


<!-- ===================== PRICING ===================== -->
<section class="pricing-section py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <!-- Title -->
        <div class="text-center mb-5">
            <div class="section-badge">Pricing</div>
            <h2 class="fw-bold" style="color: var(--brand-navy); font-size: clamp(1.7rem, 2.8vw, 2.3rem);">
                Subscription Plans <span
                    style="font-size: 1rem; font-weight: 400; color: var(--brand-muted);">(USD)</span>
            </h2>
            <div class="gradient-divider mt-3"></div>
        </div>

        <div class="row g-4 mb-4">

            <!-- Starter -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="pricing-card">
                    <div class="pricing-header">
                        <p class="pricing-label">Starter Support</p>
                        <div class="d-flex align-items-end">
                            <span class="pricing-amount">$499</span>
                            <span class="text-muted ms-2 mb-1" style="font-size:0.9rem;">/ month</span>
                        </div>
                        <p class="pricing-desc">Best for solo founders and small teams who need consistent support.</p>
                    </div>
                    <div class="pricing-body">
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Up to 40 hours/month</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Admin &amp; executive assistance
                        </div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Basic data entry and
                            organization</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Task coordination and follow-ups
                        </div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Email and calendar support</div>
                        <a href="/contact-us" class="btn btn-outline-primary w-100 py-2 mt-2 rounded-pill">Get
                            Started</a>
                    </div>
                </div>
            </div>

            <!-- Growth (Featured) -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                <div class="pricing-card featured">
                    <div class="pricing-header">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="pricing-label mb-0">Growth Support</p>
                            <span class="popular-badge">POPULAR</span>
                        </div>
                        <div class="d-flex align-items-end">
                            <span class="pricing-amount">$999</span>
                            <span class="ms-2 mb-1" style="font-size:0.9rem; color:rgba(255,255,255,0.6);">/
                                month</span>
                        </div>
                        <p class="pricing-desc">For growing businesses that need multi-function support.</p>
                    </div>
                    <div class="pricing-body">
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Up to 80 hours/month</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Admin &amp; operations support
                        </div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Data entry, research, and
                            extraction</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Digital marketing task support
                        </div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Inbox and customer support
                            handling</div>
                        <a href="/contact-us" class="btn btn-gold w-100 py-2 mt-2 rounded-pill">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Scale -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="pricing-card">
                    <div class="pricing-header">
                        <p class="pricing-label">Scale Support</p>
                        <div class="d-flex align-items-end">
                            <span class="pricing-amount">$1,799</span>
                            <span class="text-muted ms-2 mb-1" style="font-size:0.9rem;">/ month</span>
                        </div>
                        <p class="pricing-desc">For companies running multiple workflows or teams.</p>
                    </div>
                    <div class="pricing-body">
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Up to 160 hours/month</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Dedicated support professional
                        </div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Advanced operations &amp;
                            project coordination</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Data management + transcription
                            services</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Digital marketing execution
                            support</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Customer management &amp; ticket
                            handling</div>
                        <div class="pricing-feature"><i class="fa fa-check-circle"></i> Weekly reporting &amp; check-ins
                        </div>
                        <a href="/contact-us" class="btn btn-outline-primary w-100 py-2 mt-2 rounded-pill">Get
                            Started</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Custom Plan -->
        <div class="custom-plan-box wow fadeInUp" data-wow-delay="0.4s">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="fw-bold text-uppercase mb-2"
                        style="letter-spacing:2px; font-size:0.72rem; color:var(--brand-gold);">Custom Support Plan</p>
                    <h4 class="fw-bold text-white mb-2">Built around your exact needs</h4>
                    <p style="color:rgba(255,255,255,0.65); line-height:1.75; margin-bottom:16px;">If you need a
                        combination of services, multiple assistants, higher volume, or role-specific support — we'll
                        design a plan that fits.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <span style="color:rgba(255,255,255,0.8); font-size:0.9rem;"><i class="fa fa-check-circle me-2"
                                style="color:var(--brand-gold);"></i>Choose your services</span>
                        <span style="color:rgba(255,255,255,0.8); font-size:0.9rem;"><i class="fa fa-check-circle me-2"
                                style="color:var(--brand-gold);"></i>Choose your hours</span>
                        <span style="color:rgba(255,255,255,0.8); font-size:0.9rem;"><i class="fa fa-check-circle me-2"
                                style="color:var(--brand-gold);"></i>Choose your structure</span>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="/contact-us" class="btn btn-gold py-3 px-5 fw-bold rounded-pill">
                        Book a Consultation &nbsp;<i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- ===================== PRICING END ===================== -->


<!-- ===================== CTA STRIP ===================== -->
<section class="cta-strip py-5">
    <div class="container py-4 position-relative" style="z-index:2;">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 text-center text-lg-start">
                <h2 class="text-white fw-bold mb-2" style="font-size: clamp(1.6rem, 3vw, 2.4rem);">
                    Ready to take your business to the next level?
                </h2>
                <p class="mb-0" style="color: rgba(255,255,255,0.72); font-size: 1rem;">
                    Join companies already scaling smarter with Ariele Agency.
                </p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <a href="/contact-us" class="btn btn-gold py-3 px-5 fw-bold rounded-pill" style="font-size: 1rem;">
                    Get Started &nbsp;<i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- ===================== CTA STRIP END ===================== -->


<!-- ===================== FOOTER ===================== -->
<x-ui.footer />