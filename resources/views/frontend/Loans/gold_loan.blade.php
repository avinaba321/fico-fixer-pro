@extends('frontend.layouts.app')
@section('title', 'Fico-Fixer Pro – Gold Loan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/goldLoan.css') }}">
@endpush
@section('content')

 <!-- gold-loan-hero -->
     <section class="gold-loan-hero">
  <div class="container text-center">

    <!-- Heading -->
    <h1>
      Unlock the Value of Your Gold
    </h1>

    <!-- Subtitle -->
    <p class="gold-hero-subtitle">
      Get instant cash against your gold jewellery with the lowest interest rates,
      highest loan-to-value ratio, and secure vault storage.
    </p>

    <!-- Buttons -->
    <div class="gold-hero-actions">
      <a href="#" class="gold-btn-primary">
        Apply for Gold Loan
      </a>
      <a href="#" class="gold-btn-outline">
        Check Gold Value
      </a>
    </div>

    <!-- Stats -->
    <div class="gold-hero-stats">

      <div class="gold-stat-card">
        <div class="gold-stat-icon">
          <i class="bi bi-percent"></i>
        </div>
        <h4>7.50% p.a.</h4>
        <p>Interest Rates</p>
      </div>

      <div class="gold-stat-card">
        <div class="gold-stat-icon">
          <i class="bi bi-currency-rupee"></i>
        </div>
        <h4>Up to ₹1.5 Cr</h4>
        <p>Loan Amount</p>
      </div>

      <div class="gold-stat-card">
        <div class="gold-stat-icon">
          <i class="bi bi-lightning-charge"></i>
        </div>
        <h4>In Minutes</h4>
        <p>Disbursement</p>
      </div>

      <div class="gold-stat-card">
        <div class="gold-stat-icon">
          <i class="bi bi-shield-check"></i>
        </div>
        <h4>Up to 75%</h4>
        <p>LTV Ratio</p>
      </div>

    </div>

  </div>
</section>

<!-- gold-benefits-section -->
 <section class="gold-benefits-section">
  <div class="container">

    <!-- Header -->
    <div class="gold-benefits-header text-center">
      <h2>Gold Loan Benefits</h2>
      <p>The smartest way to leverage your gold assets</p>
    </div>

    <!-- Benefits Grid -->
    <div class="gold-benefits-grid">

      <div class="gold-benefit-card">
        <div class="gold-benefit-icon">
          <i class="bi bi-lightning-charge"></i>
        </div>
        <h3>Instant Disbursement</h3>
        <p>
          Get cash in hand within 15 minutes of gold
          evaluation at our branches.
        </p>
      </div>

      <div class="gold-benefit-card">
        <div class="gold-benefit-icon">
          <i class="bi bi-percent"></i>
        </div>
        <h3>High Loan-to-Value</h3>
        <p>
          Get up to 75% of your gold's current market
          value as loan amount.
        </p>
      </div>

      <div class="gold-benefit-card">
        <div class="gold-benefit-icon">
          <i class="bi bi-lock"></i>
        </div>
        <h3>Safe Vault Storage</h3>
        <p>
          Your gold is stored in insured, high-security
          vaults with 24/7 surveillance.
        </p>
      </div>

      <div class="gold-benefit-card">
        <div class="gold-benefit-icon">
          <i class="bi bi-percent"></i>
        </div>
        <h3>Lowest Interest Rates</h3>
        <p>
          Industry-leading rates starting from just
          7.50% p.a. with no hidden charges.
        </p>
      </div>

      <div class="gold-benefit-card">
        <div class="gold-benefit-icon">
          <i class="bi bi-clock"></i>
        </div>
        <h3>Flexible Tenure</h3>
        <p>
          Choose tenure from 3 months to 36 months.
          Renew or close anytime.
        </p>
      </div>

      <div class="gold-benefit-card">
        <div class="gold-benefit-icon">
          <i class="bi bi-currency-rupee"></i>
        </div>
        <h3>No Prepayment Penalty</h3>
        <p>
          Close your loan anytime without any foreclosure
          or prepayment charges.
        </p>
      </div>

    </div>

  </div>
</section>

