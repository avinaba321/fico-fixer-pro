@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – NRI Accounts')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/nriaccount.css') }}">
@endpush
@section('content')


        <!-- nri-hero-section -->
    <section class="nri-hero-section">
        <div class="container text-center">

            <!-- TRUST BADGE -->
            <span class="trust-badge mb-4">
                <i class="bi bi-stars"></i> Trusted by 2M+ NRIs Worldwide
            </span>

            <!-- TITLE -->
            <h1 class="hero-title">
                NRI Accounts Made <span>Simple</span><br />
                & <span>Secure</span>
            </h1>

            <!-- SUBTITLE -->
            <p class="hero-subtitle">
                Global banking solutions for Non-Resident Indians. Open your NRI account
                in minutes with seamless repatriation, competitive rates, and 24/7 support.
            </p>

            <!-- CTA -->
            <div class="hero-buttons">
                <a href="#" class="btn btn-primary btn-lg">
                    Open NRI Account <i class="bi bi-arrow-right"></i>
                </a>
                <a href="#" class="btn btn-outline-light btn-lg">
                    Talk to an Advisor
                </a>
            </div>

            <!-- FEATURES -->
            <div class="row g-4 mt-5 justify-content-center">

                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon orange">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h6>Up to 7.5%</h6>
                        <p>Interest Rates</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon yellow">
                            <i class="bi bi-credit-card-2-front"></i>
                        </div>
                        <h6>NRE / NRO / FCNR</h6>
                        <p>Account Types</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon blue">
                            <i class="bi bi-globe"></i>
                        </div>
                        <h6>180+ Countries</h6>
                        <p>Global Access</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon green">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h6>100% Secure</h6>
                        <p>RBI Compliant</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- nri-benefits -->
     <section class="nri-benefits-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <span class="top-badge">Why Choose NRI Accounts</span>

      <h2 class="section-title mt-3">
        NRI Account <span>Benefits</span>
      </h2>

      <p class="section-subtitle">
        Discover the advantages of banking with us as a Non-Resident Indian
      </p>
    </div>

    <!-- BENEFITS GRID -->
    <div class="row g-4">

      <div class="col-lg-4 col-md-6">
        <div class="benefit-card">
          <div class="benefit-icon">
            <i class="bi bi-currency-rupee"></i>
          </div>
          <h5>Tax Benefits on NRE</h5>
          <p>Interest earned on NRE accounts is completely tax-free in India</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="benefit-card">
          <div class="benefit-icon">
            <i class="bi bi-arrow-left-right"></i>
          </div>
          <h5>Repatriation of Funds</h5>
          <p>Freely transfer your money back to your country of residence</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="benefit-card">
          <div class="benefit-icon">
            <i class="bi bi-cash-stack"></i>
          </div>
          <h5>Multi-Currency Support</h5>
          <p>Hold deposits in major foreign currencies including USD, GBP, EUR</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="benefit-card">
          <div class="benefit-icon">
            <i class="bi bi-laptop"></i>
          </div>
          <h5>Online Account Management</h5>
          <p>24/7 access to your accounts via mobile app and internet banking</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="benefit-card">
          <div class="benefit-icon">
            <i class="bi bi-credit-card"></i>
          </div>
          <h5>Global Debit Cards</h5>
          <p>International debit cards accepted at millions of locations worldwide</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="benefit-card">
          <div class="benefit-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>Secure & Compliant</h5>
          <p>RBI regulated with bank-grade encryption and security protocols</p>
        </div>
      </div>

    </div>

  </div>
</section>


