@extends('frontend.layouts.app')
@section('title', 'Fico-Fixer Pro – Education Loan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/educationLoan.css') }}">
@endpush
@section('content')

<!-- edu-hero-section -->
    <section class="edu-hero-section">
        <div class="container text-center">

            <!-- HEADING -->
            <h1 class="edu-hero-title">
                Invest in Your Future with<br>
                Education Loans
            </h1>

            <!-- SUBTITLE -->
            <p class="edu-hero-subtitle">
                Fund your higher education in India or abroad with competitive rates,
                flexible repayment, and comprehensive coverage for all your academic expenses.
            </p>

            <!-- CTA BUTTONS -->
            <div class="edu-hero-buttons">
                <a href="#" class="edu-btn-primary">Apply for Education Loan</a>
                <a href="#" class="edu-btn-outline">Check Eligibility</a>
            </div>

            <!-- STATS -->
            <div class="edu-hero-stats">

                <div class="edu-stat-card">
                    <div class="edu-stat-icon">
                        <i class="bi bi-percent"></i>
                    </div>
                    <h4>8.00% p.a.</h4>
                    <p>Interest Rates</p>
                </div>

                <div class="edu-stat-card">
                    <div class="edu-stat-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                    <h4>Up to ₹75 L</h4>
                    <p>Loan Amount</p>
                </div>

                <div class="edu-stat-card">
                    <div class="edu-stat-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h4>India & Abroad</h4>
                    <p>Coverage</p>
                </div>

                <div class="edu-stat-card">
                    <div class="edu-stat-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h4>Course + 1 Year</h4>
                    <p>Moratorium</p>
                </div>

            </div>

        </div>
    </section>
    <!-- edu-benefits-section -->
    <section class="edu-benefits-section">
        <div class="container">

            <!-- Header -->
            <div class="edu-benefits-header text-center">
                <h2>Education Loan Benefits</h2>
                <p>Empowering students to achieve their academic dreams</p>
            </div>

            <!-- Grid -->
            <div class="edu-benefits-grid">

                <div class="edu-benefit-card">
                    <div class="edu-benefit-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h4>Study Anywhere</h4>
                    <p>Finance your education in India or at top universities abroad across 35+ countries.</p>
                </div>

                <div class="edu-benefit-card">
                    <div class="edu-benefit-icon">
                        <i class="bi bi-percent"></i>
                    </div>
                    <h4>Lower Interest Rates</h4>
                    <p>Special rates for premier institutions and meritorious students starting at 8% p.a.</p>
                </div>

                <div class="edu-benefit-card">
                    <div class="edu-benefit-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h4>Flexible Repayment</h4>
                    <p>Start EMI payments after course completion plus 1-year moratorium period.</p>
                </div>

                <div class="edu-benefit-card">
                    <div class="edu-benefit-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h4>Tax Benefits</h4>
                    <p>Claim deduction on interest paid under Section 80E with no upper limit.</p>
                </div>

                <div class="edu-benefit-card">
                    <div class="edu-benefit-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                    <h4>100% Course Financing</h4>
                    <p>Cover tuition fees, living expenses, travel, books, and equipment costs.</p>
                </div>

                <div class="edu-benefit-card">
                    <div class="edu-benefit-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h4>Quick Sanction</h4>
                    <p>Get your loan sanctioned within 3–5 working days with minimal documentation.</p>
                </div>

            </div>

        </div>
    </section>
    <!-- edu-courses-section -->
    <section class="edu-courses-section">
        <div class="container">

            <!-- Header -->
            <div class="edu-courses-header text-center">
                <h2>Courses We Finance</h2>
                <p>Comprehensive funding for all types of academic programs</p>
            </div>

            <!-- Grid -->
            <div class="edu-courses-grid">

                <div class="edu-course-card">
                    <div class="edu-course-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <h4>Undergraduate</h4>
                    <p>B.Tech, BBA, B.Com, BA, B.Sc, and more</p>
                </div>

                <div class="edu-course-card">
                    <div class="edu-course-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4>Postgraduate</h4>
                    <p>MBA, M.Tech, MS, MA, M.Sc programs</p>
                </div>

                <div class="edu-course-card">
                    <div class="edu-course-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h4>Professional Courses</h4>
                    <p>Medicine, Law, CA, CFA, and specialized courses</p>
                </div>

                <div class="edu-course-card">
                    <div class="edu-course-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>Diploma & Certification</h4>
                    <p>Skill development and vocational programs</p>
                </div>

                <div class="edu-course-card">
                    <div class="edu-course-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h4>Study Abroad</h4>
                    <p>Top universities in USA, UK, Canada, Australia</p>
                </div>

            </div>

        </div>
    </section>
    <!-- edu-rates-section -->
    <section class="edu-rates-section">
        <div class="container">

            <!-- Header -->
            <div class="edu-rates-header text-center">
                <h2>Interest Rates & Charges</h2>
                <p>Special rates for premier institutions</p>
            </div>

            <!-- Table Wrapper -->
            <div class="edu-rates-table-wrapper">
                <table class="edu-rates-table">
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
                                <strong>IITs, IIMs, NITs</strong>
                                <span class="edu-badge edu-badge-premier">Premier</span>
                            </td>
                            <td class="edu-rate-highlight">8.00% – 9.00%</td>
                            <td>0.50%</td>
                            <td>Up to 15 years</td>
                        </tr>

                        <tr>
                            <td><strong>Other Engineering / Medical</strong></td>
                            <td>9.50% – 11.00%</td>
                            <td>1.00%</td>
                            <td>Up to 12 years</td>
                        </tr>

                        <tr>
                            <td><strong>MBA – Top B-Schools</strong></td>
                            <td>9.00% – 10.50%</td>
                            <td>0.75%</td>
                            <td>Up to 10 years</td>
                        </tr>

                        <tr>
                            <td>
                                <strong>Study Abroad – Top 100 Unis</strong>
                                <span class="edu-badge edu-badge-intl">International</span>
                            </td>
                            <td>9.50% – 11.50%</td>
                            <td>1.00%</td>
                            <td>Up to 15 years</td>
                        </tr>

                        <tr>
                            <td><strong>Other Courses</strong></td>
                            <td>11.00% – 13.00%</td>
                            <td>1.50%</td>
                            <td>Up to 7 years</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Note -->
            <p class="edu-rates-note">
                * Interest rates are subject to change. Final rates depend on credit profile and loan amount.
            </p>

        </div>
    </section>
    <!-- edu-eligibility-section -->
    <section class="edu-eligibility-section">
        <div class="container">

            <!-- Header -->
            <div class="edu-eligibility-header text-center">
                <h2>Eligibility Criteria</h2>
                <p>Requirements for student and co-applicant</p>
            </div>

            <!-- Cards -->
            <div class="edu-eligibility-grid">

                <!-- Student -->
                <div class="edu-eligibility-card">
                    <div class="edu-card-title">
                        <div class="edu-icon-box">🎓</div>
                        <h3>Student (Applicant)</h3>
                    </div>

                    <ul class="edu-checklist">
                        <li>Indian citizen</li>
                        <li>Age: 18–35 years</li>
                        <li>Confirmed admission in recognized institution</li>
                        <li>Good academic record (60%+ in qualifying exam)</li>
                        <li>Valid entrance exam scores (if applicable)</li>
                    </ul>
                </div>

                <!-- Co-Applicant -->
                <div class="edu-eligibility-card">
                    <div class="edu-card-title">
                        <div class="edu-icon-box">👤</div>
                        <h3>Co-Applicant (Parent/Guardian)</h3>
                    </div>

                    <ul class="edu-checklist">
                        <li>Parent or legal guardian</li>
                        <li>Stable income source</li>
                        <li>Good credit history</li>
                        <li>Collateral for loans above ₹7.5 Lakhs</li>
                        <li>Age: 21–60 years</li>
                    </ul>
                </div>

            </div>

        </div>
    </section>
    <!-- edu-docs-section -->
    <section class="edu-docs-section">
        <div class="container">

            <!-- Header -->
            <div class="edu-docs-header text-center">
                <h2>Documents Required</h2>
                <p>Prepare these documents for a smooth application</p>
            </div>

            <!-- Grid -->
            <div class="edu-docs-grid">

                <!-- Identity Documents -->
                <div class="edu-docs-card">
                    <div class="edu-docs-title">
                        <div class="edu-docs-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h3>Identity Documents</h3>
                    </div>

                    <ul class="edu-docs-list">
                        <li><i class="bi bi-file-earmark-text"></i> Aadhaar Card (Student & Co-applicant)</li>
                        <li><i class="bi bi-file-earmark-text"></i> PAN Card</li>
                        <li><i class="bi bi-file-earmark-text"></i> Passport (for abroad studies)</li>
                        <li><i class="bi bi-file-earmark-text"></i> 2 Passport-size photos</li>
                    </ul>
                </div>

                <!-- Academic Documents -->
                <div class="edu-docs-card">
                    <div class="edu-docs-title">
                        <div class="edu-docs-icon">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <h3>Academic Documents</h3>
                    </div>

                    <ul class="edu-docs-list">
                        <li><i class="bi bi-file-earmark-text"></i> Admission letter from institution</li>
                        <li><i class="bi bi-file-earmark-text"></i> Mark sheets (10th, 12th, Graduation)</li>
                        <li><i class="bi bi-file-earmark-text"></i> Entrance exam scorecard</li>
                        <li><i class="bi bi-file-earmark-text"></i> Course fee structure</li>
                    </ul>
                </div>

                <!-- Financial Documents -->
                <div class="edu-docs-card">
                    <div class="edu-docs-title">
                        <div class="edu-docs-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <h3>Financial Documents</h3>
                    </div>

                    <ul class="edu-docs-list">
                        <li><i class="bi bi-file-earmark-text"></i> Co-applicant income proof</li>
                        <li><i class="bi bi-file-earmark-text"></i> Bank statements (6 months)</li>
                        <li><i class="bi bi-file-earmark-text"></i> ITR (2 years)</li>
                        <li><i class="bi bi-file-earmark-text"></i> Collateral documents (if applicable)</li>
                    </ul>
                </div>

            </div>

        </div>
    </section>

    <!-- edu-faq-section -->
    <section class="edu-faq-section">
        <div class="container">

            <!-- Header -->
            <div class="edu-faq-header text-center">
                <span class="edu-faq-badge">
                    <i class="bi bi-question-circle"></i> FAQs
                </span>
                <h2>Frequently Asked Questions</h2>
                <p>Get answers to common questions about education loans</p>
            </div>

            <!-- FAQ Box -->
            <div class="edu-faq-box">

                <!-- FAQ ITEM -->
                <details class="edu-faq-item">
                    <summary>
                        What expenses are covered under education loan?
                        <i class="bi bi-chevron-down"></i>
                    </summary>
                    <div class="edu-faq-content">
                        Tuition fees, hostel charges, books, travel expenses, equipment, and other education-related
                        costs are covered.
                    </div>
                </details>

                <details class="edu-faq-item">
                    <summary>
                        When do I start repaying the education loan?
                        <i class="bi bi-chevron-down"></i>
                    </summary>
                    <div class="edu-faq-content">
                        Repayment starts after course completion plus the moratorium period (typically course duration +
                        1 year).
                    </div>
                </details>

                <details class="edu-faq-item">
                    <summary>
                        Is collateral mandatory for education loans?
                        <i class="bi bi-chevron-down"></i>
                    </summary>
                    <div class="edu-faq-content">
                        Collateral is usually required for loan amounts above ₹7.5 Lakhs. Lower amounts may be
                        collateral-free.
                    </div>
                </details>

                <details class="edu-faq-item">
                    <summary>
                        Can I get a loan for study abroad?
                        <i class="bi bi-chevron-down"></i>
                    </summary>
                    <div class="edu-faq-content">
                        Yes, education loans are available for studies in top universities across USA, UK, Canada,
                        Australia, and more.
                    </div>
                </details>

                <details class="edu-faq-item">
                    <summary>
                        What tax benefits are available on education loan?
                        <i class="bi bi-chevron-down"></i>
                    </summary>
                    <div class="edu-faq-content">
                        Interest paid on education loan is eligible for deduction under Section 80E with no upper limit.
                    </div>
                </details>

            </div>

        </div>
    </section>

    <!-- edu-final-cta -->
    <section class="edu-final-cta">
        <div class="container">

            <div class="edu-final-cta-box text-center">

                <!-- Badge -->
                <span class="edu-cta-badge">
                    <i class="bi bi-stars"></i> Get Started Today
                </span>

                <!-- Heading -->
                <h2>Fund Your Education Today</h2>

                <!-- Subtitle -->
                <p>
                    Don’t let finances stop your dreams. Apply now and get quick approval
                    for your education loan.
                </p>

                <!-- Buttons -->
                <div class="edu-cta-actions">
                    <a href="#" class="edu-btn-primary" data-bs-toggle="modal" data-bs-target="#loanApplyModal">
                        Apply for Education Loan
                    </a>



                    <a href="tel:18001234567" class="edu-btn-outline">
                        Call Us: 1800-123-4567
                    </a>
                </div>

            </div>

        </div>
    </section>

    <div class="modal fade" id="loanApplyModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content loan-modal">

                <!-- HEADER -->
                <div class="modal-header border-0">
                    <h5 class="modal-title">Apply for Education Loan</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- PROGRESS -->
                <div class="loan-steps">
                    <div class="step active"><i class="bi bi-person"></i></div>
                    <div class="line"></div>
                    <div class="step"><i class="bi bi-briefcase"></i></div>
                    <div class="line"></div>
                    <div class="step"><i class="bi bi-credit-card"></i></div>
                    <div class="line"></div>
                    <div class="step"><i class="bi bi-file-earmark-check"></i></div>
                </div>

                <!-- BODY -->
                <div class="modal-body">

                    <!-- STEP 1 -->
                    <div class="step-pane active">
                        <label>Full Name</label>
                        <input class="form-control" placeholder="Enter your full name">

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label>Email</label>
                                <input class="form-control" placeholder="your@email.com">
                            </div>
                            <div class="col-md-6">
                                <label>Mobile Number</label>
                                <input class="form-control" placeholder="10-digit mobile number">
                            </div>
                        </div>

                        <label class="mt-3">Date of Birth</label>
                        <input type="date" class="form-control">
                    </div>

                    <!-- STEP 2 -->
                    <div class="step-pane">
                        <label>Employment Type</label>
                        <select class="form-control">
                            <option>Select employment type</option>
                            <option>Salaried</option>
                            <option>Self Employed</option>
                        </select>

                        <label class="mt-3">Company / Business Name</label>
                        <input class="form-control" placeholder="Enter company name">

                        <label class="mt-4">Monthly Income <span class="float-end text-orange">₹50,000</span></label>
                        <input type="range" min="10000" max="200000" value="50000">
                    </div>

                    <!-- STEP 3 -->
                    <div class="step-pane">
                        <label>Loan Amount Required <span class="float-end text-orange">₹5.0 L</span></label>
                        <input type="range" min="100000" max="5000000" value="500000">

                        <label class="mt-4">Preferred Tenure (months)
                            <span class="float-end text-orange">60 months</span>
                        </label>
                        <input type="range" min="12" max="180" value="60">
                    </div>

                    <!-- STEP 4 -->
                    <div class="step-pane">
                        <div class="summary-box">
                            <h6>Application Summary</h6>
                            <div class="row">
                                <div class="col-md-6">Full Name —</div>
                                <div class="col-md-6">Email —</div>
                                <div class="col-md-6">Mobile —</div>
                                <div class="col-md-6">Employment —</div>
                                <div class="col-md-6">Loan Amount <span class="text-orange">₹5.0 L</span></div>
                                <div class="col-md-6">Tenure <span class="text-orange">60 months</span></div>
                            </div>
                            <p class="mt-3 small text-muted">
                                By submitting, you agree to our terms and conditions.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer border-0">
                    <button class="btn-back">← Back</button>
                    <button class="btn-next">Next →</button>
                </div>

            </div>
        </div>
    </div>

