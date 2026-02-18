@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Features')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/salaryaccount.css') }}">
@endpush
@section('content')

<!-- salary-hero -->
<section class="salary-hero">
    <div class="container">
        <div class="row align-items-center gy-5">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6">
                <span class="badge premium-badge mb-3">Premium Salary Account</span>

                <h1 class="hero-title">
                    Salary Account That <br>
                    <span>Works Smarter</span> for You
                </h1>

                <p class="hero-subtitle">
                    Zero balance • Global access • Smart benefits for modern professionals
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="#" class="btn btn-primary btn-lg">Open Salary Account</a>
                    <a href="#" class="btn btn-outline-light btn-lg">Compare Benefits</a>
                </div>

                <div class="trust-text mt-4">
                    <span class="count">500K+</span> professionals trust us
                </div>
            </div>

            <!-- RIGHT CARDS -->
            <div class="col-lg-6">
                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="info-card">
                            <div class="icon-box">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <h5>Zero Balance</h5>
                            <p>Requirement</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-card">
                            <div class="icon-box">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <h5>Up to 7%</h5>
                            <p>Interest Rate</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-card">
                            <div class="icon-box">
                                <i class="bi bi-globe"></i>
                            </div>
                            <h5>Free</h5>
                            <p>International Transfers</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-card">
                            <div class="icon-box">
                                <i class="bi bi-credit-card-2-front"></i>
                            </div>
                            <h5>Global</h5>
                            <p>Debit Card</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


  <!-- salary-benefits -->
<section class="salary-benefits">
    <div class="container">

        <!-- SECTION HEADER -->
        <div class="text-center mb-5">
            <h2 class="section-title">
                Salary Account <span>Benefits</span>
            </h2>
            <p class="section-subtitle">
                Everything you need for modern salary management, all in one premium account.
            </p>
        </div>

        <!-- BENEFITS GRID -->
        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h5>Zero Balance Salary Account</h5>
                    <p>No minimum balance requirements, ever</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5>Monthly Salary Credits</h5>
                    <p>Automatic salary deposits with instant notifications</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-credit-card-2-front"></i>
                    </div>
                    <h5>Free Debit / Payroll Card</h5>
                    <p>Premium card with worldwide acceptance</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h5>Global ATM Access</h5>
                    <p>Free withdrawals at 2M+ ATMs worldwide</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5>Instant Account Opening</h5>
                    <p>Open your account in under 5 minutes</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>100% Digital & Secure</h5>
                    <p>Bank-grade security with 24/7 monitoring</p>
                </div>
            </div>

        </div>
    </div>
</section>


    <!-- interest-section -->
    <section class="interest-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <h2 class="section-title">
        Interest Rates & <span>Perks</span>
      </h2>
      <p class="section-subtitle">
        Earn competitive interest rates on your salary balance with tiered rewards.
      </p>
    </div>

    <!-- TABLE -->
    <div class="interest-table-wrapper">
      <table class="table interest-table mb-0">
        <thead>
          <tr>
            <th>Balance Slab</th>
            <th>Interest Rate</th>
            <th>Credit Frequency</th>
            <th>Rewards</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>$0 - $5,000</td>
            <td><strong>3.5%</strong> <span class="muted">p.a.</span></td>
            <td>Monthly</td>
            <td><span class="check">✔</span> Basic Cashback</td>
          </tr>

          <tr>
            <td>$5,001 - $25,000</td>
            <td><strong>5.0%</strong> <span class="muted">p.a.</span></td>
            <td>Monthly</td>
            <td><span class="check">✔</span> Premium Rewards</td>
          </tr>

          <tr class="highlight-row">
            <td>
              <span class="star">★</span>
              $25,001 - $100,000
            </td>
            <td>
              <strong class="highlight-rate">6.5%</strong>
              <span class="muted">p.a.</span>
            </td>
            <td>Monthly</td>
            <td><span class="check">✔</span> Elite Perks + Lounge</td>
          </tr>

          <tr>
            <td>$100,001+</td>
            <td><strong>7.0%</strong> <span class="muted">p.a.</span></td>
            <td>Quarterly Bonus</td>
            <td><span class="check">✔</span> VIP Concierge</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- FOOT NOTE -->
    <p class="note text-center mt-4">
      * Interest rates are subject to change. Terms and conditions apply.
    </p>

  </div>
</section>