<!-- Types of NRI Accounts -->
 <section class="nri-types-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <span class="top-badge">Account Types</span>

      <h2 class="section-title mt-3">
        Types of <span>NRI Accounts</span>
      </h2>

      <p class="section-subtitle">
        Choose the right account type based on your source of funds and financial goals
      </p>
    </div>

    <!-- CARDS -->
    <div class="row g-4">

      <!-- NRE -->
      <div class="col-lg-4">
        <div class="account-card featured">
          <span class="popular-badge">Most Popular</span>

          <div class="account-icon orange">
            <i class="bi bi-wallet2"></i>
          </div>

          <h4>NRE Account</h4>
          <small>Non-Resident External Account</small>

          <p class="desc">
            Park your foreign earnings in Indian Rupees with full repatriability
          </p>

          <div class="rate">
            Up to <span>7.25%</span> <small>p.a.</small>
          </div>

          <ul class="feature-list">
            <li><i class="bi bi-check-circle-fill"></i> Tax-free interest in India</li>
            <li><i class="bi bi-check-circle-fill"></i> Freely repatriable principal & interest</li>
            <li><i class="bi bi-check-circle-fill"></i> Joint holding with another NRI/PIO</li>
            <li><i class="bi bi-check-circle-fill"></i> Available as Savings & Fixed Deposit</li>
          </ul>

          <a href="#" class="btn btn-primary w-100">
            Open NRE Account <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>

      <!-- NRO -->
      <div class="col-lg-4">
        <div class="account-card">
          <div class="account-icon yellow">
            <i class="bi bi-building"></i>
          </div>

          <h4>NRO Account</h4>
          <small>Non-Resident Ordinary Account</small>

          <p class="desc">
            Manage your Indian income like rent, dividends, or pension
          </p>

          <div class="rate">
            Up to <span>7.00%</span> <small>p.a.</small>
          </div>

          <ul class="feature-list">
            <li><i class="bi bi-check-circle-fill"></i> Manage Indian source income</li>
            <li><i class="bi bi-check-circle-fill"></i> Repatriation up to $1M per year</li>
            <li><i class="bi bi-check-circle-fill"></i> Joint holding with resident Indians</li>
            <li><i class="bi bi-check-circle-fill"></i> Easy tax payments from India</li>
          </ul>

          <a href="#" class="btn btn-outline-primary w-100">
            Open NRO Account <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>

      <!-- FCNR -->
      <div class="col-lg-4">
        <div class="account-card">
          <div class="account-icon green">
            <i class="bi bi-bank"></i>
          </div>

          <h4>FCNR Deposit</h4>
          <small>Foreign Currency Non-Resident Deposit</small>

          <p class="desc">
            Keep your money in foreign currency and avoid exchange risk
          </p>

          <div class="rate">
            Up to <span>5.50%</span> <small>p.a.</small>
          </div>

          <ul class="feature-list">
            <li><i class="bi bi-check-circle-fill"></i> No exchange rate risk</li>
            <li><i class="bi bi-check-circle-fill"></i> Available in USD, GBP, EUR, JPY, CAD, AUD</li>
            <li><i class="bi bi-check-circle-fill"></i> Fully repatriable</li>
            <li><i class="bi bi-check-circle-fill"></i> Tenure: 1–5 years</li>
          </ul>

          <a href="#" class="btn btn-outline-primary w-100">
            Open FCNR Deposit <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- fd-rates-section -->
 <section class="fd-rates-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <span class="top-badge">Competitive Returns</span>

      <h2 class="section-title mt-3">
        FD <span>Interest Rates</span>
      </h2>

      <p class="section-subtitle">
        Earn attractive returns on your NRI deposits with our competitive interest rates
      </p>
    </div>

    <!-- TABLE CARD -->
    <div class="rates-card">

      <!-- CARD HEADER -->
      <div class="rates-header">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-graph-up-arrow"></i>
          <span>NRI Fixed Deposit Rates</span>
        </div>
        <small>Rates as of Feb 2026</small>
      </div>

      <!-- TABLE -->
      <div class="table-responsive">
        <table class="table rates-table mb-0">
          <thead>
            <tr>
              <th>Tenure</th>
              <th>General Citizens</th>
              <th>Senior Citizens</th>
              <th class="highlight-col">NRE Rates</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>7 - 14 Days</td>
              <td>3.00%</td>
              <td>3.50%</td>
              <td class="highlight-col">2.75%</td>
            </tr>
            <tr>
              <td>15 - 45 Days</td>
              <td>3.50%</td>
              <td>4.00%</td>
              <td class="highlight-col">3.25%</td>
            </tr>
            <tr>
              <td>46 - 90 Days</td>
              <td>4.50%</td>
              <td>5.00%</td>
              <td class="highlight-col">4.25%</td>
            </tr>
            <tr>
              <td>91 - 180 Days</td>
              <td>5.50%</td>
              <td>6.00%</td>
              <td class="highlight-col">5.25%</td>
            </tr>
            <tr>
              <td>181 Days - 1 Year</td>
              <td>6.25%</td>
              <td>6.75%</td>
              <td class="highlight-col">6.00%</td>
            </tr>
            <tr class="best-rate">
              <td>
                1 Year - 2 Years
                <span class="rate-badge">Best Rate</span>
              </td>
              <td>6.75%</td>
              <td>7.25%</td>
              <td class="highlight-col">6.50%</td>
            </tr>
            <tr class="best-rate">
              <td>
                2 Years - 3 Years
                <span class="rate-badge">Best Rate</span>
              </td>
              <td>7.00%</td>
              <td>7.50%</td>
              <td class="highlight-col">6.75%</td>
            </tr>
            <tr>
              <td>3 Years - 5 Years</td>
              <td>6.75%</td>
              <td>7.25%</td>
              <td class="highlight-col">6.50%</td>
            </tr>
            <tr>
              <td>5 Years - 10 Years</td>
              <td>6.50%</td>
              <td>7.00%</td>
              <td class="highlight-col">6.25%</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- FOOT NOTE -->
      <p class="table-note">
        * Senior citizen rates applicable for customers aged 60 years and above.
        Interest rates are subject to change. T&amp;C apply.
      </p>

    </div>
  </div>