@endsection
@push('scripts')
      <script>
        document.addEventListener("DOMContentLoaded", function () {

            const modal = document.getElementById("loanApplyModal");
            if (!modal) return;

            let currentStep = 0;

            const steps = modal.querySelectorAll(".step-pane");
            const icons = modal.querySelectorAll(".loan-steps .step");
            const nextBtn = modal.querySelector(".btn-next");
            const backBtn = modal.querySelector(".btn-back");

            function updateStep() {
                steps.forEach((step, i) => {
                    step.classList.toggle("active", i === currentStep);
                });

                icons.forEach((icon, i) => {
                    icon.classList.toggle("active", i <= currentStep);
                });

                backBtn.style.visibility = currentStep === 0 ? "hidden" : "visible";
                nextBtn.textContent =
                    currentStep === steps.length - 1
                        ? "Submit Application"
                        : "Next →";
            }

            nextBtn.addEventListener("click", function () {
                if (currentStep < steps.length - 1) {
                    currentStep++;
                    updateStep();
                } else {
                    alert("Application Submitted!");
                    bootstrap.Modal.getInstance(modal).hide();
                }
            });

            backBtn.addEventListener("click", function () {
                if (currentStep > 0) {
                    currentStep--;
                    updateStep();
                }
            });

            modal.addEventListener("shown.bs.modal", function () {
                currentStep = 0;
                updateStep();
            });

        });
    </script>
@endpush