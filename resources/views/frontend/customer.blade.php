@extends('frontend.layout.app')
@section('content')
    <div class="custom-cursor">

        <div class="custom-cursor__cursor"></div>
        <div class="custom-cursor__cursor-two"></div>


        <div class="page-wrapper">
            <section class="page-header">
                <div class="page-header__bg"
                    style="background-image: url({{ asset('assets/images/new-images/banner/banner-4.jpg') }});">
                </div>
                <div class="container">
                    <div class="page-header__inner">
                        <h3>{{ __('general.customer_page_title') }}</h3>
                    </div>
                </div>
            </section>

            <section class="customer-service page-top">
                <div class="container">
                    <div class="section-head mb-0">
                        <p>{{ __('general.customer_intro') }}</p>
                    </div>
                </div>
            </section>

            <section class="manufacture-section">
                <div class="container">
                    <div class="manufacture-wrapper">

                        <div class="manufacture-left">
                            <div class="circle">
                                <h2>{{ __('general.manufacturing_title') }}</h2>
                                <p>{{ __('general.manufacturing_desc') }}</p>
                            </div>
                        </div>

                        <div class="manufacture-right">
                            <div class="manufacture-box active"> {{ __('general.manufacture_1') }} </div>
                            <div class="manufacture-box active"> {{ __('general.manufacture_2') }} </div>
                            <div class="manufacture-box active"> {{ __('general.manufacture_3') }} </div>
                            <div class="manufacture-box active"> {{ __('general.manufacture_4') }} </div>
                        </div>
                    </div>
                    <p class="highlight-text text-center mt-5">
                        <b>{{ __('general.manufacturing_highlight') }}</b>
                    </p>
                </div>
            </section>

            <section class="manufacturing-support">
                <div class="support-header">
                    <h2>{{ __('general.support_title') }}</h2>
                </div>
                <div class="support-timeline">
                    <div class="timeline-line"></div>

                    <div class="timeline-item left">
                        <div class="content-box">
                            <h3>{{ __('general.support_1_title') }}</h3>
                            <p>{{ __('general.support_1_text') }}</p>
                        </div>
                        <div class="number">1</div>
                    </div>

                    <div class="timeline-item right">
                        <div class="content-box">
                            <h3>{{ __('general.support_2_title') }}</h3>
                            <p>{{ __('general.support_2_text') }}</p>
                        </div>
                        <div class="number">2</div>
                    </div>
                    <div class="timeline-item left">
                        <div class="content-box">
                            <h3>{{ __('general.support_3_title') }}</h3>
                            <p>{{ __('general.support_3_text') }}</p>
                        </div>
                        <div class="number">3</div>
                    </div>

                    <div class="timeline-item right">
                        <div class="content-box">
                            <h3>{{ __('general.support_4_title') }}</h3>
                            <p>{{ __('general.support_4_text') }}</p>
                        </div>
                        <div class="number">4</div>
                    </div>
                    <div class="timeline-item left">
                        <div class="content-box">
                            <h3>{{ __('general.support_5_title') }}</h3>
                            <p>{{ __('general.support_5_text') }}</p>
                        </div>
                        <div class="number">5</div>
                    </div>

                    <div class="timeline-item right">
                        <div class="content-box">
                            <h3>{{ __('general.support_6_title') }}</h3>
                            <p>{{ __('general.support_6_text') }}</p>
                        </div>
                        <div class="number">6</div>
                    </div>
                    <div class="timeline-item left">
                        <div class="content-box">
                            <h3>{{ __('general.support_7_title') }}</h3>
                            <p>{{ __('general.support_7_text') }}</p>
                        </div>
                        <div class="number">7</div>
                    </div>

                    <div class="timeline-item right">
                        <div class="content-box">
                            <h3>{{ __('general.support_8_title') }}</h3>
                            <p>{{ __('general.support_8_text') }}</p>
                        </div>
                        <div class="number">8</div>
                    </div>
                    <div class="timeline-item left">
                        <div class="content-box">
                            <h3>{{ __('general.support_9_title') }}</h3>
                            <p>{{ __('general.support_9_text') }}</p>
                        </div>
                        <div class="number">9</div>
                    </div>

                    <div class="timeline-item right">
                        <div class="content-box">
                            <h3>{{ __('general.support_10_title') }}</h3>
                            <p>{{ __('general.support_10_text') }}</p>
                        </div>
                        <div class="number">10</div>
                    </div>
                </div>
            </section>

            <section class="diagonal-section">
                <!-- <div class="diagonal-bg"></div> -->
                <div class="container">
                    <div class="diagonal-content">
                        <div class="diag-block mb-4">
                            <div>
                                <h2>{{ __('general.quality_title') }}</h2>
                                <p>{{ __('general.quality_text') }}</p>
                            </div>
                            <div class="diagonal-img p-2">
                                <img src="{{ asset('assets/images/new-images/quality-new.png') }}" />
                            </div>
                        </div>
                        <div class="diag-block">
                            <div class="diagonal-img p-2">
                                <img src="{{ asset('assets/images/new-images/trusted.png') }}" />
                            </div>
                            <div class="content">
                                <h2>{{ __('general.trusted_title') }}</h2>
                                <p>{{ __('general.trusted_text') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pb-5 quality-section">
                <div class="container">
                    <div class="w-90 m-auto">
                        <div class="service-cta mt-4">
                            <h3>{{ __('general.cta_title') }}</h3>
                            <p>{{ __('general.cta_text') }}</p>
                            <a class="btn-service open-popup">{{ __('general.cta_button') }}</a>
                        </div>
                    </div>
                </div>
            </section>

            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    const popup = document.getElementById("contactPopup");
                    const closePopup = document.getElementById("closePopup");
                    const triggers = document.querySelectorAll(".open-popup");

                    if (!popup || !closePopup || triggers.length === 0) {
                        console.error("Popup elements missing");
                        return;
                    }

                    triggers.forEach(trigger => {
                        trigger.addEventListener("click", function() {
                            popup.style.display = "flex";
                        });
                    });

                    closePopup.addEventListener("click", function() {
                        popup.style.display = "none";
                    });

                    popup.addEventListener("click", function(e) {
                        if (e.target === popup) {
                            popup.style.display = "none";
                        }
                    });

                });
            </script>

            <div class="popup-overlay" id="contactPopup">
                <div class="popup-box">
                    <span class="popup-close" id="closePopup">&times;</span>
                    <h3>{{ __('general.popup_title') }}</h3>
                    <form class="popup-form">
                        <div class="form-group">
                            <input type="text" required>
                            <label>{{ __('general.company_name') }}</label>
                        </div>
                        <div class="form-group">
                            <input type="text" required>
                            <label>{{ __('general.est_year') }}</label>
                        </div>
                        <div class="form-group">
                            <input type="text" required>
                            <label>{{ __('general.address_label') }}</label>
                        </div>
                        <div class="form-group">
                            <input type="text" required>
                            <label>{{ __('general.person_name') }}</label>
                        </div>
                        <div class="form-group">
                            <input type="email" required>
                            <label>{{ __('general.email') }}</label>
                        </div>
                        <div class="form-group">
                            <input type="tel" required>
                            <label>{{ __('general.phone') }}</label>
                        </div>
                        <div class="form-group">
                            <textarea rows="3" required></textarea>
                            <label>{{ __('general.project_desc') }}</label>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="popup-btn">
                                {{ __('general.submit') }} <span class="fas fa-arrow-right"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
