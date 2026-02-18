@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Personal Details')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/personalDetails.css') }}">
@endpush
@section('content')
 <div class="wrapper mt-5" style="padding-top: 150px;">
                    <div class="card-box">

                        <div class="title">Enter your personal details</div>

                        <!-- First Name -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="My First Name">
                        </div>

                        <!-- Last Name -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="My Last Name">
                        </div>

                        <!-- Email -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" class="form-control" placeholder="My Email (Required)">
                        </div>

                        <!-- ========== NEW FIELD: CITY ========== -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="bi bi-building"></i>
                            </span>

                            <select class="form-control">
                                <option selected disabled>Select Your City</option>
                                <option>Kolkata</option>
                                <option>Delhi</option>
                                <option>Mumbai</option>
                                <option>Bangalore</option>
                                <option>Chennai</option>
                                <option>Hyderabad</option>
                                <option>Pune</option>
                                <option>Ahmedabad</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <!-- ========== NEW FIELD: GENDER ========== -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="bi bi-gender-ambiguous"></i>
                            </span>

                            <select class="form-control">
                                <option selected disabled>Select Your Gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                                <option>Prefer not to say</option>
                            </select>
                        </div>

                        <p class="info-text mb-2">
                            I hereby appoint Fico-Fixer Pro as my authorised representative to receive my credit
                            information from Experian.
                            <a href="#" class="text-info">More +</a>
                        </p>

                        <p class="text-left mb-3">
                            <input class="form-check-input" type="checkbox" id="wa">
                            <a href="#" class="text-info small">I accept the above terms and condition</a>
                        </p>

                        <!-- WhatsApp consent -->
                        <div class="form-check text-left mb-4">
                            <input class="form-check-input" type="checkbox" id="wa">
                            <label class="form-check-label small">
                                Get updates via <i class="bi bi-whatsapp text-success"></i> Whatsapp
                            </label>
                        </div>

                        <div class="text-center">
                            <a href="./auth/verify.html" class="btn btn-submit text-white">
                                Continue
                            </a>
                        </div>

                    </div>
                </div>
@endsection