</section>

<!-- why-choose-nri -->
 <section class="why-nri-section">
  <div class="container">
    <div class="row align-items-center gy-5">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">
        <span class="top-badge">Why Choose Us</span>

        <h2 class="section-title mt-3">
          Why Choose Our <span>NRI Banking</span>
        </h2>

        <p class="section-subtitle">
          Experience world-class banking services designed specifically for
          Non-Resident Indians with unmatched security, convenience, and returns.
        </p>

        <div class="row g-4 mt-4">

          <div class="col-md-6">
            <div class="feature-item">
              <i class="bi bi-people"></i>
              <div>
                <h6>Trusted by Global NRIs</h6>
                <p>Join 2 million+ NRIs who trust us with their banking needs</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="feature-item">
              <i class="bi bi-headset"></i>
              <div>
                <h6>24×7 International Support</h6>
                <p>Round-the-clock assistance across all time zones</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="feature-item">
              <i class="bi bi-phone"></i>
              <div>
                <h6>100% Online Onboarding</h6>
                <p>Open your account digitally from anywhere in the world</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="feature-item">
              <i class="bi bi-person-badge"></i>
              <div>
                <h6>Dedicated RM</h6>
                <p>Personal relationship manager for premium services</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="feature-item">
              <i class="bi bi-shield-check"></i>
              <div>
                <h6>RBI Compliant</h6>
                <p>Fully regulated by Reserve Bank of India</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="feature-item">
              <i class="bi bi-globe"></i>
              <div>
                <h6>Global Reach</h6>
                <p>Services available in 180+ countries worldwide</p>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- RIGHT STATS CARD -->
      <div class="col-lg-6">
        <div class="stats-card">

          <h4>Join 2M+ Happy Investors</h4>
          <p class="stats-subtitle">
            Trusted by NRIs from over 180 countries
          </p>

          <div class="row g-4 mt-4">

            <div class="col-md-6">
              <div class="stat-box">
                <h3>₹5000Cr+</h3>
                <p>Assets Under Management</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="stat-box">
                <h3>2M+</h3>
                <p>Happy NRI Customers</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="stat-box">
                <h3>8.5%</h3>
                <p>Highest FD Returns</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="stat-box">
                <h3>25+</h3>
                <p>Years of Excellence</p>
              </div>
            </div>

          </div>

          <div class="stats-footer">
            <div>
              <i class="bi bi-shield-check"></i>
              <span>RBI Regulated</span>
            </div>
            <div>
              <i class="bi bi-globe"></i>
              <span>180+ Countries</span>
            </div>
            <div>
              <i class="bi bi-headset"></i>
              <span>24/7 Support</span>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- nri-eligibility-docs -->
 <section class="nri-eligibility-section">
  <div class="container">
    <div class="row g-5">

      <!-- LEFT: WHO CAN INVEST -->
      <div class="col-lg-6">
        <span class="top-badge">Eligibility</span>

        <h2 class="section-title mt-3">
          Who Can <span>Invest</span>
        </h2>

        <p class="section-subtitle">
          Our NRI accounts are available for Indian citizens residing abroad
        </p>

        <div class="info-card">
          <div class="info-item">
            <i class="bi bi-briefcase"></i>
            <div>
              <h6>Working Professionals</h6>
              <p>Employed abroad in any country</p>
            </div>
          </div>

          <div class="info-item">
            <i class="bi bi-building"></i>
            <div>
              <h6>Business Owners</h6>
              <p>Running business outside India</p>
            </div>
          </div>

          <div class="info-item">
            <i class="bi bi-mortarboard"></i>
            <div>
              <h6>Students Overseas</h6>
              <p>Studying abroad for higher education</p>
            </div>
          </div>

          <div class="info-item">
            <i class="bi bi-people"></i>
            <div>
              <h6>PIO / OCI Holders</h6>
              <p>Persons of Indian Origin & OCI cardholders</p>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: REQUIRED DOCUMENTS -->
      <div class="col-lg-6">
        <span class="top-badge">Documentation</span>

        <h2 class="section-title mt-3">
          Required <span>Documents</span>
        </h2>

        <p class="section-subtitle">
          Keep these documents ready for a smooth account opening process
        </p>

        <div class="info-card">
          <div class="info-item">
            <i class="bi bi-book"></i>
            <div>
              <h6>Passport</h6>
              <p>Valid Indian passport</p>
            </div>
          </div>

          <div class="info-item">
            <i class="bi bi-file-earmark-text"></i>
            <div>
              <h6>Visa / Work Permit</h6>
              <p>Valid visa or work permit</p>
            </div>
          </div>

          <div class="info-item">
            <i class="bi bi-geo-alt"></i>
            <div>
              <h6>Overseas Address Proof</h6>
              <p>Utility bill or bank statement</p>
            </div>
          </div>

          <div class="info-item">
            <i class="bi bi-credit-card-2-front"></i>
            <div>
              <h6>PAN Card</h6>
              <p>Indian PAN card (if available)</p>
            </div>
          </div>

          <div class="info-item">
            <i class="bi bi-camera"></i>
            <div>
              <h6>Photograph</h6>
              <p>Recent passport-size photo</p>
            </div>
          </div>

          <div class="note-box">
            <strong>Note:</strong>
            Self-attested copies of all documents are required.
            Original documents may be requested for verification.
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- nri-fd-calculator -->
 <section class="fd-calc-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <span class="top-badge">Plan Your Investment</span>

      <h2 class="section-title mt-3">
        Calculate Your <span>Returns</span>
      </h2>

      <p class="section-subtitle">
        See how much your money can grow with our competitive NRI FD rates
      </p>
    </div>

    <!-- CARD -->
    <div class="calc-card">
      <div class="row g-5 align-items-center">

        <!-- LEFT -->
        <div class="col-lg-6">

          <!-- INVESTMENT -->
          <div class="calc-group">
            <div class="d-flex justify-content-between">
              <label>Investment Amount</label>
              <strong id="amountLabel">₹5,00,000</strong>
            </div>
            <input type="range" id="amount" min="25000" max="10000000" step="25000" value="500000">
            <div class="range-labels">
              <span>₹25,000</span>
              <span>₹1 Crore</span>
            </div>
          </div>

          <!-- TENURE -->
          <div class="calc-group">
            <div class="d-flex justify-content-between">
              <label>Tenure</label>
              <strong id="tenureLabel">24 Months</strong>
            </div>
            <input type="range" id="tenure" min="6" max="120" step="6" value="24">
            <div class="range-labels">
              <span>6 Months</span>
              <span>10 Years</span>
            </div>
          </div>

          <!-- RATE -->
          <div class="calc-group">
            <div class="d-flex justify-content-between">
              <label>Interest Rate</label>
              <strong id="rateLabel">7.25% p.a.</strong>
            </div>
            <input type="range" id="rate" min="5" max="8" step="0.25" value="7.25">
            <div class="range-labels">
              <span>5.00%</span>
              <span>8.00%</span>
            </div>
          </div>

        </div>

        <!-- RIGHT -->
        <div class="col-lg-6">
          <div class="result-card">

            <div class="result-header">
              <i class="bi bi-calculator"></i>
              <h5>Your Returns</h5>
            </div>

            <div class="result-row">
              <span><i class="bi bi-cash"></i> Principal Amount</span>
              <strong id="principal">₹5,00,000</strong>
            </div>

            <div class="result-row">
              <span><i class="bi bi-graph-up"></i> Interest Earned</span>
              <strong class="orange" id="interest">₹77,270</strong>
            </div>

            <div class="maturity-box">
              <span>Maturity Amount</span>
              <strong id="maturity">₹5,77,270</strong>
            </div>

          </div>

          <a href="#" class="cta-btn">
            Open Fixed Deposit Now <i class="bi bi-arrow-right"></i>
          </a>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="nri-faq-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <span class="top-badge">Got Questions?</span>

      <h2 class="section-title mt-3">
        Questions & <span>Answers</span>
      </h2>

      <p class="section-subtitle">
        Find answers to commonly asked questions about NRI banking
      </p>
    </div>

    <!-- FAQ CARD -->
    <div class="faq-card">

      <details class="faq-item">
        <summary>
          <span><i class="bi bi-question-circle"></i> What is an NRI Account?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          An NRI account is a bank account designed for Non-Resident Indians to
          manage income earned in India and abroad.
        </p>
      </details>

      <details class="faq-item" open>
        <summary>
          <span><i class="bi bi-question-circle"></i> Can I open an NRI account online?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          Yes, you can open an NRI account completely online with digital
          documentation and verification.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          <span><i class="bi bi-question-circle"></i> What is the difference between NRE and NRO accounts?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          NRE accounts hold foreign income and are tax-free, while NRO accounts
          manage income earned in India and are taxable.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          <span><i class="bi bi-question-circle"></i> Is my NRI account deposit safe?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          Yes, all NRI deposits are RBI regulated and protected with bank-grade
          security protocols.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          <span><i class="bi bi-question-circle"></i> Can I transfer money from NRE to NRO account?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          Yes, transfers from NRE to NRO accounts are allowed as per RBI
          guidelines.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          <span><i class="bi bi-question-circle"></i> What are the minimum balance requirements?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          Minimum balance requirements vary by account type and will be
          communicated during onboarding.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          <span><i class="bi bi-question-circle"></i> How can I access my account from abroad?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          You can access your account anytime using our mobile app and internet
          banking services worldwide.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          <span><i class="bi bi-question-circle"></i> What happens to my NRI account if I return to India?</span>
          <i class="bi bi-chevron-down arrow"></i>
        </summary>
        <p>
          On returning to India, your NRI account must be converted to a resident
          account as per RBI norms.
        </p>
      </details>

    </div>

    <!-- FOOT CTA -->
    <div class="text-center mt-5">
      <p class="footer-text">Still have questions?</p>
      <a href="#" class="footer-link">
        Talk to a Banking Expert <i class="bi bi-arrow-right"></i>
      </a>
    </div>

  </div>
