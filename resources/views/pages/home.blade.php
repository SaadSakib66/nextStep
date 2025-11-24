{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Master Your Cross-Border VAT Compliance')

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">

                {{-- LEFT TEXT --}}
                <div class="col-lg-6">
                    <h1 class="hero-title">Master Your<br>
                        <span class="hero-highlight">Cross-Border</span><br>
                        VAT Compliance
                    </h1>

                    <p class="hero-text">
                        Navigate complex international VAT regulations with confidence.
                        Our specialized consultancy helps CFOs and Finance Directors
                        mitigate audit risks, ensure compliance and optimize VAT
                        strategies across multiple jurisdictions.
                    </p>

                    <div class="d-flex flex-wrap hero-buttons">
                        <a href="#contact" class="btn btn-hero-main">
                            Book A Free VAT Consultation
                        </a>
                        <a href="#services" class="btn btn-hero-secondary">
                            Explore Services
                        </a>
                    </div>
                </div>

                {{-- RIGHT IMAGE CARD --}}
                <div class="col-lg-6">
                    <div class="hero-photo-outer">
                        <div class="hero-photo-inner">
                            <img src="{{ asset('images/hero-main.jpg') }}" alt="Consultant working on laptop">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- HIDDEN COSTS SECTION --}}
    <section id="hidden-costs" class="cost-section py-5 py-lg-6">
        <div class="container">

            {{-- Title + Subtitle --}}
            <div class="text-center mb-4 mb-lg-5">
                <h2 class="cost-title">
                    The Hidden Costs of <span>VAT Non-Compliance</span>
                </h2>
                <p class="cost-subtitle mx-auto">
                    CFOs and Finance Directors face mounting pressure to ensure VAT compliance
                    while optimizing cash flow. The risks of getting it wrong have never been higher.
                </p>
            </div>

            {{-- Cards Row --}}
            <div class="row g-4 justify-content-center">

                {{-- Card 1 --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cost-card">
                        <div class="cost-card-icon">
                            <i class="fa-solid fa-file-circle-exclamation"></i>
                        </div>

                        <h5 class="cost-card-title">Audit Exposure</h5>
                        <p class="cost-card-text">
                            Non-compliance with cross-border VAT can trigger costly audits and
                            penalties across multiple jurisdictions.
                        </p>

                        <div class="cost-card-foot">
                            <span class="cost-card-foot-label">Risk Impact:</span>
                            <span>Up to 30% penalties + interest</span>
                        </div>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cost-card">
                        <div class="cost-card-icon">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>

                        <h5 class="cost-card-title">Regulatory Complexity</h5>
                        <p class="cost-card-text">
                            Navigating different VAT rules, rates and registration thresholds
                            across EU and international markets.
                        </p>

                        <div class="cost-card-foot">
                            <span class="cost-card-foot-label">Risk Impact:</span>
                            <span>Operational delays and errors</span>
                        </div>
                    </div>
                </div>

                {{-- Card 3 --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cost-card">
                        <div class="cost-card-icon">
                            <i class="fa-solid fa-sack-dollar"></i>
                        </div>

                        <h5 class="cost-card-title">VAT Overpayment</h5>
                        <p class="cost-card-text">
                            Missing reclaim opportunities and weak optimization strategies
                            lead to unnecessary cash flow impact.
                        </p>

                        <div class="cost-card-foot">
                            <span class="cost-card-foot-label">Risk Impact:</span>
                            <span>Millions in trapped VAT</span>
                        </div>
                    </div>
                </div>

                {{-- Card 4 --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cost-card">
                        <div class="cost-card-icon">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>

                        <h5 class="cost-card-title">Resource Drain</h5>
                        <p class="cost-card-text">
                            Internal teams spending excessive time on VAT compliance instead
                            of strategic finance activities.
                        </p>

                        <div class="cost-card-foot">
                            <span class="cost-card-foot-label">Risk Impact:</span>
                            <span>Reduced productivity</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

{{-- CTA SECTION --}}
    <section class="cta-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="vat-cta-box text-center">
                        <h3 class="vat-cta-title">
                            Don’t Let VAT Compliance Become Your Biggest Risk
                        </h3>
                        <p class="vat-cta-subtitle">
                            Every day of non-compliance increases your exposure.
                            Take control with expert guidance.
                        </p>

                        <a href="#contact" class="btn btn-cta-white">
                            Get Expert Assessment Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- SERVICES / VAT SOLUTIONS SECTION --}}
    <section id="services" class="services-section py-5 py-lg-6">
        <div class="container">

            {{-- Title + Subtitle --}}
            <div class="text-center mb-4 mb-lg-5">
                <h2 class="services-title">
                    Comprehensive <span>VAT Solutions</span>
                </h2>
                <p class="services-subtitle mx-auto">
                    From registration to audit defense, we provide end-to-end VAT consultancy
                    services tailored for complex cross-border operations.
                </p>
            </div>

            <div class="row g-4 justify-content-center">

                {{-- Card 1 --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-badge">Most Popular</div>

                        <div class="service-icon">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>

                        <h5 class="service-card-title">VAT Registration Services</h5>
                        <p class="service-card-text">
                            Complete VAT registration across EU and international
                            jurisdictions with ongoing compliance monitoring.
                        </p>

                        <ul class="service-list">
                            <li><i class="fa-solid fa-check"></i> Multi-jurisdiction registration</li>
                            <li><i class="fa-solid fa-check"></i> Threshold monitoring</li>
                            <li><i class="fa-solid fa-check"></i> Compliance calendar setup</li>
                            <li><i class="fa-solid fa-check"></i> Registration maintenance</li>
                        </ul>

                        <a href="#contact" class="btn btn-service">
                            Learn More
                        </a>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="service-card">

                        <div class="service-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>

                        <h5 class="service-card-title">Strategic VAT Advisory</h5>
                        <p class="service-card-text">
                            Expert guidance on VAT optimization, structuring and risk
                            mitigation for complex cross-border operations.
                        </p>

                        <ul class="service-list">
                            <li><i class="fa-solid fa-check"></i> VAT health checks</li>
                            <li><i class="fa-solid fa-check"></i> Optimization strategies</li>
                            <li><i class="fa-solid fa-check"></i> Risk assessments</li>
                            <li><i class="fa-solid fa-check"></i> Regulatory updates</li>
                        </ul>

                        <a href="#contact" class="btn btn-service">
                            Learn More
                        </a>
                    </div>
                </div>

                {{-- Card 3 --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-badge">Most Popular</div>

                        <div class="service-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <h5 class="service-card-title">VAT Audit Defense</h5>
                        <p class="service-card-text">
                            Professional representation and defense during VAT audits
                            with comprehensive documentation support.
                        </p>

                        <ul class="service-list">
                            <li><i class="fa-solid fa-check"></i> Audit representation</li>
                            <li><i class="fa-solid fa-check"></i> Documentation review</li>
                            <li><i class="fa-solid fa-check"></i> Penalty mitigation</li>
                            <li><i class="fa-solid fa-check"></i> Appeal support</li>
                        </ul>

                        <a href="#contact" class="btn btn-service">
                            Learn More
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- CUSTOM VAT SOLUTION SECTION --}}
    <section class="custom-solution-section">
        <div class="container">
            <div class="custom-solution-box">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8">
                        <h3 class="custom-sol-title">Need a Custom VAT Solution?</h3>
                        <p class="custom-sol-text">
                            Every Business has unique VAT challenges. Our experts design
                            tailored solutions that address your specific cross-border
                            compliance needs.
                        </p>

                        <ul class="custom-sol-list">
                            <li>Bespoke compliance frameworks</li>
                            <li>Industry-specific solutions</li>
                            <li>Ongoing strategic support</li>
                        </ul>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <a href="#contact" class="btn btn-discuss">
                            <i class="fa-solid fa-phone"></i>
                            <span>Discuss Your Needs</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PROFESSIONAL VAT SOLUTIONS HEADING --}}
    <section class="pro-vat-section">
        <div class="container text-center">
            <h2 class="pro-vat-title">
                Professional <span>VAT Solutions</span>
            </h2>
            <p class="pro-vat-subtitle mx-auto">
                Expert guidance for complex cross-border VAT compliance and strategic
                optimization.
            </p>
        </div>
    </section>


    {{-- BOTTOM INFO STRIP --}}
    <section class="bottom-info-section">
        <div class="container">
            <div class="row gy-4 align-items-start">
                {{-- Left: logo + about text --}}
                <div class="col-12 col-md-5 col-lg-5">
                    <div class="bottom-logo-wrap">
                        {{-- এখানে তোমার original logo path দাও --}}
                        <img src="{{ asset('images/logo.png') }}" alt="Next Step Solution">
                    </div>
                    <p class="bottom-about-text">
                        Expert cross-border VAT consultancy services helping CFOs and Finance Directors
                        navigate complex regulations and mitigate compliance risks.
                    </p>
                </div>

                {{-- Middle: Services --}}
                <div class="col-6 col-md-3 col-lg-3">
                    <h5 class="bottom-heading">Services</h5>
                    <ul class="bottom-list">
                        <li>VAT Registration</li>
                        <li>Strategic Advisory</li>
                        <li>Audit Defense</li>
                        <li>Compliance Review</li>
                    </ul>
                </div>

                {{-- Right: Contact --}}
                <div class="col-6 col-md-4 col-lg-4">
                    <h5 class="bottom-heading">Contact</h5>
                    <ul class="bottom-list">
                        <li>+ 11 22 3333 4444</li>
                        <li>yourmail@gmail.com</li>
                        <li>Dhaka</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>




@endsection
