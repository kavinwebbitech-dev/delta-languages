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
                        <h3>{{ __('general.supplier_page_title') }}</h3>
                    </div>
                </div>
            </section>

            <section class="customer-service page-top">
                <div class="container">
                    <p>{{ __('general.supplier_intro') }}</p>
                </div>
            </section>

            <section class="global-partnership">
                <div class="container">
                    <div class="section-head">
                        <h2>{{ __('general.market_access_title') }}</h2>
                    </div>
                    <div class="section-content">
                        <p>{{ __('general.market_access_text') }}</p>
                        <h4 class="sub-heading mt-3">
                            {{ __('general.supplier_help_title') }}
                        </h4>
                        <div class="feature-grid">
                            <div class="feature-item">{{ __('general.supplier_help_1') }}</div>
                            <div class="feature-item">{{ __('general.supplier_help_2') }}</div>
                            <div class="feature-item">{{ __('general.supplier_help_3') }}</div>
                            <div class="feature-item">{{ __('general.supplier_help_4') }}</div>
                        </div>
                        <p class="closing-text">{{ __('general.supplier_closing') }}</p>
                    </div>
                </div>
            </section>

            <section class="support-beyond">
                <div class="overlay"></div>
                <div class="container">
                    <div class="support-grid">
                        <div class="support-box">
                            <h2>{{ __('general.beyond_orders_title') }}</h2>
                            <p>{{ __('general.beyond_orders_text') }}</p>


                            <ul>
                                <li>{{ __('general.beyond_orders_1') }}</li>
                                <li>{{ __('general.beyond_orders_2') }}</li>
                                <li>{{ __('general.beyond_orders_3') }}</li>
                                <li>{{ __('general.beyond_orders_4') }}</li>
                            </ul>
                            <p>{{ __('general.beyond_orders_note') }}</p>
                        </div>
                        <!-- RIGHT SIDE -->
                        <div class="support-box">
                            <h2>{{ __('general.sourcing_support_title') }}</h2>

                            <p>{{ __('general.sourcing_support_text_full') }}</p>

                            <p><b>{{ __('general.sourcing_support_sub') }}</b></p>

                            <ul>
                                <li>{{ __('general.sourcing_support_1') }}</li>
                                <li>{{ __('general.sourcing_support_2') }}</li>
                                <li>{{ __('general.sourcing_support_3') }}</li>
                                <li>{{ __('general.sourcing_support_4') }}</li>
                            </ul>

                            <p>{{ __('general.sourcing_support_note') }}</p>
                        </div>

                    </div>

                    <!-- Bottom Text -->
                    <!-- <div class="bottom-line">
                                                <p>BUILDING CREDIBILITY AND LONG TERM CUSTOMER CONFIDENCE.</p>
                                                <p>STRENGTHENING THE VALUE CHAIN WITH CONSISTENCY AND CONTROL.</p>
                                            </div> -->
                </div>
            </section>

            <!-- After Lunch -->
            <section class="customer-service">
                <div class="container">
                    <div class="section-head mb-0">
                        <h2>{{ __('general.introducing_joint') }}</h2>
                        <p> {{ __('general.introducing_joint_text1') }} </p>

                        <p> {{ __('general.introducing_joint_text2') }}</p>
                    </div>
                </div>
            </section>

            <section class="mb-5 bg-brand pb-5">
                <div class="container">
                    <div class="new-supplier">
                        <div class="text-center">
                            <h5 class="mb-2"> {{ __('general.Our_JV_approach') }}</h5>
                            <h3 class=""><b> {{ __('general.Opportunities') }}</b></h3>
                        </div>
                        <div class="tab-wrapper">
                            <div class="tab-buttons">
                                <button class="tab-btn active" data-tab="tab1">
                                    {{ __('general.jv_tab1_title') }}
                                </button>
                                <button class="tab-btn" data-tab="tab2">
                                    {{ __('general.jv_tab2_title') }}
                                </button>
                                <button class="tab-btn" data-tab="tab3">
                                    {{ __('general.jv_tab3_title') }}
                                </button>
                            </div>

                            <div class="tab-content">
                                <div class="tab-panel active" id="tab1">
                                    <h4>{{ __('general.jv_tab1_title') }}</h4>
                                    <p>{{ __('general.jv_tab1_text') }}</p>

                                    <ul>
                                        <li>{{ __('general.jv_tab1_1') }}</li>
                                        <li>{{ __('general.jv_tab1_2') }}</li>
                                        <li>{{ __('general.jv_tab1_3') }}</li>
                                        <li>{{ __('general.jv_tab1_4') }}</li>
                                    </ul>

                                    <p>{{ __('general.jv_tab1_note') }}</p>

                                    <div class="enquiry-btn-new mt-3">
                                        <div class="about-one__btn-and-client-info m-auto">
                                            <div class="about-one__btn-box">
                                                <a class="thm-btn open-popup">
                                                    {{ __('general.Are_you_Looking_Inventory') }}
                                                    <span class="fas fa-arrow-right"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-panel" id="tab2">
                                    <h4>{{ __('general.jv_tab2_title') }}</h4>
                                    <p>{{ __('general.jv_tab2_text') }}</p>

                                    <b>{{ __('general.jv_tab2_sub') }}</b>

                                    <ul>
                                        <li>{{ __('general.jv_tab2_1') }}</li>
                                        <li>{{ __('general.jv_tab2_2') }}</li>
                                        <li>{{ __('general.jv_tab2_3') }}</li>
                                        <li>{{ __('general.jv_tab2_4') }}</li>
                                    </ul>

                                    <p>{{ __('general.jv_tab2_note') }}</p>
                                    <div class="enquiry-btn-new mt-3">
                                        <div class="about-one__btn-and-client-info m-auto">
                                            <div class="about-one__btn-box">
                                                <a class="thm-btn open-popup"> {{ __('general.Are_you_Looking_text') }}
                                                    <span class="fas fa-arrow-right"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-panel" id="tab3">
                                    <h4>{{ __('general.jv_tab3_title') }}</h4>
                                    <p>{{ __('general.jv_tab3_text') }}</p>

                                    <b>{{ __('general.jv_tab3_sub') }}</b>

                                    <ul>
                                        <li>{{ __('general.jv_tab3_1') }}</li>
                                        <li>{{ __('general.jv_tab3_2') }}</li>
                                        <li>{{ __('general.jv_tab3_3') }}</li>
                                        <li>{{ __('general.jv_tab3_4') }}</li>
                                    </ul>

                                    <p>{{ __('general.jv_tab3_note') }}</p>

                                    <div class="enquiry-btn-new mt-3">
                                        <div class="about-one__btn-and-client-info m-auto">
                                            <div class="about-one__btn-box">
                                                <a class="thm-btn open-popup"> {{ __('general.Are_you_Looking') }}
                                                    <span class="fas fa-arrow-right"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="supplier_info bg-white">
                <section class="supplier-creative bg-white">
                    <div class="container">
                        <div class="section-head">
                            <h3 class="mb-4"><b>{{ __('general.grow_together_title') }}</b></h3>
                            <p class="mb-2">{{ __('general.grow_together_line1') }}</p>
                            <p class="mb-2"> {{ __('general.grow_together_line2') }}</p>
                            <p class="">{{ __('general.grow_together_line3') }}
                            </p>
                            <a class="btn-black mt-4" href="{{ route('contact') }}">{{ __('general.contact_now') }}</a>
                        </div>
                    </div>
                </section>
            </div>

            <script>
                document.querySelectorAll('.new-supplier .tab-btn').forEach(button => {
                    button.addEventListener('click', () => {

                        // Remove active classes
                        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                        document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.remove('active'));

                        // Activate selected tab
                        button.classList.add('active');
                        document.getElementById(button.dataset.tab).classList.add('active');
                    });
                });
            </script>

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
                    <h3>{{ __('general.enquiry_now') }}</h3>
                    <form class="popup-form">
                        <div class="row">
                            <div class="col-sm-6 col-12">
                                <div class="p-3">
                                    <div class="form-group">
                                        <input type="text" required>
                                        <label>{{ __('general.popup_company_name') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" required>
                                        <label>{{ __('general.popup_est_year') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" required>
                                        <label>{{ __('general.popup_address') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" required>
                                        <label>{{ __('general.popup_person_name') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" required>
                                        <label>{{ __('general.popup_email') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="tel" required>
                                        <label>{{ __('general.popup_phone') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <textarea rows="3" required></textarea>
                                        <label>{{ __('general.popup_project_desc') }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="p-3">
                                    <div class="form-group">
                                        <input list="manufacturingOptions" id="manufacturingInput" name="manufacturing"
                                            placeholder="{{ __('general.popup_quality_cert') }}">

                                        <datalist id="manufacturingOptions">
                                            <option value="{{ __('general.popup_quality_option1') }}">
                                            <option value="{{ __('general.popup_quality_option2') }}">
                                            <option value="{{ __('general.popup_quality_option3') }}">
                                            <option value="{{ __('general.popup_custom') }}">
                                        </datalist>
                                    </div>
                                    <div class="form-group">
                                        <input list="qualityOptions" name="quality"
                                            placeholder="Quality and Certifications" required>
                                        <datalist id="qualityOptions">
                                            <option value="{{ __('general.popup_quality_option1') }}">
                                            <option value="{{ __('general.popup_quality_option2') }}">
                                            <option value="{{ __('general.popup_quality_option3') }}">
                                            <option value="{{ __('general.popup_custom') }}">
                                        </datalist>
                                    </div>
                                    <div class="form-group">
                                        <input list="jvOptions" name="joint_venture"
                                            placeholder="{{ __('general.popup_jv_interest') }}" required>
                                        <datalist id="jvOptions">
                                            <option value="{{ __('general.popup_jv_option1') }}">
                                            <option value="{{ __('general.popup_jv_option2') }}">
                                            <option value="{{ __('general.popup_jv_option3') }}">
                                            <option value="{{ __('general.popup_jv_option4') }}">
                                            <option value="{{ __('general.popup_jv_option4') }}">
                                            <option value="{{ __('general.popup_custom') }}">
                                        </datalist>
                                    </div>

                                    <div class="form-group">
                                        <input type="text" required>
                                        <label>{{ __('general.popup_export_exp') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" required>
                                        <label>{{ __('general.popup_target_market') }}</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" required>
                                        <label>{{ __('general.popup_challenges') }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="text-center">
                                    <button type="submit" class="popup-btn">
                                        {{ __('general.popup_submit') }} <span class="fas fa-arrow-right"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    // Select all inputs that use datalist
                    const inputs = document.querySelectorAll("input[list]");

                    inputs.forEach(function(input) {
                        input.addEventListener("input", function() {
                            if (this.value === "Custom") {
                                this.value = "";
                            }
                        });
                    });

                });
            </script>
        </div>

    </div>
@endsection
