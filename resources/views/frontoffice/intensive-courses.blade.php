@extends('frontoffice.layouts.app')

@section('title', __('intensive.meta_title'))
@section('meta_description', seo_trans('intensive.meta_description'))

{{-- Page-specific stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/frontoffice/intensive/intensive-courses.css') }}">

@section('content')

    <!-- =========================================================
                                             HERO SECTION
                                        ========================================================= -->
    <section class="hero-section section intensive-hero reveal delay-1">
        <div class="container is-hero reveal delay-2">

            <div class="hero_subtitle reveal delay-1">
                {{ __('intensive.hero.subtitle') }}
            </div>

            <h1 class="hero_title reveal fade-blur-title delay-2">
                {{ __('intensive.hero.title') }}
            </h1>

            <div class="hero-image reveal delay-3">
                <img src="{{ asset('assets/images/intensive-courses/hero-intensive.avif') }}"
                    alt="{{ __('intensive.hero.img_alt') }}" class="full-image reveal delay-1" loading="lazy">
            </div>

        </div>
    </section>

    <!-- =========================================================
                                             RICH TEXT SECTION
                                        ========================================================= -->
    <section class="rich-text-section section reveal delay-1">
        <div class="container reveal delay-2">
            <div class="rich-text w-richtext reveal delay-3">
                {!! __('intensive.rich.p1') !!}
                {!! __('intensive.rich.p2') !!}
                {!! __('intensive.rich.p3') !!}
            </div>
        </div>
    </section>

    <!-- =========================================================
                                             COURSES GRID
                                        ========================================================= -->
    <section class="home-courses-section section reveal delay-1">
        <div class="container is-h-courses reveal delay-2">

            <h2 class="h-section-subtitle-courses reveal fade-blur-title delay-1">
                {{ __('intensive.courses.section_title') }}
            </h2>

            <div class="subtitle reveal delay-2">
                {{ __('intensive.courses.subtitle') }}
            </div>

            <p class="paragraph-2 reveal delay-3">
                {{ __('intensive.courses.schedule') }}
            </p>

            <div class="courses-cards reveal delay-1">

                {{-- A1 --}}
                <div class="course-card reveal delay-2">
                    <div class="couse-card_level reveal delay-3">
                        <div class="course-card_level-circle reveal delay-1">A</div>
                        <div class="course-card_level-circle reveal delay-2">1</div>
                    </div>
                    <h3 class="course-card_title reveal fade-blur-title delay-1">{!! __('intensive.courses.a1.title') !!}</h3>
                    <div class="course-card_text reveal delay-2">
                        {!! __('intensive.courses.a1.text') !!}
                    </div>
                    <a href="{{ route('front.niveaux.a1') }}" class="button is-course-card w-button reveal delay-3">
                        {{ __('intensive.courses.learn_more') }}
                    </a>
                </div>

                {{-- A2 --}}
                <div class="course-card is-green reveal delay-3">
                    <div class="couse-card_level reveal delay-1">
                        <div class="course-card_level-circle reveal delay-2">A</div>
                        <div class="course-card_level-circle reveal delay-3">2</div>
                    </div>
                    <h3 class="course-card_title reveal fade-blur-title delay-1">{!! __('intensive.courses.a2.title') !!}</h3>
                    <div class="course-card_text reveal delay-2">
                        {!! __('intensive.courses.a2.text') !!}
                    </div>
                    <a href="{{ route('front.niveaux.a2') }}" class="button is-course-card w-button reveal delay-3">
                        {{ __('intensive.courses.learn_more') }}
                    </a>
                </div>

                {{-- B1 --}}
                <div class="course-card is-purple reveal delay-1">
                    <div class="couse-card_level reveal delay-2">
                        <div class="course-card_level-circle reveal delay-3">B</div>
                        <div class="course-card_level-circle reveal delay-1">1</div>
                    </div>
                    <h3 class="course-card_title reveal fade-blur-title delay-2">{!! __('intensive.courses.b1.title') !!}</h3>
                    <div class="course-card_text reveal delay-3">
                        {!! __('intensive.courses.b1.text') !!}
                    </div>
                    <a href="{{ route('front.niveaux.b1') }}" class="button is-course-card w-button reveal delay-1">
                        {{ __('intensive.courses.learn_more') }}
                    </a>
                </div>

                {{-- B2 --}}
                <div class="course-card is-yellow reveal delay-2">
                    <div class="couse-card_level reveal delay-3">
                        <div class="course-card_level-circle reveal delay-1">B</div>
                        <div class="course-card_level-circle reveal delay-2">2</div>
                    </div>
                    <h3 class="course-card_title reveal fade-blur-title delay-1">{!! __('intensive.courses.b2.title') !!}</h3>
                    <div class="course-card_text reveal delay-2">
                        {!! __('intensive.courses.b2.text') !!}
                    </div>
                    <a href="{{ route('front.niveaux.b2') }}" class="button is-course-card w-button reveal delay-3">
                        {{ __('intensive.courses.learn_more') }}
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- =========================================================
                                             QUESTIONS + CONSULTATION SECTION
                                        ========================================================= -->
    <section class="rich-text-section section reveal delay-1">
        <div class="container reveal delay-2">
            <div class="rich-text w-richtext reveal delay-3">
                {!! __('intensive.questions.intro') !!}

                <ol class="reveal delay-1">
                    <li class="reveal delay-2">{!! __('intensive.questions.q1') !!}</li>
                    <li class="reveal delay-3">{!! __('intensive.questions.q2') !!}</li>
                    <li class="reveal delay-1">{!! __('intensive.questions.q3') !!}</li>
                    <li class="reveal delay-2">{!! __('intensive.questions.q4') !!}</li>
                </ol>

                {!! __('intensive.questions.outro') !!}
            </div>
        </div>
    </section>

    <!-- =========================================================
                                             INLINE CTA
                                        ========================================================= -->
    <section class="inline-cta-section my-5 reveal delay-1">
        <div class="container reveal delay-2">
            <div class="inline-cta-block mx-auto reveal delay-3">

                <h2 class="heading-4 overlay-text reveal fade-blur-title delay-1">
                    {{ __('intensive.cta.title') }}
                </h2>

                <button type="button" class="button is-big is-white w-button reveal delay-2" data-bs-toggle="modal"
                    data-bs-target="#consultationModal">
                    {{ __('intensive.cta.button') }}
                </button>

            </div>
        </div>
    </section>

    <!-- =========================================================
                                             GET STARTED
                                        ========================================================= -->
    <section class="get-started-section section reveal delay-1">
        <div class="container is-2-col-grid reveal delay-2">

            <div class="get-started-image reveal delay-3">
                <img src="{{ asset('assets/images/about/ctagls.avif') }}" alt="GLS Students"
                    class="full-image rounded-4 reveal delay-1" loading="lazy">
            </div>

            <div class="get-started-card reveal delay-2">
                <div class="box-rich-text w-richtext reveal delay-3">
                    <h2 class="reveal fade-blur-title delay-1">{{ __('intensive.start.title') }}</h2>
                    <h3 class="reveal fade-blur-title delay-1">{{ __('intensive.start.subtitle') }}</h3>

                    <p class="reveal delay-2">{!! __('intensive.start.p1') !!}</p>
                    <p class="reveal delay-3">{!! __('intensive.start.p2') !!}</p>
                    <p class="reveal delay-1">{!! __('intensive.start.p3') !!}</p>
                </div>

                <a href="{{ LaravelLocalization::localizeUrl(route('front.contact')) }}"
                    class="button w-button reveal delay-2">
                    {{ __('intensive.start.button') }}
                </a>
            </div>

        </div>
    </section>

    <!-- =========================================================
                                             CONTACT SECTION
                                        ========================================================= -->
    <section class="contact-section section reveal delay-1">
        <div class="container is-2-col-grid reveal delay-2">

            <div class="div-block-5-copy reveal delay-3">

                <h2 class="contact-section-subtitle reveal fade-blur-title delay-1">
                    {!! __('goethe.contact.title') !!}
                </h2>


                <div class="div-block-21 reveal delay-2">

                    <div class="link-block reveal delay-1">
                        <div class="text-block-3 reveal delay-2">
                            <span class="text-span reveal delay-3">{{ __('intensive.contact.call') }}<br></span>
                            <a href="tel:+212669515019">+212 6 69 51 50 19</a><br>
                            <a href="tel:+212537372003">+212 5 37 37 20 03</a>
                        </div>
                    </div>

                    <a href="mailto:info@gls-sprachzentrum.ma" class="link-block-2 reveal delay-3">
                        <div class="text-block-3 reveal delay-1">
                            <span class="text-span reveal delay-2">{{ __('intensive.contact.email') }}<br></span>
                            info@gls-sprachzentrum.ma
                        </div>
                    </a>

                </div>

                <div class="text-block-3 visit-block reveal delay-3">
                    <span class="text-span reveal delay-1">{{ __('intensive.contact.visit') }}</span><br>
                    @include('frontoffice.partials.gls-centers-links')
                </div>

                <div class="footer-socials-block reveal delay-1">
                    <div class="text-block-3 reveal delay-2">
                        <span class="text-span reveal delay-3">{{ __('intensive.contact.follow') }}</span>
                    </div>

                    <div class="div-block-20 reveal delay-1">
                        <a href="https://www.instagram.com/gls.sprachenzentrum/" class="footer-social-link ig"
                            target="_blank" rel="noopener noreferrer" aria-label="GLS Sprachenzentrum sur Instagram">
                            <i class="bi bi-instagram"></i><span class="visually-hidden">Instagram</span>
                        </a>

                        <a href="https://www.facebook.com/gls.sale/" class="footer-social-link fb" target="_blank"
                            rel="noopener noreferrer" aria-label="GLS Sprachenzentrum sur Facebook">
                            <i class="bi bi-facebook"></i><span class="visually-hidden">Facebook</span>
                        </a>

                        <a href="https://www.youtube.com/@9onsolsTalks" class="footer-social-link yt" target="_blank"
                            rel="noopener noreferrer" aria-label="GLS Sprachenzentrum sur YouTube">
                            <i class="bi bi-youtube"></i><span class="visually-hidden">YouTube</span>
                        </a>

                        <a href="https://api.whatsapp.com/send/?phone=212669515019&text&type=phone_number&app_absent=0"
                            class="footer-social-link wa" target="_blank" rel="noopener noreferrer"
                            aria-label="Contacter GLS Sprachenzentrum sur WhatsApp">
                            <i class="bi bi-whatsapp"></i><span class="visually-hidden">WhatsApp</span>
                        </a>

                        <a href="https://www.tiktok.com/@gls.sprachenzentrum?is_from_webapp=1&sender_device=pc"
                            class="footer-social-link tt" target="_blank" rel="noopener noreferrer"
                            aria-label="GLS Sprachenzentrum sur TikTok">
                            <i class="bi bi-tiktok"></i><span class="visually-hidden">TikTok</span>
                        </a>

                    </div>
                </div>

            </div>

            <a href="https://maps.app.goo.gl/mUnSAVYEnGToS8i2A" target="_blank" class="div-block-7 reveal delay-3">
                <iframe src="{{ __('intensive.contact.map_url') }}" loading="lazy" allowfullscreen
                    class="reveal delay-1"></iframe>
            </a>

        </div>
    </section>

@endsection