<!-- why-choose-section -->
<section class="why-choose-section">
  <div class="container">
    <div class="row align-items-center gy-5">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">
        <h2 class="section-title">
          Why Choose <span>Our Salary Account</span>
        </h2>

        <p class="section-subtitle">
          Built for modern professionals who demand more from their banking.
        </p>

        <ul class="benefit-list mt-4">
          <li>
            <span class="check-icon">
              <i class="bi bi-check-lg"></i>
            </span>
            No hidden charges
          </li>
          <li>
            <span class="check-icon">
              <i class="bi bi-cash-stack"></i>
            </span>
            Salary advance facility
          </li>
          <li>
            <span class="check-icon">
              <i class="bi bi-gift"></i>
            </span>
            Cashback & lifestyle rewards
          </li>
          <li>
            <span class="check-icon">
              <i class="bi bi-phone"></i>
            </span>
            Mobile & internet banking
          </li>
          <li>
            <span class="check-icon">
              <i class="bi bi-building"></i>
            </span>
            Payroll support for employers
          </li>
        </ul>
      </div>

      <!-- RIGHT STATS CARD -->
      <div class="col-lg-6">
        <div class="stats-card">
          <div class="row g-4">

            <div class="col-md-6">
              <div class="stat-box">
                <div class="stat-icon">
                  <i class="bi bi-people"></i>
                </div>
                <h3>500K+</h3>
                <p>Salary Account Holders</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="stat-box">
                <div class="stat-icon">
                  <i class="bi bi-globe"></i>
                </div>
                <h3>20+</h3>
                <p>Countries Supported</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="stat-box">
                <div class="stat-icon">
                  <i class="bi bi-speedometer2"></i>
                </div>
                <h3>99.9%</h3>
                <p>Uptime Banking</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="stat-box">
                <div class="stat-icon">
                  <i class="bi bi-building-check"></i>
                </div>
                <h3>1000+</h3>
                <p>Trusted Employers</p>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- who-open-section -->
<section class="who-open-section">
 

    <!-- HEADER -->
    <div class="text-center mb-5">
      <h2 class="section-title">
        Who Can <span>Open This Account</span>
      </h2>
      <p class="section-subtitle">
        Our salary account is designed for working professionals across all sectors.
      </p>
    </div>

    <!-- CARDS -->
    <div class="row g-4 justify-content-center">

      <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="open-card">
          <div class="open-icon">
            <i class="bi bi-briefcase"></i>
          </div>
          <h5>Salaried Professionals</h5>
          <p>Full-time employees in any industry</p>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="open-card">
          <div class="open-icon">
            <i class="bi bi-laptop"></i>
          </div>
          <h5>Remote Employees</h5>
          <p>Work from anywhere, bank anywhere</p>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="open-card">
          <div class="open-icon">
            <i class="bi bi-buildings"></i>
          </div>
          <h5>MNC Employees</h5>
          <p>Multinational corporation workers</p>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="open-card">
          <div class="open-icon">
            <i class="bi bi-bank"></i>
          </div>
          <h5>Government Employees</h5>
          <p>Public sector professionals</p>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="open-card">
          <div class="open-icon">
            <i class="bi bi-rocket-takeoff"></i>
          </div>
          <h5>Startup Professionals</h5>
          <p>Innovation-driven team members</p>
        </div>
      </div>


  </div>
</section>


<!-- documents-section -->
 <section class="documents-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <h2 class="section-title">
        Required <span>Documents</span>
      </h2>
      <p class="section-subtitle">
        Simple documentation for a hassle-free account opening experience.
      </p>
    </div>

    <!-- DOCUMENT CARD -->
    <div class="documents-card">

      <div class="document-row">
        <div class="doc-left">
          <div class="doc-icon">🪪</div>
          <div>
            <h6>Passport / National ID</h6>
            <p>Valid government-issued photo ID</p>
          </div>
        </div>
        <span class="doc-badge">Required</span>
      </div>

      <div class="document-row">
        <div class="doc-left">
          <div class="doc-icon">💼</div>
          <div>
            <h6>Employment Letter</h6>
            <p>Current employment verification</p>
          </div>
        </div>
        <span class="doc-badge">Required</span>
      </div>

      <div class="document-row">
        <div class="doc-left">
          <div class="doc-icon">💰</div>
          <div>
            <h6>Salary Slip</h6>
            <p>Last 3 months payslips</p>
          </div>
        </div>
        <span class="doc-badge">Required</span>
      </div>

      <div class="document-row">
        <div class="doc-left">
          <div class="doc-icon">📍</div>
          <div>
            <h6>Address Proof</h6>
            <p>Utility bill or bank statement</p>
          </div>
        </div>
        <span class="doc-badge">Required</span>
      </div>

      <div class="document-row border-0">
        <div class="doc-left">
          <div class="doc-icon">🧾</div>
          <div>
            <h6>Tax ID</h6>
            <p>If applicable in your region</p>
          </div>
        </div>
        <span class="doc-badge">Required</span>
      </div>

      <p class="doc-note">
        All documents can be uploaded digitally during the application process.
      </p>

    </div>
  </div>
