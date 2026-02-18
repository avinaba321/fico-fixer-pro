@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Features')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/AllAccount.css') }}">
@endpush
@section('content')
<!-- ALL ACCOUNTS BREADCRUMB -->
        <section class="account-breadcrumb">
            <div class="account-overlay"></div>

            <div class="container h-100">
                <div class="row h-100 align-items-end align-items-md-center">

                    <!-- LEFT TITLE -->
                    <div class="col-md-6 text-md-start text-center">
                        <h1 class="account-title">All Accounts</h1>
                    </div>

                    <!-- RIGHT BREADCRUMB -->
                    <div class="col-md-6 text-md-end text-center mt-3 mt-md-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb account-breadcrumb-nav justify-content-md-end justify-content-center">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Services
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    All Accounts
                                </li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </section>

        <!--=============== PREMIUM ACCOUNTS SECTION ==================-->
        <section class="premium-accounts">
            <div class="container">

                <!-- Heading -->
                <div class="text-center mb-5">
                    <h2 class="accounts-title">
                        Let’s Think Of <span>Saving Money</span>
                    </h2>
                    <p class="accounts-subtitle">
                        Convenient banking options for you.
                    </p>
                </div>

                <!-- Cards -->
                <div class="row g-4">

                    <!-- Savings -->
                    <div class="col-lg-4 col-md-6">
                        <div class="account-card">
                            <img src="{{ asset('assets/images/accountimg/account-1.jpg') }}" alt="Savings Account">
                            <div class="account-content">
                                <h5>Savings Account</h5>
                                <p>Open account now and earn upto 8%</p>
                            </div>
                        </div>
                    </div>

                    <!-- Current -->
                    <div class="col-lg-4 col-md-6">
                        <div class="account-card">
                            <img src="{{ asset('assets/images/accountimg/account-2.jpg') }}" alt="Current Account">
                            <div class="account-content">
                                <h5>Current Account</h5>
                                <p>Open account now and earn upto 5%</p>
                            </div>
                        </div>
                    </div>

                    <!-- Fixed Deposit -->
                    <div class="col-lg-4 col-md-6">
                        <div class="account-card">
                            <img src="{{ asset('assets/images/accountimg/account-3.jpg') }}" alt="Fixed Deposit">
                            <div class="account-content">
                                <h5>Fixed Deposit Account</h5>
                                <p>Open account now and earn upto 10%</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- CTA -->
                <div class="text-center mt-5">
                    <a href="#" class="view-all-btn">
                        View All Accounts <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>
        </section>


        <!-- PREMIUM STEPS SECTION -->
        <section class="premium-steps">
            <div class="container">

                <!-- Heading -->
                <div class="text-center mb-5">
                    <h2 class="steps-title">
                        Your Account In <span>Easy Steps</span>
                    </h2>
                    <p class="steps-subtitle">
                        We show our value by serving faithfully.
                    </p>
                </div>

                <!-- Steps -->
                <div class="row g-4">

                    <!-- Step 01 -->
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <span class="step-badge">01</span>
                            <div class="step-icon">
                                <i class="bi bi-chat-dots"></i>
                            </div>
                            <h5>Consult With Experts</h5>
                            <p>
                                Get professional guidance to choose the right account
                                tailored to your financial goals.
                            </p>
                        </div>
                    </div>

                    <!-- Step 02 -->
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <span class="step-badge">02</span>
                            <div class="step-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <h5>Submit Documents</h5>
                            <p>
                                Upload required documents securely with a smooth
                                and hassle-free process.
                            </p>
                        </div>
                    </div>

                    <!-- Step 03 -->
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <span class="step-badge">03</span>
                            <div class="step-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h5>KYC Verification</h5>
                            <p>
                                Fast and reliable identity verification to ensure
                                compliance and security.
                            </p>
                        </div>
                    </div>

                    <!-- Step 04 -->
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <span class="step-badge">04</span>
                            <div class="step-icon">
                                <i class="bi bi-piggy-bank"></i>
                            </div>
                            <h5>Start Saving</h5>
                            <p>
                                Activate your account and begin saving smarter
                                for a secure future.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- PREMIUM FEATURE SECTION -->
        <section class="premium-feature">
            <div class="container-fluid px-0">
                <div class="row g-0 align-items-stretch">

                    <!-- LEFT IMAGE -->
                    <div class="col-lg-6 feature-image">
                        <div class="feature-overlay"></div>
                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-6 feature-content">
                        <span class="feature-tag">Trading & Demat a/c</span>

                        <h2 class="feature-title">
                            Step To Make <br>
                            Your Dreams Possible
                        </h2>

                        <p class="feature-text">
                            The claims of duty or the obligations business it will frequently
                            pleasures repudiated to distinguish nothing.
                        </p>

                        <ul class="feature-list">
                            <li>Explorer of the master-builder</li>
                            <li>On the other hand</li>
                            <li>Perfectly simple & easy</li>
                            <li>Explorer of the master-builder</li>
                            <li>On the other hand</li>
                            <li>Perfectly simple & easy</li>
                        </ul>
                    </div>

                </div>

                <!-- BOTTOM SERVICES -->
                <div class="feature-services">
                    <div class="container">
                        <div class="row text-center g-4">

                            <div class="col-md-4">
                                <div class="service-item">
                                    <i class="bi bi-graph-up"></i>
                                    <h6>Trading & Demat a/c</h6>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="service-item active">
                                    <i class="bi bi-percent"></i>
                                    <h6>Tax Savings a/c</h6>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="service-item">
                                    <i class="bi bi-gem"></i>
                                    <h6>Gold Savings a/c</h6>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- QUESTIONS & ANSWERS SECTION -->
        <section class="qa-section">
            <div class="container">
                <div class="row g-5 align-items-start">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-5">
                        <h2 class="qa-title">Questions & Answers</h2>
                        <p class="qa-subtitle">
                            Find answers to all your queries about our service.
                        </p>

                        <img src="{{ asset('assets/images/accountimg/faqimg.jpg') }}" alt="FAQ" class="img-fluid qa-image">
                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-7">

                        <!-- Search -->
                        <div class="qa-search mb-4">
                            <label class="qa-search-label">Help You to Find</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Related keyword...">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Accordion -->
                        <div class="accordion qa-accordion" id="qaAccordion">

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#qa1">
                                        What is the minimum balance?
                                    </button>
                                </h2>
                                <div id="qa1" class="accordion-collapse collapse show" data-bs-parent="#qaAccordion">
                                    <div class="accordion-body">
                                        Rationally encounter consequences that are extremely painful again
                                        there anyone who loves or pursues desire.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#qa2">
                                        What is the rate of interest?
                                    </button>
                                </h2>
                                <div id="qa2" class="accordion-collapse collapse" data-bs-parent="#qaAccordion">
                                    <div class="accordion-body">
                                        Interest rates vary depending on the account type and tenure selected.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#qa3">
                                        When will I receive my account statement?
                                    </button>
                                </h2>
                                <div id="qa3" class="accordion-collapse collapse" data-bs-parent="#qaAccordion">
                                    <div class="accordion-body">
                                        Account statements are generated monthly and sent to your registered
                                        email address.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#qa4">
                                        Can I use any branch across India?
                                    </button>
                                </h2>
                                <div id="qa4" class="accordion-collapse collapse" data-bs-parent="#qaAccordion">
                                    <div class="accordion-body">
                                        Yes, our services are available across all branches nationwide.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#qa5">
                                        How safe is our net banking account?
                                    </button>
                                </h2>
                                <div id="qa5" class="accordion-collapse collapse" data-bs-parent="#qaAccordion">
                                    <div class="accordion-body">
                                        We use industry-standard encryption and multi-factor authentication
                                        to ensure maximum security.
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Footer -->
                        <p class="qa-footer mt-4">
                            Didn’t get your answer?
                            <a href="#">Contact us</a>
                        </p>

                    </div>
                </div>
            </div>
        </section>

@endsection