<!-- gold-accept-section -->
 <section class="gold-accept-section">
  <div class="container">

    <!-- Header -->
    <div class="gold-accept-header text-center">
      <h2>Gold We Accept</h2>
      <p>Turn any form of gold into instant cash</p>
    </div>

    <!-- Cards -->
    <div class="gold-accept-grid">

      <div class="gold-accept-card">
        <div class="gold-accept-icon">
          <i class="bi bi-gem"></i>
        </div>
        <h3>Gold Jewellery</h3>
        <p>Ornaments, necklaces, bangles, chains, rings</p>
      </div>

      <div class="gold-accept-card">
        <div class="gold-accept-icon">
          <i class="bi bi-coin"></i>
        </div>
        <h3>Gold Coins</h3>
        <p>Bank-issued and certified gold coins</p>
      </div>

      <div class="gold-accept-card">
        <div class="gold-accept-icon">
          <i class="bi bi-award"></i>
        </div>
        <h3>Gold Bars</h3>
        <p>Gold bars and biscuits with purity certificate</p>
      </div>

    </div>

  </div>
</section>

<!-- gold-rate-section -->
 <section class="gold-rate-section">
  <div class="container">

    <!-- Header -->
    <div class="gold-rate-header text-center">
      <h2>Interest Rates & Schemes</h2>
      <p>Choose the repayment scheme that suits you</p>
    </div>

    <!-- Table Wrapper -->
    <div class="gold-rate-table-wrap">

      <table class="gold-rate-table">
        <thead>
          <tr>
            <th>Loan Category</th>
            <th>Interest Rate</th>
            <th>Processing Fee</th>
            <th>Tenure</th>
          </tr>
        </thead>

        <tbody>
          <tr class="highlight-row">
            <td>
              Regular Gold Loan
              <span class="badge badge-orange">Lowest Rate</span>
            </td>
            <td class="rate-highlight">7.50% - 9.00%</td>
            <td>0.25%</td>
            <td>3-24 months</td>
          </tr>

          <tr>
            <td>
              Overdraft on Gold
              <span class="badge badge-outline">Flexible</span>
            </td>
            <td>8.50% - 10.00%</td>
            <td>0.50%</td>
            <td>12-36 months</td>
          </tr>

          <tr>
            <td>Bullet Repayment</td>
            <td>9.00% - 10.50%</td>
            <td>0.50%</td>
            <td>3-12 months</td>
          </tr>

          <tr>
            <td>EMI Gold Loan</td>
            <td>8.00% - 9.50%</td>
            <td>0.50%</td>
            <td>6-36 months</td>
          </tr>
        </tbody>
      </table>

    </div>

    <!-- Note -->
    <p class="gold-rate-note">
      * Interest rates are subject to change. Final rates depend on credit profile and loan amount.
    </p>

  </div>
</section>

