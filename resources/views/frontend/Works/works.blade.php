@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Works')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/work.css') }}">
     <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
@endpush
@section('content')
     <!--=================work breadcrum ==================-->
    <section class="breadcrumb-hero">
        <div class="container text-center">
            <!-- Badge -->
            <span class="pricing-badge mb-4 d-inline-flex align-items-center gap-2">
                Simple Work
            </span>

            <!-- Title -->
            <h1 class="hero-title mt-3 fs-1">
                How <span>FICO Fixer Pro</span><br />
                Works
            </h1>

            <!-- Subtitle -->
            <p class="hero-subtitle mx-auto mt-3">
                Our streamlined process makes credit repair fast, simple, and effective.
                Follow these easy steps to start improving your credit score today.
            </p>

        </div>
    </section>
  <section class="stepper-section">
            <div class="container">

                <!-- Heading -->
                <div class="text-center mb-5">
                    <span class="badge-top">How It Works</span>
                    <h2 class="title">
                        Fix Your Credit in <span>5 Simple Steps</span>
                    </h2>
                    <p class="subtitle">
                        A modern, automated credit repair workflow powered by AI.
                    </p>
                </div>

                <!-- Stepper -->
                <div class="stepper">

                    <!-- Step -->
                    <div class="step">
                        <div class="circle blue"><i class="bi bi-upload"></i></div>
                        <div class="card">
                            <span>01</span>
                            <h5>Upload Credit Report</h5>
                            <p>Upload reports securely from all major credit bureaus.</p>
                        </div>
                    </div>

                    <div class="step">
                        <div class="circle purple"><i class="bi bi-stars"></i></div>
                        <div class="card">
                            <span>02</span>
                            <h5>AI Analysis</h5>
                            <p>AI detects errors, violations, and dispute opportunities.</p>
                        </div>
                    </div>

                    <div class="step">
                        <div class="circle orange"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="card">
                            <span>03</span>
                            <h5>Generate Letters</h5>
                            <p>Automatically create compliant dispute letters.</p>
                        </div>
                    </div>

                    <div class="step">
                        <div class="circle green"><i class="bi bi-envelope"></i></div>
                        <div class="card">
                            <span>04</span>
                            <h5>Send Disputes</h5>
                            <p>Mail instantly or download letters for manual delivery.</p>
                        </div>
                    </div>

                    <div class="step">
                        <div class="circle teal"><i class="bi bi-check-circle"></i></div>
                        <div class="card">
                            <span>05</span>
                            <h5>Track Progress</h5>
                            <p>Monitor responses and automate follow-ups.</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!--============what is expect =================-->
        <section class="expect-section">
            <div class="container">

                <!-- Heading -->
                <div class="text-center mb-5">
                    <span class="badge-top">Timeline</span>
                    <h2 class="title">What to <span>Expect</span></h2>
                    <p class="subtitle">
                        A clear, structured timeline showing what happens at each stage.
                    </p>
                </div>

                <!-- Timeline -->
                <div class="timeline">

                    <!-- Item 1 -->
                    <div class="timeline-item left">
                        <div class="content-box">
                            <span class="day">Day 1</span>
                            <h5>Upload & Analysis</h5>
                            <p>Upload your credit reports and receive an AI-powered analysis.</p>
                        </div>
                        <span class="dot"></span>
                    </div>

                    <!-- Item 2 -->
                    <div class="timeline-item right">
                        <span class="dot"></span>
                        <div class="content-box">
                            <span class="day">Day 2–3</span>
                            <h5>Letter Generation</h5>
                            <p>Customized, legally compliant dispute letters are generated.</p>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="timeline-item left">
                        <div class="content-box">
                            <span class="day">Day 3–5</span>
                            <h5>Disputes Sent</h5>
                            <p>Disputes are mailed to credit bureaus with tracking enabled.</p>
                        </div>
                        <span class="dot"></span>
                    </div>

                    <!-- Item 4 -->
                    <div class="timeline-item right">
                        <span class="dot"></span>
                        <div class="content-box">
                            <span class="day">Day 5–30</span>
                            <h5>Bureau Investigation</h5>
                            <p>Credit bureaus investigate and respond within the legal window.</p>
                        </div>
                    </div>

                    <!-- Item 5 -->
                    <div class="timeline-item left">
                        <div class="content-box">
                            <span class="day">Day 30+</span>
                            <h5>Results & Follow-Up</h5>
                            <p>Results are reviewed and follow-ups are automatically sent.</p>
                        </div>
                        <span class="dot"></span>
                    </div>

                </div>

            </div>
        </section>

        <section class="cta-section">
            <div class="container">
                <div class="cta-box text-center">

                    <h2>Ready to Get Started?</h2>
                    <p>
                        Join thousands who have already improved their credit with
                        FICO Fixer Pro.
                    </p>

                    <a href="#" class="cta-btn">
                        Start Your Free Trial →
                    </a>

                </div>
            </div>
        </section>
@endsection
@push('scripts')
    
@endpush