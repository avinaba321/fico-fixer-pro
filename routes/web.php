<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.Home.home');
})->name('home');

Route::get('/features', function () {
    return view('frontend.Features.features');
})->name('features');

Route::get('/pricing', function () {
    return view('frontend.Pricing.pricing');
})->name('pricing');


Route::get('/works', function () {
    return view('frontend.Works.works');
})->name('works');

Route::get('/contact', function () {
    return view('frontend.Contact.contact');
})->name('contact');

Route::get('/check_eligible', function () {
    return view('frontend.CheckEligible.check_eligible');
})->name('check-eligible');

Route::get('/pincode_verification', function () {
    return view('frontend.PincodeVerification.pincode_verification');
})->name('pincode-verification');

Route::get('/personal_details', function () {
    return view('frontend.PersonalDetails.personal_details');
})->name('personal-details');


Route::get('/services/all_account', function () {
    return view('frontend.Accounts.all_account');
})->name('all-account');

Route::get('/services/savings_account', function () {
    return view('frontend.Accounts.savings_accounts');
})->name('savings-accounts');

Route::get('/services/current_account', function () {
    return view('frontend.Accounts.current_account');
})->name('current-accounts');

Route::get('/services/fixed_deposit', function () {
    return view('frontend.Accounts.fixed_deposit');
})->name('fixed-deposit');

Route::get('/services/salary_account', function () {
    return view('frontend.Accounts.salary_account');
})->name('salary-account');

Route::get('/services/nri_account', function () {
    return view('frontend.Accounts.nri_account');
})->name('nri-account');

Route::get('/cards/all_card', function () {
    return view('frontend.Cards.all_card');
})->name('all-card');


Route::get('/loans/home_loan', function () {
    return view('frontend.Loans.home_loan');
})->name('home-loan');

Route::get('/loans/personal_loan', function () {
    return view('frontend.Loans.personal_loan');
})->name('personal-loan');

Route::get('/loans/vehicle_loan', function () {
    return view('frontend.Loans.vehicle_loan');
})->name('vehicle-loan');

Route::get('/loans/education_loan', function () {
    return view('frontend.Loans.education_loan');
})->name('education-loan');

Route::get('/loans/gold_loan', function () {
    return view('frontend.Loans.gold_loan');
})->name('gold-loan');


Route::get('/login', function () {
    return view('Auth.login');
})->name('login');

Route::get('/register', function () {
    return view('Auth.register');
})->name('register');

Route::get('/forgot_password', function () {
    return view('Auth.forgot_password');
})->name('forgot-password');

Route::get('/verify', function () {
    return view('Auth.verify');
})->name('verify');

Route::get('/reset_password', function () {
    return view('Auth.reset_password');
})->name('reset-password');