<!-- gold-eligibility-section" -->
 <section class="gold-eligibility-section">
  <div class="container">

    <!-- Heading -->
    <div class="eligibility-header text-center">
      <h2>Eligibility Criteria</h2>
      <p>Simple requirements for quick gold loan</p>
    </div>

    <!-- Cards -->
    <div class="row g-4 justify-content-center">

      <!-- Basic Eligibility -->
      <div class="col-lg-5">
        <div class="eligibility-card">
          <div class="card-title">
            <span class="icon-box">
              <i class="bi bi-person"></i>
            </span>
            <h4>Basic Eligibility</h4>
          </div>

          <ul class="eligibility-list">
            <li><i class="bi bi-check-circle-fill"></i> Indian resident</li>
            <li><i class="bi bi-check-circle-fill"></i> Age: 18-70 years</li>
            <li><i class="bi bi-check-circle-fill"></i> Own gold jewellery/coins/bars</li>
            <li><i class="bi bi-check-circle-fill"></i> Gold purity: 18-24 karat</li>
            <li><i class="bi bi-check-circle-fill"></i> No credit score requirement</li>
          </ul>
        </div>
      </div>

      <!-- Gold Requirements -->
      <div class="col-lg-5">
        <div class="eligibility-card">
          <div class="card-title">
            <span class="icon-box">
              <i class="bi bi-gem"></i>
            </span>
            <h4>Gold Requirements</h4>
          </div>

          <ul class="eligibility-list">
            <li><i class="bi bi-check-circle-fill"></i> Minimum gold: 10 grams</li>
            <li><i class="bi bi-check-circle-fill"></i> Hallmarked gold preferred</li>
            <li><i class="bi bi-check-circle-fill"></i> Clear ownership documentation</li>
            <li><i class="bi bi-check-circle-fill"></i> Gold should be free from encumbrance</li>
            <li><i class="bi bi-check-circle-fill"></i> Ornaments in good condition</li>
          </ul>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- gold-documents-section -->
 <section class="gold-documents-section">
  <div class="container">

    <!-- Header -->
    <div class="documents-header text-center">
      <h2>Documents Required</h2>
      <p>Minimal paperwork for instant disbursement</p>
    </div>

    <!-- Cards -->
    <div class="row g-4 justify-content-center">

      <!-- Identity Proof -->
      <div class="col-lg-4 col-md-6">
        <div class="document-card">
          <div class="doc-title">
            <span class="doc-icon">
              <i class="bi bi-person"></i>
            </span>
            <h4>Identity Proof</h4>
          </div>

          <ul class="doc-list">
            <li><i class="bi bi-file-earmark-text"></i> Aadhaar Card</li>
            <li><i class="bi bi-file-earmark-text"></i> PAN Card (for loans above ₹2 Lakhs)</li>
            <li><i class="bi bi-file-earmark-text"></i> Voter ID / Passport</li>
          </ul>
        </div>
      </div>

      <!-- Address Proof -->
      <div class="col-lg-4 col-md-6">
        <div class="document-card">
          <div class="doc-title">
            <span class="doc-icon">
              <i class="bi bi-geo-alt"></i>
            </span>
            <h4>Address Proof</h4>
          </div>

          <ul class="doc-list">
            <li><i class="bi bi-file-earmark-text"></i> Aadhaar Card</li>
            <li><i class="bi bi-file-earmark-text"></i> Utility bills (Electricity/Gas)</li>
            <li><i class="bi bi-file-earmark-text"></i> Rent agreement</li>
            <li><i class="bi bi-file-earmark-text"></i> Passport</li>
          </ul>
        </div>
      </div>

      <!-- Gold Documents -->
      <div class="col-lg-4 col-md-6">
        <div class="document-card">
          <div class="doc-title">
            <span class="doc-icon">
              <i class="bi bi-gem"></i>
            </span>
            <h4>Gold Documents (if available)</h4>
          </div>

          <ul class="doc-list">
            <li><i class="bi bi-file-earmark-text"></i> Purchase invoice/receipt</li>
            <li><i class="bi bi-file-earmark-text"></i> Hallmark certificate</li>
            <li><i class="bi bi-file-earmark-text"></i> Previous valuation certificate</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- gold-faq-section" -->
 <section class="gold-faq-section">
  <div class="container">

    <!-- Header -->
    <div class="faq-header text-center">
      <span class="faq-badge">
        <i class="bi bi-question-circle"></i> FAQs
      </span>
      <h2>Frequently Asked Questions</h2>
      <p>Get answers to common questions about gold loans</p>
    </div>

    <!-- FAQ Box -->
    <div class="faq-box">

      <!-- Item -->
      <details class="faq-item">
        <summary>
          How is my gold valued for the loan?
          <i class="bi bi-chevron-down"></i>
        </summary>
        <p>
          Your gold is evaluated based on purity (karat), weight, and the
          prevailing market gold rate using standardized testing methods.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          Is my gold safe with you?
          <i class="bi bi-chevron-down"></i>
        </summary>
        <p>
          Yes. Your gold is stored in insured, high-security vaults with
          24/7 surveillance and strict access controls.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          Can I get my gold back anytime?
          <i class="bi bi-chevron-down"></i>
        </summary>
        <p>
          Absolutely. You can repay the loan anytime and retrieve your gold
          with no prepayment or foreclosure charges.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          What happens if I can't repay on time?
          <i class="bi bi-chevron-down"></i>
        </summary>
        <p>
          We provide reminders and flexible repayment options. If repayment
          is delayed beyond the tenure, applicable penalties may apply.
        </p>
      </details>

      <details class="faq-item">
        <summary>
          Do you accept gold with stones?
          <i class="bi bi-chevron-down"></i>
        </summary>
        <p>
          Yes, gold jewellery with stones is accepted. However, only the gold
          weight is considered for valuation.
        </p>
      </details>

    </div>
  </div>
</section>

<!-- gold-loan-cta -->
 <section class="gold-loan-cta">
  <div class="cta-box">

    <span class="cta-badge">
      <i class="bi bi-stars"></i> Get Started Today
    </span>

    <h2>Get Instant Gold Loan Today</h2>

    <p>
      Visit your nearest branch or apply online. Get cash in minutes with
      complete gold safety.
    </p>

    <div class="cta-actions">
      <a href="#" class="btn-primary">
        Apply Now <i class="bi bi-arrow-right"></i>
      </a>

      <a href="#" class="btn-outline">
        Find Nearest Branch
      </a>
    </div>

  </div>
</section>


@endsection
@push('scripts')
    
@endpush