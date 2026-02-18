 <!--==================Header section area ==================-->
    <header>
        <!--  Premium Navbar -->
        <nav class="navbar navbar-expand-lg premium-navbar sticky-top">
            <div class="container">

                <!--  Brand / Logo -->
                <a class="navbar-brand d-flex align-items-center gap-2" href="#">

                    <img src="{{ asset('assets/images/webImg/nav-logo.png') }}" alt="header-logo" style="width: 100%; height: 80px;">
                </a>

                <!--  Mobile toggler -->
                <button class="navbar-toggler premium-toggler" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#mobileMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!--  Desktop Menu -->
                <div class="collapse navbar-collapse">

                    <!-- Center Links -->
                    <ul class="navbar-nav mx-auto gap-lg-4">
                        <li class="nav-item"><a class="nav-link nav-premium active" href="{{ route('home') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link nav-premium" href="{{ route('features') }}">Features</a></li>
                        <li class="nav-item"><a class="nav-link nav-premium" href="{{ route('pricing') }}">Pricing</a></li>
                        <li class="nav-item"><a class="nav-link nav-premium" href="{{ route('works') }}">Works</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-premium dropdown-toggle" href="./services.html" role="button"
                                data-bs-toggle="dropdown">
                                Services
                            </a>

                            <ul class="dropdown-menu premium-dropdown-menu">

                                <!-- Accounts -->
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        Accounts
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item"
                                                href="{{ route('all-account') }}">All Account</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('savings-accounts') }}">Savings
                                                Account</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('current-accounts') }}">Current
                                                Account</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('fixed-deposit') }}">Fixed Deposit</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('salary-account') }}">Salary
                                                Account</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('nri-account') }}">NRI Account</a></li>
                                    </ul>
                                </li>

                                <!-- Cards -->
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        Cards
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('all-card') }}">All
                                                Card</a></li>
                                        <li><a class="dropdown-item" href="#">Credit Card</a></li>
                                        <li><a class="dropdown-item" href="#">Debit Card</a></li>
                                    </ul>
                                </li>

                                <!-- Loans -->
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        Loans
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('home-loan') }}">Home
                                                Loan</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('personal-loan') }}">Personal Loan</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('vehicle-loan') }}">Vehicle Loan</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('education-loan') }}">Education Loan</a>
                                        </li>
                                        <li><a class="dropdown-item" href="{{ route('gold-loan') }}">Gold
                                                Loan</a></li>
                                    </ul>
                                </li>

                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link nav-premium dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Apply Now
                            </a>

                            <ul class="dropdown-menu premium-dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('home-loan') }}">Home
                                        Loan</a></li>
                                <li><a class="dropdown-item" href="{{ route('personal-loan') }}">Personal
                                        Loan</a></li>
                                <li><a class="dropdown-item" href="{{ route('vehicle-loan') }}">Vehicle
                                        Loan</a></li>
                                <li><a class="dropdown-item"
                                        href="{{ route('education-loan') }}">Education Loan</a></li>
                                <li><a class="dropdown-item" href="{{ route('gold-loan') }}">Gold
                                        Loan</a></li>
                            </ul>
                        </li>
                    </ul>

                    <!-- Right Action -->
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('login') }}" class="nav-signin">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-premium">Get Started</a>
                    </div>
                </div>

            </div>
        </nav>

        <!-- Offcanvas Mobile Menu -->
        <div class="offcanvas offcanvas-end premium-offcanvas" tabindex="-1" id="mobileMenu">
            <div class="offcanvas-header border-bottom border-light border-opacity-10">
                <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                    <img src="{{ asset('assets/images/webImg/nav-logo.png') }}" alt="header-logo" style="height:80px;">
                </a>
                <button type="button" class="btn-close btn-close-white me-3" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">

                <!-- NORMAL LINKS -->
                <ul class="navbar-nav gap-2 mb-2">
                    <li class="nav-item"><a class="nav-link nav-premium active" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link nav-premium" href="{{ route('features') }}">Features</a></li>
                    <li class="nav-item"><a class="nav-link nav-premium" href="{{ route('pricing') }}">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link nav-premium" href="{{ route('works') }}">Works</a></li>
                </ul>

                <!-- MAIN ACCORDION -->
                <div class="accordion accordion-flush" id="mobileAccordion">

                    <!-- SERVICES -->
                    <div class="accordion-item bg-transparent border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white" type="button"
                                data-bs-toggle="collapse" data-bs-target="#servicesAcc">
                                Services
                            </button>
                        </h2>

                        <div id="servicesAcc" class="accordion-collapse collapse">
                            <div class="accordion-body pt-0">

                                <!-- MINI ACCORDION -->
                                <div class="accordion accordion-flush ms-3" id="servicesMini">

                                    <!-- ACCOUNTS -->
                                    <div class="accordion-item bg-transparent border-0">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed bg-transparent text-white"
                                                type="button" data-bs-toggle="collapse" data-bs-target="#accountsAcc">
                                                Accounts
                                            </button>
                                        </h2>
                                        <div id="accountsAcc" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                <a class="nav-link nav-premium"
                                                    href="{{ route('all-account') }}">All Account</a>
                                                <a class="nav-link nav-premium"
                                                    href="{{ route('savings-accounts') }}">Savings
                                                    Account</a>
                                                <a class="nav-link nav-premium" href="{{ route('current-accounts') }}">Current Account</a>
                                                <a class="nav-link nav-premium" href="{{ route('fixed-deposit') }}">Fixed Deposit</a>
                                                <a class="nav-link nav-premium" href="{{ route('salary-account') }}">Salary Account</a>
                                                <a class="nav-link nav-premium" href="{{ route('nri-account') }}">NRI Account</a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- CARDS -->
                                    <div class="accordion-item bg-transparent border-0">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed bg-transparent text-white"
                                                type="button" data-bs-toggle="collapse" data-bs-target="#cardsAcc">
                                                Cards
                                            </button>
                                        </h2>
                                        <div id="cardsAcc" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                <a class="nav-link nav-premium"
                                                    href="{{ route('all-card') }}">All Card</a>
                                                <a class="nav-link nav-premium" href="#">Credit Card</a>
                                                <a class="nav-link nav-premium" href="#">Debit Card</a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- LOANS -->
                                    <div class="accordion-item bg-transparent border-0">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed bg-transparent text-white"
                                                type="button" data-bs-toggle="collapse" data-bs-target="#loansAcc">
                                                Loans
                                            </button>
                                        </h2>
                                        <div id="loansAcc" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                <a class="nav-link nav-premium" href="{{ route('home-loan') }}">Home Loan</a>
                                                <a class="nav-link nav-premium" href="{{ route('personal-loan') }}">Personal Loan</a>
                                                <a class="nav-link nav-premium" href="{{ route('vehicle-loan') }}">Vehicle Loan</a>
                                                <a class="nav-link nav-premium" href="{{ route('education-loan') }}">Education Loan</a>
                                                <a class="nav-link nav-premium" href="{{ route('gold-loan') }}">Gold Loan</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- APPLY NOW -->
                    <div class="accordion-item bg-transparent border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white" type="button"
                                data-bs-toggle="collapse" data-bs-target="#applyAcc">
                                Apply Now
                            </button>
                        </h2>
                        <div id="applyAcc" class="accordion-collapse collapse">
                            <div class="accordion-body pt-0">
                                <a class="nav-link nav-premium" href="#">Dispute Letters</a>
                                <a class="nav-link nav-premium" href="#">Goodwill Letters</a>
                                <a class="nav-link nav-premium" href="#">Debt Validation</a>
                                <a class="nav-link nav-premium" href="#">Identity Theft</a>
                                <a class="nav-link nav-premium" href="#">Cease & Desist</a>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- BUTTONS -->
                <div class="mt-4 d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-premium w-100">Get Started</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light w-100 rounded-pill py-2 fw-bold">
                        Sign In
                    </a>
                </div>

            </div>
        </div>

    </header>