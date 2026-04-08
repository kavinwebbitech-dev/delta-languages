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
                        <h3>{{ __('general.contact_page_title') }}</h3>
                        <div class="thm-breadcrumb__inner">
                            <ul class="thm-breadcrumb list-unstyled">
                                <li><a href="{{ route('home') }}">{{ __('general.menu1') }}</a></li>
                                <li><i class="fas fa-angle-right"></i></li>
                                <li>{{ __('general.contact_page_title') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!--Contact Info Start-->
            <section class="contact-info">
                <div class="container">
                    <div class="row">
                        <!--Contact Two Single Start-->
                        <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="100ms">
                            <div class="contact-info__single">
                                <div class="contact-info__icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <p>{{ __('general.contact_phone_label') }}</p>

                                <h3><a href="tel:+49 176 73218935">+49 176 73218935</a></h3>
                            </div>
                        </div>
                        <!--Contact Two Single Start-->
                        <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                            <div class="contact-info__single">
                                <div class="contact-info__icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <p>{{ __('general.contact_email_label') }}</p>
                                <h3> <a href="mailto:{{ __('general.email') }}">
                                        {{ __('general.email') }}
                                    </a></h3>
                            </div>
                        </div>
                        <!--Contact Two Single End-->
                        <!--Contact Two Single Start-->
                        <div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-delay="300ms">
                            <div class="contact-info__single">
                                <div class="contact-info__icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <p>{{ __('general.contact_location_label') }}</p>
                                <h3>{{ __('general.address') }}</h3>
                            </div>
                        </div>
                        <!--Contact Two Single End-->
                    </div>
                </div>
            </section>
            <!--Contact Info End-->

            <!--Contact Page Start-->
            <section class="contact-page">
                <div class="container">
                    <div class="contact-page__inner">
                        <div class="contact-page__bg-shape"
                            style="background-image: url(assets/images/shapes/contact-page-bg-shape.png);"></div>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="contact-page__left">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d79985.39156494335!2d6.720927565877914!3d51.20906306364954!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47b8cb6aa599b92b%3A0x5c6ebc2d768d6942!2sFu%20by%20Meister%20Wang!5e0!3m2!1sen!2sin!4v1766579549376!5m2!1sen!2sin"
                                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="contact-page__right">
                                    <h3 class="contact-page__form-title"> {{ __('general.contact_form_title') }}</h3>
                                    <form id="contact-form" method="POST" action="javascript:void(0)">
                                        @csrf
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="contact-page__input-box">
                                                    <input type="text" name="name"
                                                        placeholder="{{ __('general.contact_name_placeholder') }}"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="col-xl-6">
                                                <div class="contact-page__input-box">
                                                    <input type="email" name="email"
                                                        placeholder="{{ __('general.contact_email_placeholder') }}"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="col-xl-6">
                                                <div class="contact-page__input-box">
                                                    <input type="text" name="phone"
                                                        placeholder="{{ __('general.contact_phone_placeholder') }}"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="col-xl-6">
                                                <div class="contact-page__input-box">
                                                    <input type="text" name="subject"
                                                        placeholder="{{ __('general.contact_subject_placeholder') }}"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="col-xl-12">
                                                <div class="contact-page__input-box text-message-box">
                                                    <textarea name="message" placeholder="{{ __('general.contact_message_placeholder') }}" required></textarea>
                                                </div>

                                                <div class="contact-page__btn-box">
                                                    <button type="submit" class="thm-btn">
                                                        {{ __('general.contact_button') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#contact-form').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let button = form.find('button[type="submit"]');

                // Store original text
                let originalText = button.html();

                // Set loading text
                button.prop('disabled', true);
                button.html("{{ __('general.contact_loading') }}"); // Please wait...

                let formData = form.serialize();

                $.ajax({
                    url: "{{ route('contact.submit') }}",
                    type: "POST",
                    data: formData,

                    success: function(response) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            confirmButtonColor: '#3085d6'
                        });

                        form[0].reset();
                    },

                    error: function() {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong!'
                        });
                    },

                    complete: function() {
                        // Restore button
                        button.prop('disabled', false);
                        button.html(originalText);
                    }
                });

            });

        });
    </script>
@endsection
