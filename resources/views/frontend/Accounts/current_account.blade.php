@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Features')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/currentAccount.css') }}">
@endpush
@section('content')

    <!-- current-account-hero -->
    <section class="current-account-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-10">
                    <h1 class="current-account-title">
                        Current <span>Account</span>
                    </h1>

                    <p class="current-account-desc">
                        Empower your business with seamless banking. Manage daily
                        transactions, payments, and collections with our feature-rich
                        current account designed for professionals, startups, and
                        enterprises.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#" class="btn btn-current-orange">
                            Open Current Account &nbsp; →
                        </a>

                        <a href="#" class="btn btn-current-outline">
                            <i class="bi bi-telephone"></i>
                            &nbsp; Contact Relationship Manager
                        </a>
                    </div>

                    <div class="current-account-features">
                        <div class="current-account-feature">
                            <span class="feature-dot"></span>
                            50K+ Business Accounts
                        </div>
                        <div class="current-account-feature">
                            <span class="feature-dot"></span>
                            RBI Licensed
                        </div>
                        <div class="current-account-feature">
                            <span class="feature-dot gray"></span>
                            256-bit Encryption
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ca-features-section -->
    <section class="ca-features-section">
        <div class="container">
            <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="ca-feature-card">
                        <div class="ca-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h5 class="ca-feature-title">Instant Account Opening</h5>
                        <p class="ca-feature-text">
                            Get your account ready in minutes with minimal documentation
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="ca-feature-card">
                        <div class="ca-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5 class="ca-feature-title">Zero Hidden Charges</h5>
                        <p class="ca-feature-text">
                            Transparent pricing with no surprise fees
                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="ca-feature-card">
                        <div class="ca-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h5 class="ca-feature-title">Secure Internet & Mobile Banking</h5>
                        <p class="ca-feature-text">
                            Bank anytime, anywhere with our secure digital platforms
                        </p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="ca-feature-card">
                        <div class="ca-icon">
                            <i class="bi bi-gear"></i>
                        </div>
                        <h5 class="ca-feature-title">Easy Account Management</h5>
                        <p class="ca-feature-text">
                            Intuitive tools to manage your business finances
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- kf-section -->
     <section class="kf-section">
    <div class="container">

        <!-- Header -->
        <div class="text-center">
            <h2 class="kf-title">
                Key <span>Features</span> & Benefits
            </h2>
            <p class="kf-subtitle">
                Everything your business needs for efficient financial management
            </p>
        </div>

        <!-- Cards -->
        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="kf-card">
                    <div class="kf-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <h5 class="kf-card-title">Unlimited Transactions</h5>
                    <p class="kf-card-text">
                        No limits on daily transactions. Process payments, receipts,
                        and transfers without restrictions.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="kf-card">
                    <div class="kf-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h5 class="kf-card-title">Business Banking Tools</h5>
                    <p class="kf-card-text">
                        Access comprehensive tools including bulk payments, GST
                        invoicing, and business analytics.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="kf-card">
                    <div class="kf-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="kf-card-title">Multi-User Access</h5>
                    <p class="kf-card-text">
                        Add team members with role-based permissions for secure
                        collaborative banking.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="kf-card">
                    <div class="kf-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5 class="kf-card-title">Fast Settlements</h5>
                    <p class="kf-card-text">
                        Instant NEFT, RTGS, and IMPS transfers with real-time
                        confirmation.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="kf-card">
                    <div class="kf-icon">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <h5 class="kf-card-title">Dedicated Account Manager</h5>
                    <p class="kf-card-text">
                        Personal relationship manager for priority support and
                        tailored solutions.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="kf-card">
                    <div class="kf-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="kf-card-title">Advanced Security</h5>
                    <p class="kf-card-text">
                        Bank-grade encryption, two-factor authentication, and
                        fraud monitoring.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- WHO CAN OPEN SECTION -->
 <section class="wc-section">
    <div class="container">

        <!-- Header -->
        <h2 class="wc-title">
            Who Can <span>Open</span> a Current Account?
        </h2>
        <p class="wc-subtitle">
            Our current account is designed for various business entities
        </p>

        <!-- Cards -->
        <div class="row g-4 justify-content-center">

            <div class="col-xl col-lg-4 col-md-6">
                <div class="wc-card">
                    <div class="wc-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h5 class="wc-card-title">Proprietorship</h5>
                    <p class="wc-card-text">
                        Sole proprietors and individual business owners
                    </p>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <div class="wc-card">
                    <div class="wc-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="wc-card-title">Partnership Firm</h5>
                    <p class="wc-card-text">
                        Registered partnership businesses
                    </p>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <div class="wc-card">
                    <div class="wc-icon">
                        <i class="bi bi-buildings"></i>
                    </div>
                    <h5 class="wc-card-title">Private Limited Company</h5>
                    <p class="wc-card-text">
                        Incorporated private companies
                    </p>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <div class="wc-card">
                    <div class="wc-icon">
                        <i class="bi bi-balance-scale"></i>
                    </div>
                    <h5 class="wc-card-title">LLP</h5>
                    <p class="wc-card-text">
                        Limited Liability Partnerships
                    </p>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <div class="wc-card">
                    <div class="wc-icon">
                        <i class="bi bi-rocket"></i>
                    </div>
                    <h5 class="wc-card-title">Startups & Enterprises</h5>
                    <p class="wc-card-text">
                        Emerging and established businesses
                    </p>
                </div>
            </div>

        </div>

        <!-- RBI Badge -->
        <div class="wc-badge">
            <div class="wc-badge-icon">
                <i class="bi bi-patch-check"></i>
            </div>
            <div class="wc-badge-text text-start">
                <h6>RBI Compliant</h6>
                <p>Meets all regulatory requirements</p>
            </div>
        </div>

    </div>
