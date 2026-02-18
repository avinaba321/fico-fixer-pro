@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Contact')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/contact.css') }}">
@endpush
@section('content')
 <!--==================== CARD BREADCRUMB =================-->
        <section class="page-breadcrumb">
            <div class="breadcrumb-bg"></div>

            <div class="container h-100">
                <div class="row h-100 align-items-center">

                    <!-- LEFT TITLE CARD -->
                    <div class="col-lg-6">
                        <div class="breadcrumb-card">
                            <h1 class="breadcrumb-title">Contact Us</h1>
                        </div>
                    </div>

                    <!-- RIGHT BREADCRUMB -->
                    <div class="col-lg-6 mt-3 mt-lg-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-nav justify-content-lg-end justify-content-center">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Contact us
                                </li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </section>
        <!--==================CONTACT US PAGE ===================-->
        <section class="contact-premium">
            <div class="container">
                <div class="row g-0 contact-wrapper">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-6 contact-left">
                        <h2>
                            Get Support for <br>
                            any Queries or Complaints
                        </h2>
                        <p class="contact-subtext">
                            Committed to helping you meet all your banking needs.
                        </p>

                        <div class="contact-info-card">

                            <div class="info-row">
                                <div class="info-icon"><i class="bi bi-geo-alt-fill text-dark"></i></div>
                                <div>
                                    <span>Corporate Office</span>
                                    <p>
                                        141, First Floor, 12 St Roots Terrace,<br>
                                        Los Angeles USA 90010.
                                    </p>
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-icon"><i class="bi bi-alarm-fill text-dark"></i></div>
                                <div>
                                    <span>Office Hours</span>
                                    <p>
                                        Mon – Fri: 9.00am to 5.00pm <br>
                                        <small>[2nd Sat Holiday]</small>
                                    </p>
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-icon"><i class="bi bi-telephone-fill text-dark"></i></div>
                                <div>
                                    <span>Front Desk</span>
                                    <p>
                                        +61 3 8376 6284 <br>
                                        supportyou@finbank.com
                                    </p>
                                </div>
                            </div>

                        </div>

                        <div class="contact-footer">
                            <span>↓ Customer Care</span>
                            <div class="social-icons">
                                <a href="#">○</a>
                                <a href="#">○</a>
                                <a href="#">○</a>
                                <a href="#">○</a>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT FORM -->
                    <div class="col-lg-6 contact-right">
                        <form>

                            <label>Name</label>
                            <input type="text" class="form-control" placeholder="XXXXX">

                            <label>Email Address</label>
                            <input type="email" class="form-control">

                            <label>Ph. Num</label>
                            <input type="text" class="form-control">

                            <label>Subject</label>
                            <input type="text" class="form-control" placeholder="Subject">

                            <label>Message</label>
                            <textarea class="form-control" rows="4"></textarea>

                            <button class="btn contact-btn">
                                Send A Message
                            </button>

                        </form>
                    </div>

                </div>
            </div>
        </section>
@endsection