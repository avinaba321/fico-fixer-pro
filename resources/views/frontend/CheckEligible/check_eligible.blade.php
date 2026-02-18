@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Check Eligible')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/checkEligible.css') }}">
@endpush
@section('content')
 <section class="employment-premium">
            <div class="container">

                <!-- Header -->
                <div class="row mb-5 align-items-center">
                    <div class="col-lg-8">
                        <span class="step-badge">Step 1 of 3</span>
                        <h2 class="section-title">
                            Choose Your Employment Type
                        </h2>
                        <p class="section-subtitle">
                            This helps us find credit cards that best match your profile.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                        <span class="secure-text">
                            🔒 Secure & RBI Compliant
                        </span>
                    </div>
                </div>

                <!-- Options -->
                <div class="row g-3">

                    <div class="col-lg-4 col-md-6">
                        <label class="employment-option">
                            <input type="radio" name="employment">
                            <div class="option-box">
                                <span class="option-icon"><i class="bi bi-briefcase-fill text-white"></i></span>
                                <div>
                                    <h6 class="text-white">Salaried</h6>
                                    <p class="text-white">Monthly fixed income</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="employment-option">
                            <input type="radio" name="employment">
                            <div class="option-box">
                                <span class="option-icon"><i class="bi bi-building-check text-white"></i></span>
                                <div>
                                    <h6 class="text-white">Business Owner</h6>
                                    <p class="text-white">Own or run a business</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="employment-option">
                            <input type="radio" name="employment">
                            <div class="option-box">
                                <span class="option-icon"><i class="bi bi-heart-pulse-fill text-white"></i></span>
                                <div>
                                    <h6 class="text-white">Self-employed Professional</h6>
                                    <p class="text-white">Doctor, CA, Architect</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="employment-option">
                            <input type="radio" name="employment">
                            <div class="option-box">
                                <span class="option-icon"><i
                                        class="bi bi-wrench-adjustable-circle-fill text-white"></i></span>
                                <div>
                                    <h6 class="text-white">Independent Worker</h6>
                                    <p class="text-white">Driver, technician, vendor</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="employment-option">
                            <input type="radio" name="employment">
                            <div class="option-box">
                                <span class="option-icon"><i class="bi bi-mortarboard-fill text-white"></i></span>
                                <div>
                                    <h6 class="text-white">Student</h6>
                                    <p class="text-white">Currently studying</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="employment-option">
                            <input type="radio" name="employment">
                            <div class="option-box">
                                <span class="option-icon"><i class="bi bi-house-door text-white"></i></span>
                                <div>
                                    <h6 class="text-white">Homemaker / Retired</h6>
                                    <p class="text-white">Non-working individual</p>
                                </div>
                            </div>
                        </label>
                    </div>

                </div>

                <!-- Footer -->
                <div class="row mt-5 align-items-center">
                    <div class="col-md-6 text-white  small">
                        Takes less than 30 seconds
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <a href="{{ route('pincode-verification') }}" class="btn btn-continue">
                            Continue →
                        </a>
                    </div>
                </div>

            </div>
        </section>
@endsection