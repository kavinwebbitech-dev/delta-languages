@extends('frontend.layout.app')
@section('content')
    <?php
    if (LaravelLocalization::getCurrentLocale()) {
        $lang = LaravelLocalization::getCurrentLocale();
    } else {
        $lang = 'en';
    }
    ?>
    <div class="custom-cursor">

        <div class="custom-cursor__cursor"></div>
        <div class="custom-cursor__cursor-two"></div>

        <div class="chat-icon">
            <a href="javascript:void(0)" class="chat-toggler">
                {{-- <span class="chat-content">Get a Quote <i class="fa-solid fa-arrow-down"></i></span> --}}
                <span class="chat-content">
                    {{ __('general.get_quote') }} <i class="fa-solid fa-arrow-down"></i>
                </span>
            </a>
        </div>

        <!-- <div class="chat-icon"><button type="button" class="chat-toggler"><i class="fa fa-comment"></i></button></div> -->

        <!--Chat Popup-->
        <div id="chat-popup" class="chat-popup">
            <div class="popup-inner">
                <div class="close-chat"><i class="fa fa-times"></i></div>
                <div class="chat-form">
                    <p>{{ __('general.chat_desc') }}</p>
                    <form id="quick-contact-form" method="POST" action="javascript:void(0)">
                        @csrf

                        <div class="form-group">
                            <input type="text" name="name" placeholder="{{ __('general.your_name') }}" required>
                        </div>

                        <div class="form-group">
                            <input type="email" name="email" placeholder="{{ __('general.your_email') }}" required>
                        </div>

                        <div class="form-group">
                            <textarea name="message" placeholder="{{ __('general.your_text') }}" required></textarea>
                        </div>

                        <div class="form-group message-btn">
                            <button type="submit" class="thm-btn">
                                {{ __('general.submit_now') }}
                                <span class="fas fa-arrow-right"></span>
                            </button>
                        </div>

                        <div class="result"></div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Start sidebar widget content -->
        <div class="xs-sidebar-group info-group info-sidebar">
            <div class="xs-overlay xs-bg-black"></div>
            <div class="xs-sidebar-widget">
                <div class="sidebar-widget-container">
                    <div class="widget-heading">
                        <a href="#" class="close-side-widget">X</a>
                    </div>
                    <div class="sidebar-textwidget">
                        <div class="sidebar-info-contents">
                            <div class="content-inner">
                                <div class="logo">
                                    <a href="{{ route('home') }}"><img
                                            src="{{ asset('assets/images/resources/logo-2.png') }}" alt="" /></a>
                                </div>
                                <div class="content-box">
                                    <h4>{{ __('general.about_us') }}</h4>
                                    <div class="inner-text">
                                        <p>{{ __('general.about_text') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="form-inner">
                                    <h4>{{ __('general.get_free_quote') }}</h4>
                                    <form
                                        action="https://dreamlayout.mnsithub.com/html/itzone/main-html/assets/inc/sendemail.php"
                                        method="POST" class="contact-form-validated">
                                        <div class="form-group">
                                            <input type="text" name="name" placeholder="{{ __('general.name') }}"
                                                required="">
                                        </div>
                                        <div class="form-group">
                                            <input type="email" name="email" placeholder="{{ __('general.email') }}"
                                                required="">
                                        </div>
                                        <div class="form-group">
                                            <textarea name="message" placeholder="{{ __('general.message') }}" required=""></textarea>
                                        </div>
                                        <div class="form-group message-btn">
                                            <button class="thm-btn" data-text="Submit Now +" type="submit"
                                                data-loading-text="Please wait...">{{ __('general.submit_now') }}
                                                <span class="fas fa-arrow-right"></span>
                                            </button>
                                        </div>
                                        <div class="result"></div>
                                    </form>
                                </div>

                                <div class="sidebar-contact-info">
                                    <h4>{{ __('general.contact_info') }}</h4>
                                    <ul class="list-unstyled">
                                        <li>
                                            <span class="icon-pin"></span> {{ __('general.contact_address') }}
                                        </li>
                                        <li>
                                            <span class="icon-call"></span>
                                            <a href="tel:123456789">+1 555-9990-153</a>
                                        </li>
                                        <li>
                                            <span class="icon-email"></span>
                                            <a href="mailto:info@example.com">{{ __('general.contact_email') }}</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="thm-social-link1">
                                    <ul class="social-box list-unstyled">
                                        <li>
                                            <a href="#"><i class="icon-facebook-app-symbol"
                                                    aria-hidden="true"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="icon-twitter" aria-hidden="true"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="icon-linkedin" aria-hidden="true"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="icon-pinterest" aria-hidden="true"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-wrapper">
            <section class="main-slider">
                <div class="main-slider__carousel owl-carousel owl-theme">
                    <div class="item">
                        <img src="{{ asset('assets/images/new-images/banner/banner-3.jpg') }}" />
                    </div>
                    <div class="item">
                        <img src="{{ asset('assets/images/new-images/banner/banner-4.jpg') }}" />
                    </div>
                    <div class="item">
                        <img src="{{ asset('assets/images/new-images/banner/banner-1.jpg') }}" />
                    </div>
                    <div class="item">
                        <img src="{{ asset('assets/images/new-images/banner/banner-2.jpg') }}" />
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
                                        <span class="section-title__tagline">{{ __('general.about_us') }}</span>
                                    </div>
                                    <h2 class="section-title__title">{{ __('general.about_title') }}</h2>
                                </div>
                                <p class="about-one__text mb-4 text-dark"> {{ __('general.about_p1') }}
                                </p>
                                <p class="about-one__text mb-4 text-dark"> {{ __('general.about_p2') }}</p>
                                <div class="about-one__btn-and-client-info">
                                    <div class="about-one__btn-box">
                                        <a href="{{ route('about') }}" class="thm-btn"> {{ __('general.view_more') }}
                                            <span class="fas fa-arrow-right"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="w-100 about-img">
                                <img class="w-100" src="{{ asset('assets/images/new-images/about-2.jpg') }}"
                                    alt="">

                            </div>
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
                                                <img src="{{ asset('assets/images/new-images/vision.png') }}" />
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
                                                <img src="{{ asset('assets/images/new-images/mission.png') }}" />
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

            <section class="project-two">
                <div class="project-two__shape-1 rotate-me">
                    <img src="{{ asset('assets/images/shapes/project-two-shape-1.png') }}" alt="">
                </div>
                <div class="container">
                    <div class="section-title text-center sec-title-animation animation-style1">
                        <h2 class="section-title__title"> {{ __('general.emphasize_title') }}</h2>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/milling-machine.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/milling-machine.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.procure_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.procure_title') }}
                                        </h3>
                                        <p class="project-two__sub-title"> {{ __('general.procure_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/lathe-machine.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/lathe-machine.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.deliver_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.deliver_title') }}
                                        </h3>
                                        <p class="project-two__sub-title">{{ __('general.deliver_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/router-machine.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/router-machine.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.customer_first') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.customer_first') }}
                                        </h3>
                                        <p class="project-two__sub-title">{{ __('general.customer_first_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/cnc-laser-cutting.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/cnc-laser-cutting.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.partner_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.partner_title') }}
                                        </h3>
                                        <p class="project-two__sub-title">{{ __('general.partner_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/CNC-milling-machine.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/CNC-milling-machine.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.supply_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.supply_title') }}
                                        </h3>
                                        <p class="project-two__sub-title">{{ __('general.supply_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/c-type-bed-structure.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/c-type-bed-structure.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.sourcing_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.sourcing_title') }}
                                        </h3>
                                        <p class="project-two__sub-title">{{ __('general.sourcing_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/cnc-plasma-cutting.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/cnc-plasma-cutting.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.collaboration_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.collaboration_title') }}
                                        </h3>
                                        <p class="project-two__sub-title">{{ __('general.collaboration_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                            <div class="project-two__single">
                                <div class="project-two__img-box">
                                    <div class="project-two__img">
                                        <img src="{{ asset('assets/images/new-images/machines/drilling-machine.jpg') }}"
                                            alt="">
                                        <div class="project-two__arrow">
                                            <a href="{{ asset('assets/images/new-images/machines/drilling-machine.jpg') }}"
                                                class="img-popup"><span class="fas fa-arrow-right"></span></a>
                                        </div>
                                        <div class="emphasize-content">
                                            <h4>{{ __('general.reliability_title') }}</h4>
                                        </div>
                                    </div>
                                    <div class="project-two__content">
                                        <h3 class="project-two__title">{{ __('general.reliability_title') }}
                                        </h3>
                                        <p class="project-two__sub-title">{{ __('general.reliability_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section-services">
                <div class="container">
                    <div class="section-title text-center sec-title-animation animation-style1">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">{{ __('general.service_tagline') }}</span>
                        </div>
                        <h2 class="section-title__title">{{ __('general.service_title') }}</h2>
                    </div>

                    <div class="row justify-content-center g-4">
                        <div class="col-md-6 col-lg-5">
                            <div class="service-card">
                                <div class="icon-box">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <h3>{{ __('general.customer_q') }}</h3>
                                <p>{{ __('general.customer_text') }}</p>
                                <a href="{{ route('customer') }}" class="learn-btn">{{ __('general.learn_more') }}</a>
                                <div class="shape"></div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-5">
                            <div class="service-card supplier">
                                <div class="icon-box">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <h3>{{ __('general.supplier_q') }}</h3>
                                <p>{{ __('general.supplier_text') }}
                                </p>
                                <a href="{{ route('supplier') }}" class="learn-btn">{{ __('general.learn_more') }}</a>
                                <div class="shape"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="faq-one why-us" style="margin-bottom: 60px;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-12">
                            <div class="faq-one__left">
                                <div class="section-title text-center sec-title-animation animation-style2">

                                    <h2 class="section-title__title"> {{ __('general.why_us') }}</h2>
                                </div>
                                <p>{{ __('general.why_us_text') }}
                                </p>
                                <div class="about-one__btn-and-client-info text-center">
                                    <div class="about-one__btn-box m-auto mt-4">
                                        <a href="{{ route('why-us') }}" class="thm-btn">{{ __('general.read_more') }}
                                            <span class="fas fa-arrow-right"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </div>
    <script>
        $('#quick-contact-form').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let button = form.find('button[type="submit"]');
            let resultBox = form.find('.result');
            let originalText = button.html();

            resultBox.html('');

            // Loading
            button.prop('disabled', true);
            button.html(
                '<span class="spinner-border spinner-border-sm"></span> {{ __('general.contact_loading') }}');

            let formData = form.serialize();

            $.ajax({
                url: "{{ route('contact.submit2') }}",
                type: "POST",
                data: formData,

                success: function(response) {

                    resultBox.html('<div style="color:green;">' + response.message + '</div>');

                    form[0].reset();

                    // ✅ FIX: Restore button HERE
                    button.prop('disabled', false);
                    button.html(originalText);
                },

                error: function() {

                    resultBox.html('<div style="color:red;">Something went wrong!</div>');

                    // ✅ FIX: Restore button HERE ALSO
                    button.prop('disabled', false);
                    button.html(originalText);
                }
            });
        });
    </script>
@endsection