</section>



<!-- REQUIRED DOCUMENTS SECTION -->
<section class="rd-section">
    <div class="container">

        <!-- Header -->
        <h2 class="rd-title">
            Required <span>Documents</span>
        </h2>
        <p class="rd-subtitle">
            Keep these documents ready for a smooth account opening process
        </p>

        <!-- Cards -->
        <div class="row g-4">

            <!-- Business Documents -->
            <div class="col-lg-4 col-md-6">
                <div class="rd-card">
                    <div class="rd-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <h5 class="rd-card-title">Business Documents</h5>
                    <ul class="rd-list">
                        <li><i class="bi bi-check-circle"></i> Business Registration Proof</li>
                        <li><i class="bi bi-check-circle"></i> PAN Card (Business)</li>
                        <li><i class="bi bi-check-circle"></i> GST Certificate</li>
                        <li><i class="bi bi-check-circle"></i> Partnership Deed / MOA & AOA</li>
                        <li><i class="bi bi-check-circle"></i> Board Resolution (for companies)</li>
                    </ul>
                </div>
            </div>

            <!-- Signatory Documents -->
            <div class="col-lg-4 col-md-6">
                <div class="rd-card">
                    <div class="rd-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h5 class="rd-card-title">Signatory Documents</h5>
                    <ul class="rd-list">
                        <li><i class="bi bi-check-circle"></i> Authorized Signatory KYC</li>
                        <li><i class="bi bi-check-circle"></i> Identity Proof (Aadhaar/Passport)</li>
                        <li><i class="bi bi-check-circle"></i> Address Proof</li>
                        <li><i class="bi bi-check-circle"></i> PAN Card (Individual)</li>
                        <li><i class="bi bi-check-circle"></i> Letter of Authorization</li>
                    </ul>
                </div>
            </div>

            <!-- Photographs -->
            <div class="col-lg-4 col-md-6">
                <div class="rd-card">
                    <div class="rd-icon">
                        <i class="bi bi-camera"></i>
                    </div>
                    <h5 class="rd-card-title">Photographs</h5>
                    <ul class="rd-list">
                        <li><i class="bi bi-check-circle"></i> Passport-size photos of all signatories</li>
                        <li><i class="bi bi-check-circle"></i> Office / Business premises photos</li>
                        <li><i class="bi bi-check-circle"></i> Signatory board / nameplate</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CHARGES SECTION -->
