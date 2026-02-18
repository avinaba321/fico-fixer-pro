@extends('frontend.layouts.app')
@section('title', 'Fico-Fixer Pro – Home Loan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/homeloan.css') }}">
@endpush
@section('content')

 <!-- home-loan-hero -->
    <section class="home-loan-hero">
        <div class="container text-center ">

            <!-- HEADING -->
            <h1 class="hero-title">
                Turn Your Dream Home Into<br>
                <span>Reality</span>
            </h1>

            <!-- SUBTITLE -->
            <p class="hero-subtitle">
                Affordable home loans with competitive interest rates, flexible tenure up to 30 years,
                and quick approval. Make your dream home a reality today.
            </p>

            <!-- CTA BUTTONS -->
            <div class="hero-buttons">
                <a href="#" class="btn-primary-hero" data-bs-toggle="modal" data-bs-target="#homeLoanModal">Apply for
                    Home Loan</a>
                <a href="#" class="btn-outline-hero">Check Eligibility</a>
            </div>

            <!-- STATS -->
            <div class="hero-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-percent"></i>
                    </div>
                    <h4>8.50% p.a.</h4>
                    <p>Interest Rates</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                    <h4>Up to ₹5 Cr</h4>
                    <p>Loan Amount</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h4>30 Years</h4>
                    <p>Max Tenure</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h4>24 Hours</h4>
                    <p>Approval Time</p>
                </div>
            </div>

        </div>
    </section>

    <!-- home-loan-benefits -->
    <section class="home-loan-benefits">
        <div class="container">

            <!-- Heading -->
            <div class="benefits-header text-center">
                <h2>Home Loan Benefits</h2>
                <p>Discover why thousands of customers choose us for their home financing needs</p>
            </div>

            <!-- Benefits Grid -->
            <div class="benefits-grid">

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-percent"></i>
                    </div>
                    <h4>Lowest Interest Rates</h4>
                    <p>
                        Enjoy competitive interest rates starting from 8.50% p.a. with flexible repayment options.
                    </p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-calendar"></i>
                    </div>
                    <h4>Long Repayment Tenure</h4>
                    <p>
                        Spread your payments over up to 30 years for comfortable monthly EMIs.
                    </p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <h4>Balance Transfer Facility</h4>
                    <p>
                        Transfer your existing home loan to us and save more with lower rates.
                    </p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h4>Tax Benefits</h4>
                    <p>
                        Avail tax deductions under Section 80C and 24(b) on principal and interest.
                    </p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <h4>Minimal Documentation</h4>
                    <p>
                        Simple and quick documentation process with doorstep service.
                    </p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h4>Quick Disbursement</h4>
                    <p>
                        Fast processing and disbursement within 7 working days of approval.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- home-loan-types -->
    <section class="home-loan-types">
        <div class="container">

            <!-- Header -->
            <div class="loan-types-header text-center">
                <h2>Types of Home Loans</h2>
                <p>Choose the right loan type for your housing needs</p>
            </div>

            <!-- Grid -->
            <div class="loan-types-grid">

                <div class="loan-type-card">
                    <div class="loan-type-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>New Home Purchase</h4>
                    <p>Buy your dream ready-to-move or under-construction property</p>
                </div>

                <div class="loan-type-card">
                    <div class="loan-type-icon">
                        <i class="bi bi-hammer"></i>
                    </div>
                    <h4>Home Construction</h4>
                    <p>Build your home on your own plot of land</p>
                </div>

                <div class="loan-type-card">
                    <div class="loan-type-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h4>Plot Purchase</h4>
                    <p>Purchase a plot for future home construction</p>
                </div>

                <div class="loan-type-card">
                    <div class="loan-type-icon">
                        <i class="bi bi-house-gear"></i>
                    </div>
                    <h4>Home Renovation</h4>
                    <p>Renovate or extend your existing home</p>
                </div>

                <div class="loan-type-card">
                    <div class="loan-type-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <h4>Balance Transfer</h4>
                    <p>Transfer your loan for better rates</p>
                </div>

            </div>

        </div>
    </section>

    <!-- interest-rates-section -->
    <section class="interest-rates-section">
        <div class="container">

            <!-- Header -->
            <div class="rates-header text-center">
                <h2>Interest Rates & Charges</h2>
                <p>Transparent pricing with no hidden fees</p>
            </div>

            <!-- Table Wrapper -->
            <div class="rates-table-wrapper">
                <table class="rates-table">
                    <thead>
                        <tr>
                            <th>Loan Category</th>
                            <th>Interest Rate</th>
                            <th>Processing Fee</th>
                            <th>Tenure</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Salaried - Women</strong>
                                <span class="badge badge-best">Best Rate</span>
                            </td>
                            <td class="rate-highlight">8.50% - 9.00%</td>
                            <td>0.50%</td>
                            <td>Up to 30 years</td>
                        </tr>

                        <tr>
                            <td><strong>Salaried - Men</strong></td>
                            <td>8.60% - 9.10%</td>
                            <td>0.50%</td>
                            <td>Up to 30 years</td>
                        </tr>

                        <tr>
                            <td><strong>Self-Employed</strong></td>
                            <td>8.75% - 9.50%</td>
                            <td>0.75%</td>
                            <td>Up to 25 years</td>
                        </tr>

                        <tr>
                            <td>
                                <strong>Balance Transfer</strong>
                                <span class="badge badge-low">Low Fee</span>
                            </td>
                            <td>8.55% - 9.00%</td>
                            <td>0.25%</td>
                            <td>Remaining tenure</td>
                        </tr>

                        <tr>
                            <td><strong>Top-Up Loan</strong></td>
                            <td>9.00% - 10.00%</td>
                            <td>0.50%</td>
                            <td>Up to 15 years</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Note -->
            <p class="rates-note">
                * Interest rates are subject to change. Final rates depend on credit profile and loan amount.
            </p>

        </div>
    </section>

    <!-- eligibility-section -->
    <section class="eligibility-section">
        <div class="container">

            <!-- Header -->
            <div class="eligibility-header text-center">
                <h2>Eligibility Criteria</h2>
                <p>Check if you qualify for our home loan</p>
            </div>

            <!-- Cards -->
            <div class="eligibility-grid">

                <!-- Salaried -->
                <div class="eligibility-card">
                    <div class="eligibility-title">
                        <div class="eligibility-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h4>Salaried Individuals</h4>
                    </div>

                    <ul class="eligibility-list">
                        <li><i class="bi bi-check-circle-fill"></i> Age: 21–60 years</li>
                        <li><i class="bi bi-check-circle-fill"></i> Minimum 2 years work experience</li>
                        <li><i class="bi bi-check-circle-fill"></i> Minimum monthly income: ₹25,000</li>
                        <li><i class="bi bi-check-circle-fill"></i> Good credit score (700+)</li>
                        <li><i class="bi bi-check-circle-fill"></i> Indian resident or NRI</li>
                    </ul>
                </div>

                <!-- Self Employed -->
                <div class="eligibility-card">
                    <div class="eligibility-title">
                        <div class="eligibility-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <h4>Self-Employed</h4>
                    </div>

                    <ul class="eligibility-list">
                        <li><i class="bi bi-check-circle-fill"></i> Age: 25–65 years</li>
                        <li><i class="bi bi-check-circle-fill"></i> Minimum 3 years in business</li>
                        <li><i class="bi bi-check-circle-fill"></i> Minimum annual income: ₹5 Lakhs</li>
                        <li><i class="bi bi-check-circle-fill"></i> Good credit history</li>
                        <li><i class="bi bi-check-circle-fill"></i> Business should be profitable</li>
                    </ul>
                </div>

            </div>

        </div>
    </section>

    <!-- documents-section -->
    <section class="documents-section">
        <div class="container">

            <!-- Header -->
            <div class="documents-header text-center">
                <h2>Documents Required</h2>
                <p>Keep these documents ready for a smooth application process</p>
            </div>

            <!-- Cards -->
            <div class="documents-grid">

                <!-- Identity Proof -->
                <div class="documents-card">
                    <div class="documents-title">
                        <div class="documents-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <h4>Identity Proof</h4>
                    </div>

                    <ul class="documents-list">
                        <li><i class="bi bi-file-earmark-text"></i> Aadhaar Card</li>
                        <li><i class="bi bi-file-earmark-text"></i> PAN Card</li>
                        <li><i class="bi bi-file-earmark-text"></i> Passport</li>
                        <li><i class="bi bi-file-earmark-text"></i> Voter ID</li>
                        <li><i class="bi bi-file-earmark-text"></i> Driving License</li>
                    </ul>
                </div>

                <!-- Income Documents -->
                <div class="documents-card">
                    <div class="documents-title">
                        <div class="documents-icon">
                            <i class="bi bi-file-earmark-ruled"></i>
                        </div>
                        <h4>Income Documents</h4>
                    </div>

                    <ul class="documents-list">
                        <li><i class="bi bi-file-earmark-text"></i> Last 3 months salary slips</li>
                        <li><i class="bi bi-file-earmark-text"></i> Form 16 / ITR for 2 years</li>
                        <li><i class="bi bi-file-earmark-text"></i> Bank statements (6 months)</li>
                        <li><i class="bi bi-file-earmark-text"></i> Employment certificate</li>
                    </ul>
                </div>

                <!-- Property Documents -->
                <div class="documents-card">
                    <div class="documents-title">
                        <div class="documents-icon">
                            <i class="bi bi-house"></i>
                        </div>
                        <h4>Property Documents</h4>
                    </div>

                    <ul class="documents-list">
                        <li><i class="bi bi-file-earmark-text"></i> Sale agreement</li>
                        <li><i class="bi bi-file-earmark-text"></i> Title deed</li>
                        <li><i class="bi bi-file-earmark-text"></i> Approved building plan</li>
                        <li><i class="bi bi-file-earmark-text"></i> Encumbrance certificate</li>
                        <li><i class="bi bi-file-earmark-text"></i> Property tax receipts</li>
                    </ul>
                </div>

            </div>

        </div>
    </section>

    <!-- emi-section -->
    <section class="emi-section">
        <div class="container">

            <!-- Badge -->
            <div class="emi-badge">🧮 Interactive Calculator</div>

            <!-- Header -->
            <div class="emi-header text-center">
                <h2>Home Loan EMI Calculator</h2>
                <p>Calculate your monthly EMI instantly</p>
            </div>

            <!-- Calculator Box -->
            <div class="emi-box">

                <!-- LEFT -->
                <div class="emi-controls">

                    <!-- Loan Amount -->
                    <div class="emi-control">
                        <div class="label-row">
                            <span>₹ Loan Amount</span>
                            <strong id="loanAmountText">₹85.80 L</strong>
                        </div>
                        <input type="range" min="500000" max="50000000" step="100000" value="8580000" id="loanAmount">
                        <div class="range-labels">
                            <span>₹5.00 L</span>
                            <span>₹5.00 Cr</span>
                        </div>
                    </div>

                    <!-- Tenure -->
                    <div class="emi-control">
                        <div class="label-row">
                            <span>🕒 Loan Tenure</span>
                            <strong id="tenureText">20 years</strong>
                        </div>
                        <input type="range" min="1" max="30" value="20" id="loanTenure">
                        <div class="range-labels">
                            <span>1 year</span>
                            <span>30 years</span>
                        </div>
                    </div>

                    <!-- Interest -->
                    <div class="emi-control">
                        <div class="label-row">
                            <span>% Interest Rate</span>
                            <strong id="rateText">9% p.a.</strong>
                        </div>
                        <input type="range" min="8" max="12" step="0.1" value="9" id="interestRate">
                        <div class="range-labels">
                            <span>8%</span>
                            <span>12%</span>
                        </div>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="emi-result">

                    <p class="emi-title">Your Monthly EMI</p>
                    <h3 id="emiAmount">₹77,196</h3>

                    <div class="emi-breakup">
                        <div>
                            <span>Principal Amount</span>
                            <strong id="principalText">₹85.80 L</strong>
                        </div>
                        <div>
                            <span>Total Interest</span>
                            <strong class="interest" id="interestText">₹99.47 L</strong>
                        </div>
                    </div>

                    <div class="emi-total">
                        <span>Total Payable</span>
                        <strong id="totalPayable">₹1.85 Cr</strong>
                    </div>

                    <!-- BAR -->
                    <div class="emi-bar">
                        <span class="principal-bar"></span>
                        <span class="interest-bar"></span>
                    </div>

                    <div class="emi-legend">
                        <span><i class="dot principal"></i> Principal</span>
                        <span><i class="dot interest"></i> Interest</span>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- faq-section -->
    <section class="faq-section">
        <div class="container">

            <!-- Badge -->
            <div class="faq-badge">❓ FAQs</div>

            <!-- Header -->
            <div class="faq-header text-center">
                <h2>Frequently Asked Questions</h2>
                <p>Get answers to common questions about home loans</p>
            </div>

            <!-- FAQ Box -->
            <div class="faq-box">

                <details class="faq-item">
                    <summary>
                        What is the maximum home loan amount I can get?
                        <span class="icon"></span>
                    </summary>
                    <div class="faq-content">
                        The maximum loan amount depends on your income, credit score, repayment capacity,
                        and property value. Typically, you can get up to 75–90% of the property value.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        What are the current home loan interest rates?
                        <span class="icon"></span>
                    </summary>
                    <div class="faq-content">
                        Home loan interest rates usually start from 8.50% p.a. and may vary based on
                        applicant profile, loan amount, and tenure.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        How long does the home loan approval take?
                        <span class="icon"></span>
                    </summary>
                    <div class="faq-content">
                        Loan approval generally takes 24 hours to 7 working days, depending on document
                        verification and credit assessment.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        Can I prepay my home loan?
                        <span class="icon"></span>
                    </summary>
                    <div class="faq-content">
                        Yes, you can prepay your home loan partially or fully. Most lenders allow
                        prepayment without charges on floating-rate loans.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        What tax benefits can I avail on home loan?
                        <span class="icon"></span>
                    </summary>
                    <div class="faq-content">
                        You can claim tax deductions under Section 80C on principal repayment and
                        Section 24(b) on interest paid, subject to prevailing tax laws.
                    </div>
                </details>

            </div>

        </div>
    </section>

    <!-- final-cta-section -->
    <section class="final-cta-section">
        <div class="container">

            <div class="final-cta-box">

                <!-- Badge -->
                <div class="cta-badge">
                    ✨ Get Started Today
                </div>

                <!-- Heading -->
                <h2>Apply for Home Loan in Minutes</h2>

                <!-- Subtitle -->
                <p>
                    Get instant approval with minimal documentation. Our team will guide you
                    through every step.
                </p>

                <!-- Buttons -->
                <div class="cta-buttons">
                    <a href="#" class="btn-apply" data-bs-toggle="modal" data-bs-target="#homeLoanModal">
                        Apply Now <span>→</span>
                    </a>

                    <a href="tel:18001234567" class="btn-call">
                        Call Us: 1800-123-4567
                    </a>
                </div>

            </div>

        </div>
    </section>
     <!-- Home Loan Apply Modal -->
    <div class="modal fade" id="homeLoanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content hl-modal">

                <!-- HEADER -->
                <div class="hl-modal-header">
                    <h5>Apply for Home Loan</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- STEPS -->
                <div class="hl-steps">
                    <div class="hl-line"></div>
                    <div class="hl-step active"><i class="bi bi-person"></i></div>
                    <div class="hl-step"><i class="bi bi-briefcase"></i></div>
                    <div class="hl-step"><i class="bi bi-credit-card"></i></div>
                    <div class="hl-step"><i class="bi bi-file-earmark-check"></i></div>
                </div>

                <!-- BODY -->
                <div class="modal-body hl-body">

                    <!-- STEP 1 -->
                    <div class="hl-pane active">
                        <label>Full Name</label>
                        <input type="text" placeholder="Enter your full name">

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" placeholder="your@email.com">
                            </div>
                            <div class="col-md-6">
                                <label>Mobile Number</label>
                                <input type="tel" placeholder="10-digit mobile number">
                            </div>
                        </div>

                        <label class="mt-3">Date of Birth</label>
                        <input type="date">
                    </div>

                    <!-- STEP 2 -->
                    <div class="hl-pane">
                        <label>Employment Type</label>
                        <select>
                            <option>Select employment type</option>
                            <option>Salaried</option>
                            <option>Self Employed</option>
                        </select>

                        <label class="mt-3">Company / Business Name</label>
                        <input type="text" placeholder="Enter company name">

                        <label class="mt-3">Monthly Income</label>
                        <input type="range" min="25000" max="300000" value="50000" id="hlIncome">
                        <span class="hl-value">₹50,000</span>
                    </div>

                    <!-- STEP 3 -->
                    <div class="hl-pane">
                        <label>Loan Amount Required</label>
                        <input type="range" min="500000" max="50000000" value="5000000" id="hlAmount">
                        <span class="hl-value">₹5.0 L</span>

                        <label class="mt-4">Preferred Tenure (months)</label>
                        <input type="range" min="12" max="360" value="60" id="hlTenure">
                        <span class="hl-value">60 months</span>
                    </div>

                    <!-- STEP 4 -->
                    <div class="hl-pane">
                        <div class="hl-summary">
                            <h6>Application Summary</h6>

                            <div class="row">
                                <div class="col">
                                    <p>Loan Amount</p>
                                    <strong>₹5.0 L</strong>
                                </div>
                                <div class="col">
                                    <p>Tenure</p>
                                    <strong>60 months</strong>
                                </div>
                            </div>
                        </div>

                        <p class="hl-terms">
                            By submitting, you agree to our terms and conditions.
                        </p>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="hl-footer">
                    <button class="hl-back" id="hlPrev">← Back</button>
                    <button class="hl-next" id="hlNext">Next →</button>
                </div>

            </div>
        </div>
    </div>

