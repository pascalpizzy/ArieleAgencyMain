<style>
    .logo-image {
        display: block;
        max-width: 85%;
        height: auto;
        max-height: 85px;
    }

    /* ---- Mobile offcanvas drawer ---- */
    .offcanvas-nav {
        width: 280px !important;
        background: #0b1e3d !important;
        /* brand-navy */
    }

    .offcanvas-nav .offcanvas-header {
        border-bottom: 1px solid rgba(201, 168, 76, 0.25);
        padding: 1.2rem 1.5rem;
    }

    .offcanvas-nav .offcanvas-body {
        padding: 1.5rem 1.5rem;
    }

    .offcanvas-nav .nav-link,
    .offcanvas-nav .dropdown-toggle {
        color: rgba(255, 255, 255, 0.85) !important;
        font-size: 1rem;
        font-weight: 500;
        padding: 0.65rem 0 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        display: block;
    }

    .offcanvas-nav .nav-link:hover,
    .offcanvas-nav .dropdown-toggle:hover {
        color: #c9a84c !important;
        /* brand-gold */
    }

    .offcanvas-nav .nav-link.active,
    .offcanvas-nav .dropdown-toggle.active {
        color: #c9a84c !important;
    }

    .offcanvas-nav .dropdown-menu {
        background: rgba(255, 255, 255, 0.06);
        border: none;
        padding-left: 1rem;
        position: static !important;
        transform: none !important;
        box-shadow: none;
    }

    .offcanvas-nav .dropdown-item {
        color: rgba(255, 255, 255, 0.7) !important;
        font-size: 0.9rem;
        padding: 0.45rem 0;
    }

    .offcanvas-nav .dropdown-item:hover {
        color: #c9a84c !important;
        background: none;
    }

    .offcanvas-nav .btn-get-in-touch {
        margin-top: 1.5rem;
        width: 100%;
        background: linear-gradient(135deg, #c9a84c, #e8c06a);
        border: none;
        color: #0b1e3d !important;
        font-weight: 700;
        border-radius: 50px;
        padding: 0.65rem 1.5rem;
    }
</style>

<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">

        <a href="/" class="navbar-brand p-0">
            <img src="{{asset('storage/images/arieleAgencyLogoDark.png')}}" alt="ArieleAgency Logo" class="logo-image">
        </a>

        {{-- Hamburger — triggers offcanvas on mobile --}}
        <button class="navbar-toggler border-0 d-lg-none" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#mobileNavDrawer" aria-controls="mobileNavDrawer" aria-label="Toggle navigation">
            <span class="fa fa-bars"></span>
        </button>

        {{-- Desktop nav (lg+) --}}
        <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="/"
                    class="nav-item nav-link {{ request()->is('/') || request()->is('') ? 'active' : '' }}">Home</a>
                <a href="/about-us" class="nav-item nav-link {{ request()->is('about-us') ? 'active' : '' }}">About</a>
                <a href="/service"
                    class="nav-item nav-link {{ request()->is('service') || request()->is('service/*') ? 'active' : '' }}">Services</a>
                <div class="nav-item dropdown">
                    <a href="/job-opening"
                        class="nav-link dropdown-toggle {{ request()->is('job-opening') || request()->is('Job-opening') ? 'active' : '' }}"
                        data-bs-toggle="dropdown">Job Opening</a>
                    <div class="dropdown-menu m-0">
                        <a href="/Job-opening"
                            class="dropdown-item {{ request()->is('Job-opening') ? 'active' : '' }}">Current Opening</a>
                    </div>
                </div>
                <a href="/portfolio"
                    class="nav-item nav-link {{ request()->is('portfolio') || request()->is('portfolio/*') ? 'active' : '' }}">Portfolio</a>
                <a href="/contact-us"
                    class="nav-item nav-link {{ request()->is('contact-us') ? 'active' : '' }}">Contact</a>
            </div>
            <a href="/contact-us" class="btn btn-primary py-2 px-4 ms-3">Get in Touch</a>
        </div>
    </nav>

    {{-- Mobile side drawer (offcanvas) --}}
    <div class="offcanvas offcanvas-end offcanvas-nav" tabindex="-1" id="mobileNavDrawer"
        aria-labelledby="mobileNavLabel">
        <div class="offcanvas-header">
            <a href="/" class="navbar-brand p-0">
                <img src="{{asset('storage/images/arieleAgencyLogoDark.png')}}" alt="ArieleAgency Logo"
                    style="max-height:55px;">
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="d-flex flex-column">
                <a href="/" class="nav-link {{ request()->is('/') || request()->is('') ? 'active' : '' }}">Home</a>
                <a href="/about-us" class="nav-link {{ request()->is('about-us') ? 'active' : '' }}">About</a>
                <a href="/service"
                    class="nav-link {{ request()->is('service') || request()->is('service/*') ? 'active' : '' }}">Services</a>

                {{-- Job Opening dropdown (accordion-style on mobile) --}}
                <div>
                    <a class="nav-link dropdown-toggle {{ request()->is('job-opening') || request()->is('Job-opening') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#mobileJobDrop" role="button">Job Opening</a>
                    <div class="collapse {{ request()->is('job-opening') || request()->is('Job-opening') ? 'show' : '' }}"
                        id="mobileJobDrop">
                        <div class="dropdown-menu">
                            <a href="/Job-opening" class="dropdown-item">Current Opening</a>
                        </div>
                    </div>
                </div>

                <a href="/portfolio"
                    class="nav-link {{ request()->is('portfolio') || request()->is('portfolio/*') ? 'active' : '' }}">Portfolio</a>
                <a href="/contact-us" class="nav-link {{ request()->is('contact-us') ? 'active' : '' }}">Contact</a>

                <a href="/contact-us" class="btn btn-get-in-touch">Get in Touch</a>
            </nav>
        </div>
    </div>


    <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="w-100" src="{{asset('img/how-to-get-started.jpg')}}" alt="Image">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width: 900px;">
                        <!--<h5 class="text-white text-uppercase mb-3 animated slideInDown">Creative</h5>-->
                        <h1 class="display-1 text-white mb-md-4 animated zoomIn">Reliable Business Support That Helps
                            You Execute, Not Just Delegate.</h1>
                        <a href="/about-us" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft"> Learn
                            more</a>
                        <a href="/contact-us" class="btn btn-outline-light py-md-3 px-md-5 animated slideInRight">Talk
                            to our team</a>
                    </div>
                </div>
            </div>
            <!--<div class="carousel-item">-->
            <!--    <img class="w-100" src="{{asset('img/carousel-2.jpg')}}" alt="Image">-->
            <!--    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">-->
            <!--        <div class="p-3" style="max-width: 900px;">-->
            <!--            <h5 class="text-white text-uppercase mb-3 animated slideInDown">Innovative</h5>-->
            <!--            <h1 class="display-1 text-white mb-md-4 animated zoomIn">Ideas for Startups and Blogs</h1>-->
            <!--            <a href="/about-us" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">About Us</a>-->
            <!--            <a href="/contact-us" class="btn btn-outline-light py-md-3 px-md-5 animated slideInRight">Contact Us</a>-->
            <!--        </div>-->
            <!--    </div>-->
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" style="display:none;" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" style="display:none;" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
</div>