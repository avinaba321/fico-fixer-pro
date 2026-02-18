@extends('frontend.layouts.app')
@section('title', 'FICO Fixer Pro – Check Eligible')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pinCode.css') }}">
@endpush
@section('content')
 <div class="pin-wrapper">

            <div class="pin-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="pin-title">
                        Enter your current residential pincode
                    </div>
                </div>

                <!-- Input -->
                <div class="input-group mb-4">
                    <span class="input-group-text">
                        <i class="bi bi-geo-alt"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="PIN Code">
                </div>

                <a href="{{ route('personal-details') }}" class="btn btn-continue text-white">
                    Continue
                </a>

            </div>
        </div>
@endsection