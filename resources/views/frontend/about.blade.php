@extends('frontend.layout.app')
@section('content')
    <div class="custom-cursor">
        <div class="custom-cursor__cursor"></div>
        <div class="custom-cursor__cursor-two"></div>


        <div class="page-wrapper">

            <section class="page-header">
                <div class="page-header__bg" style="background-image: url({{asset('assets/images/new-images/banner/banner-3.jpg')}});">
                </div>
                <div class="container">
                    <div class="page-header__inner">
                        <h3>{{ __('general.about_us') }}</h3>
                        <div class="thm-breadcrumb__inner">
                            <ul class="thm-breadcrumb list-unstyled">
                                <li><a href="{{ route('home') }}">{{ __('general.menu1') }}</a></li>
                                <li><span class="icon-arrow-angle-pointing-to-right"></span></li>
                                <li>{{ __('general.about_us') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!--About -->
            <section class="about-one py-5">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="about-one__left">
                                <div class="section-title text-left sec-title-animation animation-style2 text-start">
                                    <div class="section-title__tagline-box">
                                        <!-- <span class="section-title__tagline">About Us</span> -->
                                    </div>
                                    <h2 class="section-title__title">{{ __('general.about_title_new') }}</h2>
                                </div>
                                <p class="about-one__text mb-4 text-dark">{{ __('general.about_p1') }} </p>
                                <p class="about-one__text mb-4 text-dark">{{ __('general.about_p2') }}</p>
                                <p class="about-one__text mb-4 text-dark">{{ __('general.about_p3') }}</p>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="w-100 about-img">
                                <img class="w-100" src="{{ asset('assets/images/new-images/about-2.jpg') }}"
                                    alt="">
                            </div>
                            <!-- <div class="about-one__video-link">
                                                <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                                                    <div class="about-one__video-icon">
                                                        <span class="fa fa-play"></span>
                                                        <i class="ripple"></i>
                                                    </div>
                                                </a>
                                            </div> -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- Vision mission -->
            <section class="counter-one vision-mission pt-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-md-6 col-12 mb-md-0 mb-4">
                                    <div class="vision-content">
                                        <div class="content">
                                            <div class="main-icon">
                                                <img src="{{asset('assets/images/new-images/vision.png')}}" />
                                            </div>
                                            <div>
                                                <h4>{{ __('general.vision') }}</h4>
                                                <p>{{ __('general.vision_text') }}</p>
                                            </div>
                                        </div>
                                        <span class="circle-before"></span>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="vision-content">
                                        <div class="content">
                                            <div class="main-icon">
                                                <img src="{{asset('assets/images/new-images/mission.png')}}" />
                                            </div>
                                            <div>
                                                <h4>{{ __('general.mission') }}</h4>
                                                <p>{{ __('general.mission_text') }}</p>
                                            </div>
                                        </div>
                                        <span class="circle-before"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- What we do -->
            <section class="what-we-do">
                <div class="container">
                    <div class="section-title text-left sec-title-animation animation-style2 text-sat">
                        <h2 class="section-title__title">{{ __('general.what_we_do_title') }}</h2>
                    </div>
                    <div class="content-box">
                        <div class="content-item">
                            <div>
                                <i class="fa-solid fa-industry"></i>
                            </div>
                            <p>{{ __('general.what_we_do_1') }}</p>
                        </div>
                        <div class="content-item">
                            <div>
                                <i class="fa-solid fa-gears"></i>
                            </div>
                            <p>{{ __('general.what_we_do_2') }}</p>
                        </div>
                        <div class="content-item">
                            <div>
                                <i class="fa-solid fa-network-wired"></i>
                            </div>
                            <p>{{ __('general.what_we_do_3_full') }}</p>
                        </div>
                        <div class="content-item">
                            <div>
                                <i class="fa-solid fa-bullseye"></i>
                            </div>
                            <p class="focus-text">{{ __('general.what_we_do_4') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="capabilities-section-2">
                <div class="container">
                    <div class="section-title text-left sec-title-animation animation-style2 text-sat">
                        <h2 class="section-title__title mt-0 text-white">{{ __('general.capabilities_title') }}</h2>
                    </div>

                    <div class="capabilities-wrapper">
                        <div class="cap-card">
                            <h3>{{ __('general.cap1_title') }}</h3>
                            <p>{{ __('general.cap1_text_full') }}</p>
                        </div>

                        <div class="cap-card">
                            <h3>{{ __('general.cap2_title') }}</h3>
                            <p>{{ __('general.cap2_text_full') }}</p>
                        </div>

                        <div class="cap-card">
                            <h3>{{ __('general.cap3_title') }}</h3>
                            <p>{{ __('general.cap3_text_full') }}</p>
                        </div>

                        <div class="cap-card">
                            <h3>{{ __('general.cap4_title') }}</h3>
                            <p>{{ __('general.cap4_text_full') }}</p>
                        </div>

                        <div class="cap-card">
                            <h3>{{ __('general.cap5_title') }}</h3>
                            <p>{{ __('general.cap5_text_full') }}</p>
                        </div>
                        <div class="cap-card">
                            <h3>{{ __('general.cap6_title_full') }}</h3>
                            <p>{{ __('general.cap6_text_full') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- We Emphasize -->
            <section class="project-two">
                <div class="project-two__shape-1 rotate-me">
                    <img src="assets/images/shapes/project-two-shape-1.png" alt="">
                </div>
                <div class="container">
                    <div class="section-title text-center sec-title-animation animation-style1">
                        <h2 class="section-title__title">{{ __('general.emphasize_title') }}</h2>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/milling-machine.jpg')}}" alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/milling-machine.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.procure_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.procure_title') }}
                                        </h3>
                                        <p>{{ __('general.procure_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/lathe-machine.jpg')}}" alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/lathe-machine.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.deliver_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.deliver_title') }}
                                        </h3>
                                        <p>{{ __('general.deliver_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/router-machine.jpg')}}" alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/router-machine.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.customer_first') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.customer_first') }}
                                        </h3>
                                        <p>{{ __('general.customer_first_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/cnc-laser-cutting.jpg')}}" alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/cnc-laser-cutting.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.partner_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.partner_title') }}
                                        </h3>
                                        <p>{{ __('general.partner_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/CNC-milling-machine.jpg')}}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/CNC-milling-machine.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.supply_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.supply_title') }}
                                        </h3>
                                        <p>{{ __('general.supply_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/c-type-bed-structure.jpg')}}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/c-type-bed-structure.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.sourcing_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.sourcing_title') }}
                                        </h3>
                                        <p>{{ __('general.sourcing_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/cnc-plasma-cutting.jpg')}}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/cnc-plasma-cutting.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.collaboration_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.collaboration_title') }}
                                        </h3>
                                        <p>{{ __('general.collaboration_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{asset('assets/images/new-images/machines/drilling-machine.jpg')}}" alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{asset('assets/images/new-images/machines/drilling-machine.jpg')}}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.reliability_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.reliability_title') }}
                                        </h3>
                                        <p>{{ __('general.reliability_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
