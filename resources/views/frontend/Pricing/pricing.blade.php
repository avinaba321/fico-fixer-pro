@extends('frontend.layouts.app')
@section('title', 'Fico-Fixer Pro – Pricing')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pricing.css') }}">
@endpush
@section('content')

<!-- PRICING BREADCRUMB SECTION -->
        <section class="pricing-hero d-flex align-items-center text-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <!-- Badge -->
                        <span class="pricing-badge mb-4 d-inline-flex align-items-center gap-2">
                            Simple Pricing
                        </span>

                        <!-- Heading -->
                        <h1 class="pricing-title d-flex gap-2 text-center justify-content-center fs-1">
                            Your <br>
                            <span>Pricing Plan</span>
                        </h1>

                        <!-- Subtitle -->
                        <p class="pricing-subtitle mt-4">
                            Start your credit repair journey today. All plans include a
                            7-day free trial and our 30-day money-back guarantee.
                        </p>

                    </div>
                </div>
            </div>
        </section>

        <!--================== PRICING PLAN ===================-->

        <section class="pricing-section py-5">
            <div class="container">

                <!--  Heading -->
                <div class="text-center mb-5">

                    <h2 class="pricing-title mt-4 fs-2">
                        Choose Your <span>Perfect Plan</span>
                    </h2>

                    <p class="pricing-desc mx-auto">
                        Start your credit repair journey today with our flexible pricing options
                    </p>

                    <!--  Toggle -->
                    <div class="toggle-wrap mt-4">
                        <span class="toggle-label">Monthly</span>

                        <label class="switch">
                            <input type="checkbox" id="billingToggle">
                            <span class="slider"></span>
                        </label>

                        <span class="toggle-label">
                            Yearly <small class="save-tag">Save 20%</small>
                        </span>
                    </div>
                </div>

                <!--  Pricing Cards -->
                <div class="row g-4 justify-content-center">

                    <!-- Starter -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="plan-card">

                            <div class="plan-icon blue">
                                <i class="bi bi-lightning-charge"></i>
                            </div>

                            <h5 class="plan-name">Starter</h5>
                            <p class="plan-sub">
                                Perfect for individuals starting their credit repair journey
                            </p>

                            <div class="price">
                                $<span class="plan-price" data-month="14.97" data-year="143.70">14.97</span>
                                <span class="per">/mo</span>
                            </div>

                            <div class="attack">
                                ⚡ <span class="plan-attack" data-month="2" data-year="24">2</span> Attacks/Month
                            </div>

                            <a href="#" class="btn-plan btn-fill">Start Free Trial</a>

                            <ul class="plan-list">
                                <li> <span class="letters" data-month="2" data-year="24">2</span> Dispute Letters/Month
                                </li>
                                <li> 1 Personal Profile</li>
                                <li> AI-Powered Analysis</li>
                                <li> Metro 2 Compliant Letters</li>
                                <li> Consumer Law Citations</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Family -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="plan-card">

                            <div class="plan-icon orange">
                                <i class="bi bi-people"></i>
                            </div>

                            <h5 class="plan-name">Family</h5>
                            <p class="plan-sub">
                                Help yourself and up to 4 family members
                            </p>

                            <div class="price">
                                $<span class="plan-price" data-month="59.97" data-year="575.70">59.97</span>
                                <span class="per">/mo</span>
                            </div>

                            <div class="attack">
                                ⚡ <span class="plan-attack" data-month="5" data-year="60">5</span> Attacks/Month
                            </div>

                            <a href="#" class="btn-plan btn-fill">Start Free Trial</a>

                            <ul class="plan-list">
                                <li> <span class="letters" data-month="5" data-year="60">5</span> Dispute Letters/Month
                                </li>
                                <li> 5 Profiles (You + 4 Others)</li>
                                <li> AI-Powered Analysis</li>
                                <li> Metro 2 Compliant Letters</li>
                                <li> Consumer Law Citations</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Gold -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="plan-card">

                            <div class="plan-icon yellow">
                                <i class="bi bi-grid-1x2"></i>
                            </div>

                            <div class="mini-badge">Startups & New Agencies</div>

                            <h5 class="plan-name">Gold</h5>
                            <p class="plan-sub">
                                Ideal for startups & new credit repair agencies
                            </p>

                            <div class="price">
                                $<span class="plan-price" data-month="197.97" data-year="1900.00">197.97</span>
                                <span class="per">/mo</span>
                            </div>

                            <div class="attack">
                                ⚡ <span class="plan-attack" data-month="10" data-year="120">10</span> Attacks/Month
                            </div>

                            <a href="#" class="btn-plan btn-fill">Start Free Trial</a>

                            <ul class="plan-list">
                                <li> <span class="letters" data-month="10" data-year="120">10</span> Dispute
                                    Letters/Month</li>
                                <li> 10 Client Profiles</li>
                                <li> AI-Powered Analysis</li>
                                <li> Metro 2 Compliant Letters</li>
                                <li> Consumer Law Citations</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Platinum -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="plan-card highlight">

                            <div class="top-recommended">Recommended</div>

                            <div class="plan-icon purple">
                                <i class="bi bi-gem"></i>
                            </div>

                            <h5 class="plan-name">Platinum</h5>
                            <p class="plan-sub">
                                For established credit repair professionals
                            </p>

                            <div class="price">
                                $<span class="plan-price" data-month="997.97" data-year="9570.00">997.97</span>
                                <span class="per">/mo</span>
                            </div>

                            <div class="attack">
                                ⚡ <span class="plan-attack" data-month="50" data-year="600">50</span> Attacks/Month
                            </div>

                            <a href="#" class="btn-plan btn-outline">Start Free Trial</a>

                            <ul class="plan-list">
                                <li> <span class="letters" data-month="50" data-year="600">50</span> Dispute
                                    Letters/Month</li>
                                <li> 50 Client Profiles</li>
                                <li> AI-Powered Analysis</li>
                                <li> Metro 2 Compliant Letters</li>
                                <li> Consumer Law Citations</li>
                            </ul>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- ENTERPRISE CTA SECTION -->
        <section class="enterprise-section">
            <div class="container">
                <div class="enterprise-card">

                    <div class="row align-items-center">
                        <!-- LEFT CONTENT -->
                        <div class="col-lg-7">
                            <span class="enterprise-badge">Enterprise</span>

                            <h2 class="enterprise-title">
                                Need a Custom Solution?
                            </h2>

                            <p class="enterprise-text">
                                For large credit repair companies with custom needs, we offer tailored
                                enterprise solutions with unlimited profiles, dedicated support,
                                custom integrations, and SLA guarantees.
                            </p>

                            <ul class="enterprise-list">
                                <li>Unlimited client profiles</li>
                                <li>Custom API integrations</li>
                                <li>Dedicated account manager</li>
                                <li>99.9% uptime SLA</li>
                                <li>On-premise deployment option</li>
                            </ul>
                        </div>

                        <!-- RIGHT ACTION -->
                        <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
                            <a href="#" class="btn enterprise-btn">
                                Contact Sales →
                            </a>
                            <p class="enterprise-note mt-3">
                                Usually responds within 24 hours
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- PRICING FAQ SECTION -->
        <section class="pricing-faq">
            <div class="container">

                <!-- Title -->
                <h2 class="faq-title text-center mb-5">
                    Pricing <span>Questions?</span>
                </h2>

                <!-- Accordion -->
                <div class="accordion accordion-flush faq-accordion" id="pricingFaq">

                    <!-- Item 1 -->
                    <div class="accordion-item faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Can I change my plan later?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#pricingFaq">
                            <div class="accordion-body">
                                Yes! You can upgrade or downgrade your plan at any time. Changes take
                                effect at the start of your next billing cycle.
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="accordion-item faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Is there a free trial?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#pricingFaq">
                            <div class="accordion-body">
                                Yes, all plans come with a 7-day free trial. No credit card is required
                                to get started.
                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="accordion-item faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#pricingFaq">
                            <div class="accordion-body">
                                We accept Visa, MasterCard, American Express, PayPal, and ACH bank
                                transfers for annual plans.
                            </div>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="accordion-item faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Can I cancel anytime?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#pricingFaq">
                            <div class="accordion-body">
                                Absolutely. There are no long-term contracts. You can cancel your
                                subscription at any time.
                            </div>
                        </div>
                    </div>

                    <!-- Item 5 -->
                    <div class="accordion-item faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Do you offer refunds?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#pricingFaq">
                            <div class="accordion-body">
                                Yes, we offer a 30-day money-back guarantee on all plans. If you’re not
                                satisfied, just contact us.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

@endsection
@push('scripts')

@endpush