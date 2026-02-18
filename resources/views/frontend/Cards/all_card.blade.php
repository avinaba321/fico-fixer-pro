@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – All Card')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/AllPagesCss/serviceCss/allCards.css') }}">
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
                            <h1 class="breadcrumb-title">All Card</h1>
                        </div>
                    </div>

                    <!-- RIGHT BREADCRUMB -->
                    <div class="col-lg-6 mt-3 mt-lg-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-nav justify-content-lg-end justify-content-center">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="#">Services</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    All Card
                                </li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </section>


        <!--=================== all card section area ==================-->

        <section class="allCard-section">
            <div class="container py-5">

                <h2 class="section-title text-center mb-4">Best Credit Cards for You</h2>

                <!-- NAV TABS -->
                <ul class="nav nav-tabs justify-content-center mb-5" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all">All</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#rewards">Rewards</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#cashback">Cashback</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#travel">Travel</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#business">Business</button>
                    </li>
                </ul>

                <!-- TAB CONTENT -->
                <div class="tab-content">

                    <!-- ALL -->
                    <div class="tab-pane fade show active" id="all">

                        <div class="credit-card">
                            <div class="card-left">
                                <img src="{{ asset('assets/images/bankcard/card-1.jpg') }}">
                            </div>
                            <div class="card-right">
                                <span class="badge-tag">Rewards</span>
                                <h5>Platinum Credit Card</h5>
                                <p>Premium lifestyle & reward benefits.</p>

                                <div class="features">
                                    <div>✓ Zero joining fee</div>
                                    <div>✓ 5X reward points</div>
                                    <div>✓ Airport lounge access</div>
                                </div>

                                <div class="mt-3">
                                <a href="{{ route('contact') }}" class="btn btn-premium mt-3">Apply Now</a>
                                </div>
                            </div>
                        </div>

                        <div class="credit-card">
                            <div class="card-left">
                                <img src="{{ asset('assets/images/bankcard/card-2.jpg') }}">
                            </div>
                            <div class="card-right">
                                <span class="badge-tag">Cashback</span>
                                <h5>MoneyBack Credit Card</h5>
                                <p>Earn cashback on daily spends.</p>

                                <div class="features">
                                    <div>✓ 5% cashback</div>
                                    <div>✓ Fuel surcharge waiver</div>
                                    <div>✓ Shopping discounts</div>
                                </div>

                                <div class="mt-3">
                                <a href="{{ route('contact') }}" class="btn btn-premium mt-3">Apply Now</a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- REWARDS -->
                    <div class="tab-pane fade" id="rewards">
                        <div class="credit-card">
                            <div class="card-left">
                                <img src="{{ asset('assets/images/bankcard/card-3.jpg') }}">
                            </div>
                            <div class="card-right">
                                <span class="badge-tag">Rewards</span>
                                <h5>Rewards Plus Card</h5>
                                <p>Earn points on every transaction.</p>
                                <a href="{{ route('contact') }}" class="btn btn-premium mt-3">Apply Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- CASHBACK -->
                    <div class="tab-pane fade" id="cashback">
                        <div class="credit-card">
                            <div class="card-left">
                                <img src="{{ asset('assets/images/bankcard/card-4.jpg') }}">
                            </div>
                            <div class="card-right">
                                <span class="badge-tag">Cashback</span>
                                <h5>Cashback Saver Card</h5>
                                <p>Best cashback card for everyday use.</p>
                                <a href="{{ route('contact') }}" class="btn btn-premium mt-3">Apply Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- TRAVEL -->
                    <div class="tab-pane fade" id="travel">
                        <div class="credit-card">
                            <div class="card-left">
                                <img src="{{ asset('assets/images/bankcard/card-5.jpg') }}">
                            </div>
                            <div class="card-right">
                                <span class="badge-tag">Travel</span>
                                <h5>Travel Elite Card</h5>
                                <p>Designed for frequent travelers.</p>
                                <a href="{{ route('contact') }}" class="btn btn-premium mt-3">Apply Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- BUSINESS -->
                    <div class="tab-pane fade" id="business">
                        <div class="credit-card">
                            <div class="card-left">
                                <img src="{{ asset('assets/images/bankcard/card-6.png') }}">
                            </div>
                            <div class="card-right">
                                <span class="badge-tag">Business</span>
                                <h5>Corporate Credit Card</h5>
                                <p>Manage business expenses smartly.</p>
                                <a href="{{ route('contact') }}" class="btn btn-premium mt-3">Apply Now</a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

@endsection
@push('scripts')
    
@endpush