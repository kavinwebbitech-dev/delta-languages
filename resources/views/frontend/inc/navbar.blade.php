    <?php
    
    if (LaravelLocalization::getCurrentLocale()) {
        $lang = LaravelLocalization::getCurrentLocale();
    } else {
        $lang = 'en';
    }
    ?>

    <header class="main-header">
        <div class="main-menu__top">
            <div class="main-menu__top-inner">
                <div class="container">
                    <div class="d-flex align-items-center flex-wrap justify-content-between">

                        <!-- Contact -->
                        <ul class="list-unstyled main-menu__contact-list d-lg-flex d-none">
                            <li>
                                <div class="icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="text">
                                    <p>
                                        <a href="mailto:{{ __('general.email') }}">
                                            {{ __('general.email') }}
                                        </a>
                                    </p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="text">
                                    <p>
                                        <a href="https://maps.app.goo.gl/GpyS14gHB6VUn1cq6" target="_blank">
                                            {{ __('general.address') }}
                                        </a>
                                    </p>
                                </div>
                            </li>
                        </ul>

                        <!-- Language Switch -->
                        <div class="language-dropdown ms-auto">
                            <button class="lang-btn">
                                <i class="fa-solid fa-chevron-down"></i>
                                {{ strtoupper(app()->getLocale()) }}
                            </button>

                            <div class="lang-menu">
                                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                                        class="{{ app()->getLocale() == $localeCode ? 'active-lang' : '' }} d-flex align-items-center gap-2">

                                        <img src="{{ asset('assets/images/flags/' . $localeCode . '.png') }}"
                                            alt="{{ $localeCode }}" width="20" height="14">

                                        {{-- {{ $properties['name'] }} --}}
                                        {{ strtoupper($localeCode) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Main Menu -->
        <nav class="main-menu">
            <div class="main-menu__wrapper">
                <div class="container">
                    <div class="main-menu__wrapper-inner ps-0">

                        <!-- Logo -->
                        <div class="main-menu__left">
                            <div class="main-menu__logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('assets/images/new-images/logo.png') }}" alt="">
                                </a>
                            </div>
                        </div>

                        <!-- Menu -->
                        <div class="main-menu__main-menu-box me-2">
                            <a href="#" class="mobile-nav__toggler">
                                <i class="fa fa-bars"></i>
                            </a>

                            <ul class="main-menu__list">

                                <li class="{{ request()->routeIs('home') ? 'current' : '' }}">
                                    <a href="{{ route('home') }}">
                                        {{ __('general.menu1') }}
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('about') ? 'current' : '' }}">
                                    <a href="{{ route('about') }}">
                                        {{ __('general.menu2') }}
                                    </a>
                                </li>

                                <li class="dropdown">
                                    <a href="#">
                                        {{ __('general.menu3') }}
                                        <i class="fas fa-chevron-down dropdown-icon d-lg-block d-none"></i>
                                    </a>

                                    <ul class="shadow-box">
                                        <li class="{{ request()->routeIs('customer') ? 'current' : '' }}">
                                            <a href="{{ route('customer') }}">
                                                {{ __('general.customer') }}
                                                <i class="fas fa-chevron-right sub-arrow"></i>
                                            </a>
                                        </li>
                                        <li class="{{ request()->routeIs('supplier') ? 'current' : '' }}">
                                            <a href="{{ route('supplier') }}">
                                                {{ __('general.supplier') }}
                                                <i class="fas fa-chevron-right sub-arrow"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </li>


                                <li class="{{ request()->routeIs('why-us') ? 'current' : '' }}" >
                                    <a href="{{ route('why-us') }}">
                                        {{ __('general.why_us') }}
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('contact') ? 'current' : '' }}">
                                    <a href="{{ route('contact') }}">
                                        {{ __('general.menu10') }}
                                    </a>
                                </li>

                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Sticky Header -->
    <div class="stricky-header stricked-menu main-menu">
        <div class="sticky-header__content"></div>
    </div>