<section class="cl-section">
    <div class="container">

        <!-- Header -->
        <h2 class="cl-title">
            Charges & <span>Limits</span>
        </h2>
        <p class="cl-subtitle">
            Transparent pricing with competitive rates
        </p>

        <!-- Table -->
        <div class="cl-table-wrapper">
            <div class="table-responsive">
                <table class="cl-table">
                    <thead>
                        <tr>
                            <th>Particulars</th>
                            <th>Charges/Limits</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Minimum Balance (Metro/Urban)</td>
                            <td class="cl-highlight">₹10,000</td>
                            <td>Average Quarterly Balance</td>
                        </tr>
                        <tr>
                            <td>Minimum Balance (Semi-Urban/Rural)</td>
                            <td class="cl-highlight">₹5,000</td>
                            <td>Average Quarterly Balance</td>
                        </tr>
                        <tr>
                            <td>Non-Maintenance Charges</td>
                            <td class="cl-highlight">₹500 - ₹750</td>
                            <td>Per quarter if balance not maintained</td>
                        </tr>
                        <tr>
                            <td>Cheque Book (25 leaves)</td>
                            <td class="cl-highlight">Free (First 2 books/year)</td>
                            <td>₹3 per leaf thereafter</td>
                        </tr>
                        <tr>
                            <td>Debit Card Annual Fee</td>
                            <td class="cl-highlight">₹250</td>
                            <td>First year free</td>
                        </tr>
                        <tr>
                            <td>NEFT/RTGS (Online)</td>
                            <td class="cl-highlight">Free</td>
                            <td>Unlimited transactions</td>
                        </tr>
                        <tr>
                            <td>IMPS (Per transaction)</td>
                            <td class="cl-highlight">₹5 - ₹15</td>
                            <td>Based on amount</td>
                        </tr>
                        <tr>
                            <td>Cash Deposit (at branch)</td>
                            <td class="cl-highlight">Free up to ₹2 Lakhs/month</td>
                            <td>0.05% beyond limit</td>
                        </tr>
                        <tr>
                            <td>Cash Withdrawal (at branch)</td>
                            <td class="cl-highlight">Free up to ₹1 Lakh/day</td>
                            <td>0.05% beyond limit</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Note -->
        <p class="cl-note">
            * Charges are subject to change. Please contact your relationship manager for the latest rates.
        </p>

    </div>
</section>


<!-- FAQ SECTION -->
 <section class="faq-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Header -->
                <h2 class="faq-title">
                    Frequently Asked <span>Questions</span>
                </h2>
                <p class="faq-subtitle">
                    Find answers to common questions about our Current Account
                </p>

                <!-- Accordion -->
                <div class="accordion faq-accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <span class="faq-q-icon">?</span>
                                What is the minimum balance required for a Current Account?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The minimum balance depends on your location and account type.
                                Metro/Urban branches require ₹10,000, while Semi-Urban/Rural
                                branches require ₹5,000 as average quarterly balance.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <span class="faq-q-icon">?</span>
                                Are there any transaction limits on the Current Account?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                There are no limits on the number of transactions.
                                NEFT and RTGS transactions are unlimited when done online.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <span class="faq-q-icon">?</span>
                                What online banking features are available?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Online banking includes fund transfers, bulk payments,
                                GST invoicing, account analytics, and mobile banking access.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <span class="faq-q-icon">?</span>
                                How secure is the Current Account?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The account uses bank-grade encryption, two-factor authentication,
                                and continuous fraud monitoring to ensure maximum security.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                                <span class="faq-q-icon">?</span>
                                How can I contact customer support?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can contact customer support via phone, email,
                                or by reaching out to your dedicated relationship manager.
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <p class="faq-footer">
                    Still have questions?
                    <a href="#">Contact our support team</a>
                </p>

            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="container">

        <h2 class="cta-title">
            Open Your Current Account <span>Today</span>
        </h2>

        <p class="cta-subtitle">
            Join thousands of businesses who trust us for their banking needs.
            Quick setup, powerful features, exceptional support.
        </p>

        <a href="#" class="cta-btn">
            Open Current Account Now
            <i class="bi bi-arrow-right"></i>
        </a>

        <!-- Features -->
        <div class="cta-features">

            <div class="cta-feature">
                <div class="cta-feature-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <h6>Bank-Grade Security</h6>
                    <p>256-bit encryption</p>
                </div>
            </div>

            <div class="cta-feature">
                <div class="cta-feature-icon">
                    <i class="bi bi-clock"></i>
                </div>
                <div>
                    <h6>Quick Activation</h6>
                    <p>Account ready in 24 hours</p>
                </div>
            </div>

            <div class="cta-feature">
                <div class="cta-feature-icon">
                    <i class="bi bi-patch-check"></i>
                </div>
                <div>
                    <h6>RBI Licensed</h6>
                    <p>Fully regulated</p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection