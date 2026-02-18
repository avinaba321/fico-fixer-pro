@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Savings Accounts')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/savingsAccount.css') }}">
@endpush
@section('content')

 <!-- ALL ACCOUNTS BREADCRUMB -->
        <section class="account-breadcrumb">
            <div class="account-overlay"></div>

            <div class="container h-100">
                <div class="row h-100 align-items-end align-items-md-center">

                    <!-- LEFT TITLE -->
                    <div class="col-md-6 text-md-start text-center">
                        <h1 class="account-title">Savings Accounts</h1>
                    </div>

                    <!-- RIGHT BREADCRUMB -->
                    <div class="col-md-6 text-md-end text-center mt-3 mt-md-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb account-breadcrumb-nav justify-content-md-end justify-content-center">
                                <li class="breadcrumb-item">
                                    <a href="./../../index.html">Home</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Services
                                </li>
                                <li class="breadcrumb-item active text-white" aria-current="page">
                                    Savings Accounts
                                </li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </section>

        <!-- PREMIUM MONEY SECTION -->
        <section class="premium-money">
            <div class="container">
                <div class="row align-items-center g-5">

                    <!-- LEFT FEATURES GRID -->
                    <div class="col-lg-6">
                        <div class="money-grid">

                            <div class="money-card">
                                <span class="check-icon"><i class="bi bi-check-lg"></i></span>
                                <h6>Instant Account Opening</h6>
                            </div>

                            <div class="money-card">
                                <span class="check-icon"><i class="bi bi-check-lg"></i></span>
                                <h6>Exciting Offers & Discounts</h6>
                            </div>

                            <div class="money-card">
                                <span class="check-icon"><i class="bi bi-check-lg"></i></span>
                                <h6>Secure Internet & Mobile Banking</h6>
                            </div>

                            <div class="money-card">
                                <span class="check-icon"><i class="bi bi-check-lg"></i></span>
                                <h6>Earn Reward Points</h6>
                            </div>

                        </div>
                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-6">
                        <span class="money-tag">Know About</span>
                        <h2 class="money-title text-white">Savings Account</h2>

                        <p class="money-text">
                            Fail in their duty through weakness of will which is the same as saying
                            through shrinking from toil and pain cases are perfectly simple and easy
                            to distinguish.
                        </p>

                        <p class="money-text">
                            The claims of duty or the obligations business it will frequently occur
                            that pleasures be repudiated to distinguish nothing prevents.
                        </p>

                        <a href="#" class="btn money-btn">
                            <i class="bi bi-wallet2"></i>
                            Open An Account
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <!-- SAVINGS GOAL SECTION -->
        <section class="goal-dark-section">
            <div class="container-fluid">
                <div class="row align-items-center g-0">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-6">
                        <div class="goal-dark-content">

                            <span class="goal-badge">Year • 2021</span>

                            <h2 class="goal-dark-title">
                                Reach Your <br>
                                <span>Savings Goal</span> With Us
                            </h2>

                            <div class="goal-metric">
                                <h3>84%</h3>
                                <div>
                                    <strong>Income Statement</strong>
                                    <p>
                                        Long established fact that a reader will be distracted
                                        by readable content.
                                    </p>
                                </div>
                            </div>

                            <a href="#" class="goal-download">
                                Download Report <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>
                    </div>

                    <!-- RIGHT IMAGE -->
                    <div class="col-lg-6">
                        <div class="goal-dark-image"></div>
                    </div>

                </div>

                <!-- BOTTOM NAV -->
                <div class="goal-dark-tabs">
                    <div class="container">
                        <ul class="nav align-items-center gap-4">

                            <li class="nav-item">
                                <a class="nav-link active" href="#">Benefits</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Eligibility</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Documents Required</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Interest & Charges</a>
                            </li>

                            <li class="ms-auto">
                                <a href="#" class="btn btn-outline-light btn-sm px-4">
                                    Customer FAQ’s
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>

            </div>
        </section>

        <section class="benefits-premium">
            <div class="container">

                <!-- SECTION HEADER -->
                <div class="text-center mb-5">
                    <h2 class="benefits-title">
                        Our <span>Savings Account</span> Benefits
                    </h2>
                    <p class="benefits-subtitle">
                        Designed to help businesses and individuals grow securely.
                    </p>
                </div>

                <!-- BENEFITS GRID -->
                <div class="row g-4">

                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">%</div>
                            <h5>Earn Interest up to 7%</h5>
                            <p>Grow your savings faster with competitive interest rates.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">🔔</div>
                            <h5>Free SMS Alerts</h5>
                            <p>Real-time notifications for every important transaction.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">🏷</div>
                            <h5>Locker Discounts</h5>
                            <p>Exclusive discounts on safe-deposit locker facilities.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">💳</div>
                            <h5>International Debit Cards</h5>
                            <p>Use your card globally with enhanced spending controls.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">🛡</div>
                            <h5>Advanced Security</h5>
                            <p>Multi-layer protection to keep your money safe.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">📄</div>
                            <h5>Paperless Banking</h5>
                            <p>Manage everything digitally with zero paperwork.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <section class="eligibility-premium">
            <div class="container">
                <div class="row align-items-center g-5">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-6">
                        <span class="section-tag">Eligibility</span>

                        <h2 class="eligibility-title">
                            Who Can Open a <br>
                            <span>Savings Account</span>
                        </h2>

                        <p class="eligibility-subtitle">
                            Simple and transparent eligibility requirements for opening
                            your savings account.
                        </p>

                        <div class="eligibility-list">

                            <div class="eligibility-item">
                                <span>01</span>
                                <div>
                                    <h6>Nationality</h6>
                                    <p>Indian residents and Non-Resident individuals</p>
                                </div>
                            </div>

                            <div class="eligibility-item">
                                <span>02</span>
                                <div>
                                    <h6>Age Requirement</h6>
                                    <p>Minimum age of 18 years or above</p>
                                </div>
                            </div>

                            <div class="eligibility-item">
                                <span>03</span>
                                <div>
                                    <h6>Valid Identification</h6>
                                    <p>Government-issued ID and address proof required</p>
                                </div>
                            </div>

                            <div class="eligibility-item">
                                <span>04</span>
                                <div>
                                    <h6>Compliance</h6>
                                    <p>KYC verification as per regulatory guidelines</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- RIGHT VISUAL -->
                    <div class="col-lg-6">
                        <div class="eligibility-visual">

                            <img src="{{ asset('assets/images/accountimg/eligibility-img-1.jpg') }}" alt="Eligibility">

                            <div class="eligibility-stat">
                                <h4>20k+</h4>
                                <p>Accounts opened<br>last year</p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="documents-premium">
            <div class="container">

                <!-- SECTION HEADER -->
                <div class="text-center mb-5">
                    <h2 class="documents-title">
                        Savings A/C <span>Required Documents</span>
                    </h2>
                    <p class="documents-subtitle">
                        Essential documentation required for opening a savings account.
                    </p>
                </div>

                <div class="row g-4">

                    <!-- COMMON -->
                    <div class="col-lg-3 col-md-6">
                        <div class="doc-card">
                            <h5>Common Documents</h5>
                            <ul>
                                <li>PAN Card (Mandatory)</li>
                                <li>Duly Filled Application Form</li>
                                <li>Passport Size Photograph</li>
                            </ul>
                        </div>
                    </div>

                    <!-- NON RESIDENT -->
                    <div class="col-lg-3 col-md-6">
                        <div class="doc-card highlight">
                            <h5>For Non-Resident</h5>
                            <ul>
                                <li>Passport</li>
                                <li>Driving License</li>
                                <li>Aadhaar Number</li>
                                <li>Voter Identity Card</li>
                            </ul>
                        </div>
                    </div>

                    <!-- RESIDENT -->
                    <div class="col-lg-3 col-md-6">
                        <div class="doc-card">
                            <h5>For Resident</h5>
                            <ul>
                                <li>Passport</li>
                                <li>Valid Visa</li>
                                <li>Bank Statement (If any)</li>
                                <li>Company Proof</li>
                            </ul>
                        </div>
                    </div>

                    <!-- PHOTO -->
                    <div class="col-lg-3 col-md-6">
                        <div class="doc-card accent">
                            <h5>Photographs</h5>
                            <ul>
                                <li>Color Passport Size Photos</li>
                                <li>Recent & Clear Image</li>
                                <li>White Background</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="interest-premium">
            <div class="container">

                <!-- HEADER -->
                <div class="text-center mb-5">
                    <h2 class="interest-title">
                        Account <span>Interest & Charges</span>
                    </h2>
                    <p class="interest-subtitle">
                        Your money is working smarter for you and your family.
                    </p>
                </div>

                <!-- TABLE WRAPPER -->
                <div class="interest-table-wrapper">

                    <!-- INTEREST RATES -->
                    <div class="interest-row">
                        <div class="interest-label">
                            Account Interest Rates<br>
                            <small>Per Annum</small>
                        </div>

                        <div class="interest-data">
                            <ul>
                                <li>Up to ₹1 Lakh</li>
                                <li>Above ₹1 Lakh to ₹5 Lakh</li>
                                <li>Above ₹5 Lakh to ₹10 Lakh</li>
                                <li>Above ₹10 Lakh</li>
                            </ul>
                        </div>

                        <div class="interest-value">
                            <ul>
                                <li>3.00%</li>
                                <li>5.00%</li>
                                <li>8.25%</li>
                                <li>10.00%</li>
                            </ul>
                        </div>
                    </div>

                    <!-- DEBIT CARD -->
                    <div class="interest-row">
                        <div class="interest-label">Debit Card</div>

                        <div class="interest-data">
                            <ul>
                                <li>Annual Fees</li>
                                <li>Transaction Limit</li>
                                <li>Card Replacement</li>
                            </ul>
                        </div>

                        <div class="interest-value">
                            <ul>
                                <li>Nil</li>
                                <li>₹20 Lakh / Annum</li>
                                <li>₹600 + Taxes</li>
                            </ul>
                        </div>
                    </div>

                    <!-- CREDIT CARD -->
                    <div class="interest-row">
                        <div class="interest-label">Credit Card</div>

                        <div class="interest-data">
                            <ul>
                                <li>Annual Fees</li>
                                <li>Card Replacement</li>
                            </ul>
                        </div>

                        <div class="interest-value">
                            <ul>
                                <li>₹1500</li>
                                <li>₹600 + Taxes</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="faq-premium">
            <div class="container">
                <div class="row g-5 align-items-center">

                    <!-- LEFT IMAGE -->
                    <div class="col-lg-5">
                        <div class="faq-image">
                            <img src="{{ asset('assets/images/accountimg/faqimg.jpg') }}" alt="FAQ">
                        </div>
                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-7">

                        <span class="section-tag">FAQ</span>
                        <h2 class="faq-title">
                            Questions & <span>Answers</span>
                        </h2>
                        <p class="faq-subtitle">
                            Find answers to all your queries about our banking services.
                        </p>

                        <!-- ACCORDION -->
                        <div class="accordion accordion-flush faq-accordion" id="faqAccordion">

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq1">
                                        What is the minimum balance?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        The minimum balance requirement varies by account type and location.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq2">
                                        What is the rate of interest?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        Interest rates depend on account balance slabs and current regulations.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq3">
                                        When will I receive my account statement?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        Monthly statements are delivered digitally and via registered email.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq4">
                                        Can I use any branch across India?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        Yes, our banking services are accessible across all branches nationwide.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq5">
                                        How secure is net banking?
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        We use multi-layer encryption and advanced security protocols.
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- CTA -->
                        <div class="faq-footer">
                            <p>
                                Didn’t find your answer?
                                <a href="#">Contact us</a>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </section>


@endsection