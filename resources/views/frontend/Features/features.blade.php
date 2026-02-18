@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Features')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/featured.css') }}">
@endpush
@section('content')

    <!--================== features breadcrum ==============-->
    <section class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-9 col-md-11">

                    <!-- Badge -->
                    <span class="feature-badge">
                        Powerful Features
                    </span>

                    <!-- Heading -->
                    <h1 class="hero-title mt-4 fs-1">
                        Everything You Need to <br>
                        <span>Fix Your Credit</span>
                    </h1>

                    <!-- Description -->
                    <p class="hero-text mt-3">
                        Professional-grade credit repair tools powered by AI and backed by
                        consumer protection law. Our comprehensive suite of features gives
                        you everything you need to improve your credit score.
                    </p>

                </div>
            </div>
        </div>
    </section>

    <!-- CREDIT CONSULTATION FLOW -->
    <section class="credit-flow-section">
        <div class="container">
            <div class="row g-5 align-items-center">

                <!-- LEFT CONTENT (STATIC) -->
                <div class="col-lg-6">
                    <div class="credit-info-box">
                        <h2>
                            <span class="highlight">Smart</span>, It’s Always a Good Idea<br>
                            To Stay On Top Of Your Credit
                        </h2>

                        <p>
                            Get your <strong>FREE online credit consultation</strong> with a
                            personalized game plan. Checking your credit will <strong>NOT</strong>
                            hurt your score.
                        </p>

                        <div class="credit-points">
                            <div class="point">
                                <i class="bi bi-file-earmark-text"></i>
                                Free Credit Report Summary
                            </div>
                            <div class="point">
                                <i class="bi bi-shield-check"></i>
                                Secure & Encrypted Process
                            </div>
                            <div class="point">
                                <i class="bi bi-credit-card"></i>
                                No Credit Card Required
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT FORM -->
                <div class="col-lg-6">
                    <div class="credit-form-card">

                        <!-- STEP INDICATOR -->
                        <div class="step-indicator">
                            <span class="step active" id="step1Indicator">STEP 1</span>
                            <span class="line"></span>
                            <span class="step" id="step2Indicator">STEP 2</span>
                        </div>

                        <!-- ================= STEP 1 ================= -->
                        <div id="step1Form">
                            <h5 class="form-title">
                                First, we need some basic details
                            </h5>

                            <p class="form-note">
                                Checking your own credit won’t hurt your score.
                            </p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="First Name*" />
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="Last Name*" />
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="Email*" />
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="Phone Number*" />
                                </div>
                                <div class="col-12">
                                    <input type="password" class="form-control" placeholder="Password*" />
                                </div>
                            </div>

                            <button class="btn btn-next mt-4" onclick="goToStep2()">
                                Next <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>

                        <!-- ================= STEP 2 ================= -->
                        <div id="step2Form" class="d-none">
                            <h5 class="form-title">
                                Just one more step
                            </h5>

                            <p class="form-note">
                                This information is required to verify your identity securely.
                            </p>

                            <div class="row g-3">
                                <div class="col-12">
                                    <input class="form-control" placeholder="Street Address*" />
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="City*" />
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="State*" />
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="Zip Code*" />
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" placeholder="Date of Birth*" />
                                </div>
                                <div class="col-12">
                                    <input class="form-control" placeholder="SSN (Last 4 digits)*" />
                                </div>
                            </div>

                            <!-- ACTION BUTTONS -->
                            <div class="d-flex gap-3 mt-4">
                                <button class="btn btn-back w-50" onclick="backToStep1()">
                                    <i class="bi bi-arrow-left"></i> Previous
                                </button>

                                <button class="btn btn-next w-50" onclick="openVerifyModal()">
                                    Submit <i class="bi bi-shield-check"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- VERIFY IDENTITY MODAL -->
    <div class="verify-modal d-none" id="verifyModal">
        <div class="verify-box">

            <div class="verify-header">
                <h5>Verify Identity</h5>
                <span class="close-btn" onclick="closeVerifyModal()">×</span>
            </div>

            <p class="verify-text">Send verification link to:</p>

            <div class="verify-options">
                <label>
                    <input type="radio" name="verify" checked />
                    <i class="bi bi-chat-dots"></i> Text
                </label>

                <label>
                    <input type="radio" name="verify" />
                    <i class="bi bi-envelope"></i> Email
                </label>
            </div>

            <button class="btn btn-submit mt-4">
                SUBMIT
            </button>

        </div>
    </div>




    <section class="features-section">
        <div class="container">
            <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-lg-6 col-md-6">
                    <div class="feature-card">
                        <div class="icon blue">
                            <i class="bi bi-stars"></i>
                        </div>
                        <h4>AI-Powered Analysis</h4>
                        <p>
                            Our advanced AI scans your credit report to identify errors,
                            inaccuracies, and disputable items automatically.
                        </p>
                        <ul>
                            <li>Automatic error detection</li>
                            <li>Pattern recognition</li>
                            <li>Smart recommendations</li>
                            <li>Continuous learning</li>
                        </ul>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-6 col-md-6">
                    <div class="feature-card border-glow">
                        <div class="icon purple">
                            <i class="bi bi-bank2"></i>
                        </div>
                        <h4>Consumer Law Integration</h4>
                        <p>
                            Every letter cites specific FCRA, FDCPA, and state consumer
                            protection laws for maximum impact.
                        </p>
                        <ul>
                            <li>FCRA compliance</li>
                            <li>FDCPA citations</li>
                            <li>State law references</li>
                            <li>Legal precedents</li>
                        </ul>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-6 col-md-6">
                    <div class="feature-card">
                        <div class="icon orange">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h4>Metro 2 Compliant</h4>
                        <p>
                            Letters reference specific Metro 2 format fields and codes that
                            credit bureaus must address.
                        </p>
                        <ul>
                            <li>Field-specific disputes</li>
                            <li>Bureau compliance</li>
                            <li>Technical accuracy</li>
                            <li>Higher success rates</li>
                        </ul>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-lg-6 col-md-6">
                    <div class="feature-card">
                        <div class="icon green">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <h4>One-Click Mailing</h4>
                        <p>
                            Send certified mail directly from the app or download letters to
                            mail yourself.
                        </p>
                        <ul>
                            <li>Certified mail option</li>
                            <li>Delivery tracking</li>
                            <li>Digital signatures</li>
                            <li>PDF downloads</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--================== MUCH MORE FEATURES =================-->
    <section class="more-features" id="features">
        <div class="container text-center mb-5">
            <h2>And Much <span>More</span></h2>
            <p>Discover all the powerful features designed to help you achieve your credit goals faster.</p>
        </div>

        <!-- Swiper -->
        <div class="swiper featureSwiper">
            <div class="swiper-wrapper">

                <!-- CARD -->
                <div class="swiper-slide">
                    <div class="mini-card">
                        <div class="icon green"><i class="bi bi-people"></i></div>
                        <h5>Multi-Client Management</h5>
                        <p>Manage your own credit or run a full credit repair business.</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="mini-card">
                        <div class="icon pink"><i class="bi bi-graph-up"></i></div>
                        <h5>Score History Tracking</h5>
                        <p>Visual charts tracking scores across all three bureaus.</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="mini-card">
                        <div class="icon yellow"><i class="bi bi-award"></i></div>
                        <h5>Progress & Milestones</h5>
                        <p>Track improvements and celebrate credit milestones.</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="mini-card">
                        <div class="icon red"><i class="bi bi-upload"></i></div>
                        <h5>Credit Report Upload</h5>
                        <p>Upload Equifax, Experian, TransUnion reports instantly.</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="mini-card">
                        <div class="icon blue"><i class="bi bi-lightbulb"></i></div>
                        <h5>Smart Dispute Strategies</h5>
                        <p>AI-powered recommendations for better dispute results.</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="mini-card">
                        <div class="icon purple"><i class="bi bi-folder"></i></div>
                        <h5>Document Management</h5>
                        <p>Store and organize all credit documents securely.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==============why choose fico-fixer pro  ==================-->
    <section class="why-choose">
        <div class="container">

            <h2 class="heading text-center">
                Why Choose <span>FICO Fixer Pro?</span>
            </h2>

            <div class="comparison-box">

                <!-- TABLE (Desktop / Tablet) -->
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th>Feature</th>
                            <th class="pro">FICO Fixer Pro</th>
                            <th>Traditional Credit Repair</th>
                            <th>DIY Templates</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>AI-Powered Analysis</td>
                            <td class="pro"><i class="bi bi-check-circle-fill"></i></td>
                            <td>—</td>
                            <td>—</td>
                        </tr>
                        <tr>
                            <td>Metro 2 Compliance</td>
                            <td class="pro"><i class="bi bi-check-circle-fill"></i></td>
                            <td>Limited</td>
                            <td>—</td>
                        </tr>
                        <tr>
                            <td>Consumer Law Citations</td>
                            <td class="pro"><i class="bi bi-check-circle-fill"></i></td>
                            <td><i class="bi bi-check-circle"></i></td>
                            <td>Limited</td>
                        </tr>
                        <tr>
                            <td>Automated Tracking</td>
                            <td class="pro"><i class="bi bi-check-circle-fill"></i></td>
                            <td>—</td>
                            <td>—</td>
                        </tr>
                        <tr>
                            <td>One-Click Mailing</td>
                            <td class="pro"><i class="bi bi-check-circle-fill"></i></td>
                            <td><i class="bi bi-check-circle"></i></td>
                            <td>—</td>
                        </tr>
                        <tr>
                            <td>Multi-Client Support</td>
                            <td class="pro"><i class="bi bi-check-circle-fill"></i></td>
                            <td><i class="bi bi-check-circle"></i></td>
                            <td>—</td>
                        </tr>
                        <tr class="price-row">
                            <td>Cost Per Month</td>
                            <td class="pro price">$14.97+</td>
                            <td>$79–299</td>
                            <td>Free</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </section>

@endsection
@push('scripts')
    <!-- BOOTSTRAP LINK -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <!--============ swiper js functionality ================-->
    <script>
        const swiper = new Swiper(".featureSwiper", {
            loop: true,
            speed: 6000,
            slidesPerView: 4,
            spaceBetween: 20,

            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                reverseDirection: true,
                pauseOnMouseEnter: true
            },

            allowTouchMove: true,

            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                576: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 4
                }
            }
        });
    </script>
    <script>
        function goToStep2() {
            document.getElementById("step1Form").classList.add("d-none");
            document.getElementById("step2Form").classList.remove("d-none");

            document.getElementById("step1Indicator").classList.remove("active");
            document.getElementById("step2Indicator").classList.add("active");
        }

        function backToStep1() {
            document.getElementById("step2Form").classList.add("d-none");
            document.getElementById("step1Form").classList.remove("d-none");

            document.getElementById("step2Indicator").classList.remove("active");
            document.getElementById("step1Indicator").classList.add("active");
        }

        function openVerifyModal() {
            document.getElementById("verifyModal").classList.remove("d-none");
        }

        function closeVerifyModal() {
            document.getElementById("verifyModal").classList.add("d-none");
        }
    </script>
@endpush