</section>

<!-- salary-calculator-section -->
<section class="salary-calculator-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <h2 class="section-title">Salary <span>Calculator</span></h2>
      <p class="section-subtitle">
        See how much you can save and earn with our premium salary account.
      </p>
    </div>

    <!-- CARD -->
    <div class="calculator-card">
      <div class="row g-4 align-items-center">

        <!-- LEFT -->
        <div class="col-lg-6">
          <label class="label">Monthly Salary</label>
          <input type="number" id="salaryInput" class="salary-input" value="1000">

          <div class="range-wrap">
            <span>$1,000</span>
            <input type="range" id="salaryRange" min="1000" max="200000" value="1000">
            <span>$200,000</span>
          </div>

          <div class="info-box">
            Based on your salary, you qualify for
            <strong><span id="interestRate">3.5%</span> p.a.</strong> interest rate
          </div>
        </div>

        <!-- RIGHT -->
        <div class="col-lg-6">
          <div class="row g-3">

            <div class="col-md-6">
              <div class="result-box">
                <div class="icon"><i class="bi bi-wallet2"></i></div>
                <p>Expected Savings</p>
                <h4>$<span id="monthlySavings">200</span><small>/mo</small></h4>
              </div>
            </div>

            <div class="col-md-6">
              <div class="result-box">
                <div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
                <p>Interest Earned</p>
                <h4>$<span id="interestEarned">42</span><small>/yr</small></h4>
              </div>
            </div>

            <div class="col-md-6">
              <div class="result-box">
                <div class="icon"><i class="bi bi-gift"></i></div>
                <p>Annual Benefits</p>
                <h4>$<span id="annualBenefits">60</span><small>/yr</small></h4>
              </div>
            </div>

            <div class="col-md-6">
              <div class="result-box highlight">
                <div class="icon"><i class="bi bi-calculator"></i></div>
                <p>Total Annual Value</p>
                <h4>$<span id="totalValue">2494</span></h4>
              </div>
            </div>

          </div>

          <button class="calc-btn" onclick="calculate()">
            Calculate My Benefits
          </button>
        </div>

      </div>
    </div>

  </div>
</section>

<!-- faq-section -->
 <section class="faq-section">
  <div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">
      <h2 class="section-title">
        Frequently Asked <span>Questions</span>
      </h2>
      <p class="section-subtitle">
        Everything you need to know about our salary account.
      </p>
    </div>

    <!-- FAQ CARD -->
    <div class="faq-card">
      <div class="accordion" id="faqAccordion">

        <!-- ITEM 1 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq1">
              Is there any minimum balance requirement?
              <i class="bi bi-chevron-down icon"></i>
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              No, this is a zero-balance salary account with no minimum balance requirement.
            </div>
          </div>
        </div>

        <!-- ITEM 2 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
              How fast is account activation?
              <i class="bi bi-chevron-down icon"></i>
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Account activation is instant once your documents are verified, usually within minutes.
            </div>
          </div>
        </div>

        <!-- ITEM 3 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
              Is international usage supported?
              <i class="bi bi-chevron-down icon"></i>
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes, international transactions and global ATM usage are fully supported.
            </div>
          </div>
        </div>

        <!-- ITEM 4 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
              Are salary advances available?
              <i class="bi bi-chevron-down icon"></i>
            </button>
          </h2>
          <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes, eligible customers can access salary advance facilities based on account history.
            </div>
          </div>
        </div>

        <!-- ITEM 5 -->
        <div class="accordion-item border-0">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
              How secure is the account?
              <i class="bi bi-chevron-down icon"></i>
            </button>
          </h2>
          <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              The account is protected with bank-grade security, encryption, and 24/7 monitoring.
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>

@endsection
@push('scripts')
    <script src="{{ asset('assets/js/salary-calculator.js') }}"></script>
@endpush