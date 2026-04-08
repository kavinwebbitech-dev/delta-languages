@extends('frontend.layout.app')
@section('content')
    <div class="custom-cursor">

        <div class="custom-cursor__cursor"></div>
        <div class="custom-cursor__cursor-two"></div>

        <div class="page-wrapper">
            <section class="page-header">
                <div class="page-header__bg"
                    style="background-image: url({{ asset('assets/images/new-images/banner/banner-3.jpg') }});">
                </div>
                <div class="container">
                    <div class="page-header__inner">
                        <h3>{{ __('general.why_us') }}</h3>
                        <div class="thm-breadcrumb__inner">
                            <ul class="thm-breadcrumb list-unstyled">
                                <li><a href="{{ route('home') }}">{{ __('general.menu1') }}</a></li>
                                <li><span class="icon-arrow-angle-pointing-to-right"></span></li>
                                <li>{{ __('general.why_us') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <div class="faq-one why-us">
                <div class="row align-items-center">
                    <div class="col-xl-12">
                        <div class="faq-one__left">
                            <div class="container">
                                <div class="">
                                    <p class="about-one__text mb-4 text-dark">{{ __('general.whyus_intro') }}</p>
                                </div>
                            </div>
                            <div class="why-alt">
                                <div class="container">
                                    <!-- 01 -->
                                    <div class="why-row">
                                        <div class="why-text">
                                            <h3>01. {{ __('general.whyus_1_title') }}</h3>
                                            <p>
                                                {{ __('general.whyus_1_text') }}
                                            </p>
                                        </div>
                                        <div class="hexagon">
                                            <img src="{{ asset('assets/images/new-images/on-time.jpg') }}" alt="">
                                            <div class="star-shape"></div>
                                        </div>
                                    </div>
                                    <!-- 02 -->
                                    <div class="why-row reverse">
                                        <div class="why-text">
                                            <h3>02. {{ __('general.whyus_2_title') }}</h3>
                                            <p>
                                                {{ __('general.whyus_2_text') }}
                                            </p>
                                        </div>
                                        <div class="hexagon">
                                            <img src="{{ asset('assets/images/new-images/cost.jpg') }}" alt="">
                                            <div class="star-shape"></div>
                                        </div>
                                    </div>
                                    <!-- 03 -->
                                    <div class="why-row">
                                        <div class="why-text">
                                            <h3>03. {{ __('general.whyus_3_title') }}</h3>
                                            <p>
                                                {{ __('general.whyus_3_text') }}
                                            </p>
                                        </div>
                                        <div class="hexagon">
                                            <img src="{{ asset('assets/images/new-images/quality.jpg') }}" alt="">
                                            <div class="star-shape"></div>
                                        </div>
                                    </div>
                                    <!-- 04 -->
                                    <div class="why-row reverse">
                                        <div class="why-text">
                                            <h3>04. {{ __('general.whyus_4_title') }}</h3>
                                            <p>
                                                {{ __('general.whyus_4_text') }}
                                            </p>
                                        </div>
                                        <div class="hexagon">
                                            <img src="{{ asset('assets/images/new-images/mature-chain.jpg') }}"alt="">
                                            <div class="star-shape"></div>
                                        </div>
                                    </div>
                                    <!-- 05 -->
                                    <div class="why-row">
                                        <div class="why-text">
                                            <h3>05. {{ __('general.whyus_5_title') }}</h3>
                                            <p>
                                                {{ __('general.whyus_5_text') }}
                                            </p>
                                        </div>
                                        <div class="hexagon">
                                            <img src="{{ asset('assets/images/new-images/globe.jpg') }}" alt="">
                                            <div class="star-shape"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="process-section mb-5">
                <div class="container">
                    <div class="section-title__tagline-box text-center">
                        <h2 class="section-title mb-2 text-white">{{ __('general.whyus_process_title') }}</h2>
                        <p>{{ __('general.whyus_process_desc') }}</p>
                    </div>

                    <div class="process-wrapper">
                        <div class="process-step">
                            <div class="step-number">01</div>
                            <h3>{{ __('general.process_1_title') }}</h3>
                            <p>{{ __('general.process_1_text') }}</p>

                        </div>

                        <div class="process-step">
                            <div class="step-number">02</div>
                            <h3>{{ __('general.process_2_title') }}</h3>
                            <p>{{ __('general.process_2_text') }}</p>

                        </div>

                        <div class="process-step">
                            <div class="step-number">03</div>
                            <h3>{{ __('general.process_3_title') }}</h3>
                            <p>{{ __('general.process_3_text') }}</p>
                        </div>

                        <div class="process-step">
                            <div class="step-number">04</div>
                            <h3>{{ __('general.process_4_title') }}</h3>
                            <p>{{ __('general.process_4_text') }}</p>

                        </div>

                        <div class="process-step">
                            <div class="step-number">05</div>
                            <h3>{{ __('general.process_5_title') }}</h3>
                            <p>{{ __('general.process_5_text') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <script>
                const cards = document.querySelectorAll('.feature-card');
                window.addEventListener('scroll', () => {
                    cards.forEach(card => {
                        const position = card.getBoundingClientRect().top;
                        const screenHeight = window.innerHeight;

                        if (position < screenHeight - 100) {
                            card.style.opacity = "1";
                            card.style.transform = "translateY(0)";
                        }
                    });
                });

                cards.forEach(card => {
                    card.style.opacity = "0";
                    card.style.transform = "translateY(40px)";
                    card.style.transition = "all 0.6s ease";
                });
            </script>
        </div>
    </div>
@endsection