@endsection
@push('scripts')
      <script>
        const loanAmount = document.getElementById("loanAmount");
        const tenure = document.getElementById("loanTenure");
        const rate = document.getElementById("interestRate");

        function formatINR(num) {
            return "₹" + num.toLocaleString("en-IN");
        }

        function calculateEMI() {
            const P = +loanAmount.value;
            const r = (+rate.value / 12) / 100;
            const n = +tenure.value * 12;

            const emi = (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
            const total = emi * n;
            const interest = total - P;

            document.getElementById("emiAmount").innerText = formatINR(Math.round(emi));
            document.getElementById("loanAmountText").innerText = `₹${(P / 100000).toFixed(2)} L`;
            document.getElementById("tenureText").innerText = `${tenure.value} years`;
            document.getElementById("rateText").innerText = `${rate.value}% p.a.`;

            document.getElementById("principalText").innerText = `₹${(P / 100000).toFixed(2)} L`;
            document.getElementById("interestText").innerText = `₹${(interest / 100000).toFixed(2)} L`;
            document.getElementById("totalPayable").innerText =
                interest + P > 10000000
                    ? `₹${((interest + P) / 10000000).toFixed(2)} Cr`
                    : formatINR(Math.round(interest + P));

            const principalPercent = (P / total) * 100;
            document.querySelector(".principal-bar").style.width = principalPercent + "%";
            document.querySelector(".interest-bar").style.width = (100 - principalPercent) + "%";
        }

        loanAmount.oninput = tenure.oninput = rate.oninput = calculateEMI;
        calculateEMI();
    </script>
    <script>
        let hlStep = 0;
        const hlPanes = document.querySelectorAll(".hl-pane");
        const hlSteps = document.querySelectorAll(".hl-step");
        const hlNext = document.getElementById("hlNext");
        const hlPrev = document.getElementById("hlPrev");

        function renderHL() {
            hlPanes.forEach((p, i) => p.classList.toggle("active", i === hlStep));
            hlSteps.forEach((s, i) => s.classList.toggle("active", i <= hlStep));

            hlPrev.style.visibility = hlStep === 0 ? "hidden" : "visible";
            hlNext.innerText = hlStep === hlPanes.length - 1
                ? "Submit Application"
                : "Next →";
        }

        hlNext.onclick = () => {
            if (hlStep < hlPanes.length - 1) {
                hlStep++;
                renderHL();
            } else {
                alert("Home Loan Application Submitted 🚀");
            }
        };

        hlPrev.onclick = () => {
            if (hlStep > 0) {
                hlStep--;
                renderHL();
            }
        };

        renderHL();
    </script>
@endpush