</section>

<!-- nri-final-cta -->
 <section class="nri-cta-section">
  <div class="container text-center">

    <!-- ICON -->
    <div class="cta-icon">
      <i class="bi bi-stars"></i>
    </div>

    <!-- TITLE -->
    <h2 class="cta-title">
      Start Your NRI Banking<br>
      <span>Journey Today</span>
    </h2>

    <!-- SUBTITLE -->
    <p class="cta-subtitle">
      Join millions of NRIs who trust us with their banking needs.
      Open your account in minutes and enjoy seamless global banking.
    </p>

    <!-- BUTTONS -->
    <div class="cta-buttons">
      <a href="#" class="btn-primary-cta">
        Open NRI Account <i class="bi bi-arrow-right"></i>
      </a>

      <a href="#" class="btn-outline-cta">
        <i class="bi bi-telephone"></i> Speak to an Expert
      </a>
    </div>

    <!-- TRUST POINTS -->
    <div class="cta-points">
      <span><i class="bi bi-check-circle-fill"></i> 100% Online Process</span>
      <span><i class="bi bi-check-circle-fill"></i> No Minimum Balance</span>
      <span><i class="bi bi-check-circle-fill"></i> Instant Activation</span>
    </div>

  </div>
</section>

@endsection
@push('scripts')
    <script src="{{ asset('assets/js/nri-fd-calculator.js') }}"></script>
@endpush