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


    @include('sections.contact')
@endsection
