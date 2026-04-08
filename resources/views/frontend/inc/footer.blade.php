<footer class="site-footer">
    <div class="site-footer__bg" style="background: black;">
    </div>
    <div class="site-footer__top">
        <div class="container">
            <div class="site-footer__top-inner">
                <div class="row">
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                        <div class="footer-widget__about">
                            <div class="footer-widget__about-logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('assets/images/new-images/logo.png') }}" alt="">
                                </a>
                            </div>
                            <p class="footer-widget__about-text">{{ __('general.footer_about_text') }}</p>
                            <div class="footer-widget__social">
                                <a href="javascript:void(0)"><i class="fab fa-twitter"></i></a>
                                <a href="javascript:void(0)"><i class="fab fa-facebook"></i></a>
                                <a href="javascript:void(0)"><i class="fab fa-pinterest-p"></i></a>
                                <a href="javascript:void(0)"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                        <div class="footer-widget__links">
                            <h4 class="footer-widget__title">{{ __('general.footer_quick_links') }}</h4>
                            <ul class="footer-widget__links-list list-unstyled">
                                <li><a href="{{ route('about') }}">{{ __('general.about_us') }}</a></li>
                                <li><a href="{{ route('why-us') }}">{{ __('general.why_us') }}</a></li>
                                <li><a href="{{ route('customer') }}">{{ __('general.footer_customer') }}</a></li>
                                <li><a href="{{ route('supplier') }}">{{ __('general.footer_supplier') }}</a></li>
                                <li><a href="{{ route('contact') }}">{{ __('general.footer_contact') }}</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="footer-widget__contact">
                            <h3 class="footer-widget__title">{{ __('general.footer_keep_in_touch') }}</h3>
                            <!--<ul class="footer-widget__contact-list list-unstyled">-->
                            <!--    <li>-->
                            <!--        <div class="icon">-->
                            <!--            <span class="icon-pin"></span>-->
                            <!--        </div>-->
                            <!--        <a href="https://maps.app.goo.gl/GpyS14gHB6VUn1cq6" target="_blank">-->
                            <!--            {{ __('general.address') }}</a>-->

                            <!--    </li>-->
                            <!--    <li>-->
                            <!--        <div class="icon">-->
                            <!--            <span class="icon-call"></span>-->
                            <!--        </div>-->
                            <!--        <a href="tel:+49 176 73218935">+49 176 73218935</a>-->
                            <!--    </li>-->
                            <!--    <li>-->
                            <!--        <div class="icon">-->
                            <!--            <span class="icon-email"></span>-->
                            <!--        </div>-->
                            <!--        <a href="mailto:{{ __('general.email') }}"> {{ __('general.email') }}</a>-->
                            <!--    </li>-->
                            <!--</ul>-->
                            <ul class="footer-widget__contact-list list-unstyled">
                                <li>
                                    <div class="icon ">
                                        <i class="fas fa-map-marker-alt"style="color: #ffff;"></i>
                                    </div>
                                    <a href="https://maps.app.goo.gl/GpyS14gHB6VUn1cq6" target="_blank">
                                        {{ __('general.address') }}
                                    </a>
                                </li>
                            
                                <li>
                                    <div class="icon">
                                        <i class="fas fa-phone-alt"style="color: #ffff;"></i>
                                    </div>
                                    <a href="tel:+49 176 73218935">+49 176 73218935</a>
                                </li>
                            
                                <li>
                                    <div class="icon">
                                       <i class="fas fa-envelope" style="color: #ffff;"></i>
                                    </div>
                                    <a href="mailto:{{ __('general.email') }}">
                                        {{ __('general.email') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="footer-widget__contact">
                            <h3 class="footer-widget__title"> {{ __('general.footer_location') }}</h3>
                            <div class="map-location">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4286036.117045264!2d5.171992602806078!3d51.063585552614626!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x479a721ec2b1be6b%3A0x75e85d6b8e91e55b!2sGermany!5e1!3m2!1sen!2sin!4v1763384088986!5m2!1sen!2sin"
                                    width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="site-footer__bottom">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="site-footer__bottom-inner">
                        <div class="site-footer__copyright">
                            <p class="site-footer__copyright-text"> <a
                                    href="{{ route('home') }}">{{ __('general.footer_copyright') }}</a>
                            </p>
                        </div>
                        <div class="site-footer__bottom-menu-box">
                            <p class="site-footer__copyright-text">{{ __('general.footer_designed') }}<a
                                    href="https://webbitech.com/" target="_blank">
                                    {{ __('general.footer_company') }}</a> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--Site Footer End-->


<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

        <div class="logo-box">
            <a href="{{ route('home') }}" aria-label="logo image"><img src="{{ asset('assets/images/new-images/footer-logo.png') }}"
                    width="150" alt="" /></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        <ul class="mobile-nav__contact list-unstyled">
            <li>
                <i class="fa fa-envelope"></i>
                <a href="mailto:{{ __('general.email') }}">
                    {{ __('general.email') }}
                </a>
            </li>
            <li>
                <i class="fas fa-phone"></i>
                <a href="tel:+49 176 73218935">+49 176 73218935</a>
            </li>
        </ul><!-- /.mobile-nav__contact -->
        <div class="mobile-nav__top">
            <div class="mobile-nav__social">
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-facebook-square"></a>
                <a href="#" class="fab fa-pinterest-p"></a>
                <a href="#" class="fab fa-instagram"></a>
            </div><!-- /.mobile-nav__social -->
        </div><!-- /.mobile-nav__top -->
    </div>
    <!-- /.mobile-nav__content -->
</div>
<!-- /.mobile-nav__wrapper -->


<!-- Search Popup -->
<div class="search-popup">
    <div class="color-layer"></div>
    <form method="post" action="https://dreamlayout.mnsithub.com/html/itzone/main-html/blog.html">
        <div class="form-group">
            <input type="search" name="search-field" value="" placeholder="{{ __('general.footer_search_placeholder') }}" required="">
            <button type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <button class="close-search"><span class="far fa-times fa-fw"></span></button><button class="close-search"><span
            class="far fa-times fa-fw"></span></button>
</div>

<a href="#" data-target="html" class="scroll-to-top">
    <span class="arrow-up">↑</span>
</a>
