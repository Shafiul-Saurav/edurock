@extends('frontend.layouts.master')

@section('title', 'About Page')

@push('frontend_style')
    @include('frontend.pages.common.style')
@endpush

@section('frontend_content')
    <!-- breadcrumbarea__section__start -->
    <x-frontend.pages.common.breadcrumb title="About Page" :breadcrumb="[['name' => 'Home', 'url' => route('home')], ['name' => 'About Page', 'url' => '#']]" />
    <!-- breadcrumbarea__section__end-->

    <!-- aboutarea__5__section__start -->
    @include('frontend.pages.widgets.aboutareatwo')
    <!-- aboutarea__5__section__end -->

    <!-- about__tap__section__start -->
    <div class="abouttabarea sp_bottom_70">
        <div class="container">
            <div class="row">
                <div class="col-xl-12" data-aos="fade-up">
                    <ul class="nav  about__button__wrap" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link active" data-bs-toggle="tab" data-bs-target="#projects__one"
                                type="button">About</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__two"
                                type="button">Course</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__three"
                                type="button">awards</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__four"
                                type="button">education</button>
                        </li>


                    </ul>
                </div>



                <div class="tab-content tab__content__wrapper" id="myTabContent" data-aos="fade-up">

                    <div class="tab-pane fade active show" id="projects__one" role="tabpanel"
                        aria-labelledby="projects__one">
                        <div class="col-xl-12">
                            <div class="aboutarea__content__tap__wraper">
                                <p class="paragraph__1">There are many variations of passages of Lorem Ipsum available, but
                                    the majority have suffered alteration in some form, by injected humour, or randomised
                                    words look even slightly believable. If you are going to use
                                    a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden
                                    in the middle of text. Ipsum generators on the Internet tend to repeat predefined chunks
                                    as necessary, making this the first
                                    true generator on the Internet. It uses a dictionary of over 200 combined with a handful
                                    of model sentence structures, to generate Lorem Ipsum which looks reasonable. The
                                    generated Lorem Ipsum is therefore always
                                    free from characteristic words etc.</p>
                                <div class="aboutarea__tap__heading">
                                    <h5>World best education site - (Computer engeenering)</h5>
                                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                        suffered alteration in some form, by injected humour, or randomised words which dont
                                        look even slightly believable. If you are
                                        going to useery</p>
                                </div>

                                <div class="aboutarea__tap__heading">
                                    <h5>Web and user interface design - Development</h5>
                                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                        suffered alteration in some form, by injected humour, or randomised words which dont
                                        look even slightly believable. If you are
                                        going to useery</p>
                                </div>
                                <div class="aboutarea__tap__heading">
                                    <h5>Interaction design - Animation</h5>
                                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                        suffered alteration in some form, by injected humour, or randomised words which dont
                                        look even slightly believable. If you are
                                        going to useery</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="tab-pane fade" id="projects__two" role="tabpanel" aria-labelledby="projects__two">

                        <div class="gridarea__wraper gridarea__wraper__2 gridarea__course__list" data-aos="fade-up">
                            <div class="gridarea__img">
                                <a href="course-details.html"><img loading="lazy"
                                        src="{{ asset('assets/frontend') }}/img/grid/grid_1.png" alt="grid"></a>
                                <div class="gridarea__small__button">
                                    <div class="grid__badge">Data & Tech</div>
                                </div>
                                <div class="gridarea__small__icon">
                                    <a href="#"><i class="icofont-heart-alt"></i></a>
                                </div>

                            </div>
                            <div class="gridarea__content">
                                <div class="gridarea__list">
                                    <ul>
                                        <li>
                                            <i class="icofont-book-alt"></i> 23 Lesson
                                        </li>
                                        <li>
                                            <i class="icofont-clock-time"></i> 1 hr 30 min
                                        </li>
                                    </ul>
                                </div>
                                <div class="gridarea__heading">
                                    <h3><a href="course-details.html">Become a product Manager learn the
                                            skills & job.
                                        </a></h3>
                                </div>
                                <div class="gridarea__price">
                                    $32.00 <del>/ $67.00</del>
                                    <span>Free.</span>

                                </div>
                                <div class="gridarea__bottom">
                                    <div class="gridarea__bottom__left">
                                        <a href="instructor-details.html">
                                            <div class="gridarea__small__img">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/grid/grid_small_1.jpg"
                                                    alt="grid">
                                                <div class="gridarea__small__content">
                                                    <h6>Mirnsdo .H</h6>
                                                </div>
                                            </div>
                                        </a>

                                        <div class="gridarea__star">
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <span>(44)</span>
                                        </div>
                                    </div>

                                    <div class="gridarea__details">
                                        <a href="course-details.html">Know Details
                                            <i class="icofont-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="gridarea__wraper gridarea__wraper__2 gridarea__course__list" data-aos="fade-up">
                            <div class="gridarea__img">
                                <img loading="lazy" src="{{ asset('assets/frontend') }}/img/grid/grid_2.png" alt="grid">
                                <div class="gridarea__small__button">
                                    <div class="grid__badge blue__color">Mechanical</div>
                                </div>
                                <div class="gridarea__small__icon">
                                    <a href="#"><i class="icofont-heart-alt"></i></a>
                                </div>

                            </div>
                            <div class="gridarea__content">
                                <div class="gridarea__list">
                                    <ul>
                                        <li>
                                            <i class="icofont-book-alt"></i> 23 Lesson
                                        </li>
                                        <li>
                                            <i class="icofont-clock-time"></i> 1 hr 30 min
                                        </li>
                                    </ul>
                                </div>
                                <div class="gridarea__heading">
                                    <h3><a href="course-details.html">Foundation course to under stand
                                            about softwere</a></h3>
                                </div>
                                <div class="gridarea__price">
                                    $32.00 <del>/ $67.00</del>
                                    <span>Free.</span>

                                </div>
                                <div class="gridarea__bottom">
                                    <div class="gridarea__bottom__left">
                                        <a href="instructor-details.html">
                                            <div class="gridarea__small__img">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/grid/grid_small_1.jpg"
                                                    alt="grid">
                                                <div class="gridarea__small__content">
                                                    <h6>Mirnsdo .H</h6>
                                                </div>
                                            </div>
                                        </a>

                                        <div class="gridarea__star">
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <span>(44)</span>
                                        </div>
                                    </div>

                                    <div class="gridarea__details">
                                        <a href="course-details.html">Know Details
                                            <i class="icofont-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="gridarea__wraper gridarea__wraper__2 gridarea__course__list" data-aos="fade-up">
                            <div class="gridarea__img">
                                <a href="course-details.html"><img loading="lazy"
                                        src="{{ asset('assets/frontend') }}/img/grid/grid_3.png" alt="grid"></a>
                                <div class="gridarea__small__button">
                                    <div class="grid__badge pink__color">Development</div>
                                </div>
                                <div class="gridarea__small__icon">
                                    <a href="#"><i class="icofont-heart-alt"></i></a>
                                </div>

                            </div>
                            <div class="gridarea__content">
                                <div class="gridarea__list">
                                    <ul>
                                        <li>
                                            <i class="icofont-book-alt"></i> 23 Lesson
                                        </li>
                                        <li>
                                            <i class="icofont-clock-time"></i> 1 hr 30 min
                                        </li>
                                    </ul>
                                </div>
                                <div class="gridarea__heading">
                                    <h3><a href="course-details.html">Strategy law and with for organization
                                            Foundation
                                        </a></h3>
                                </div>
                                <div class="gridarea__price">
                                    $32.00 <del>/ $67.00</del>
                                    <span>Free.</span>

                                </div>
                                <div class="gridarea__bottom">
                                    <div class="gridarea__bottom__left">
                                        <a href="instructor-details.html">
                                            <div class="gridarea__small__img">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/grid/grid_small_1.jpg"
                                                    alt="grid">
                                                <div class="gridarea__small__content">
                                                    <h6>Mirnsdo .H</h6>
                                                </div>
                                            </div>
                                        </a>

                                        <div class="gridarea__star">
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <span>(44)</span>
                                        </div>
                                    </div>

                                    <div class="gridarea__details">
                                        <a href="course-details.html">Know Details
                                            <i class="icofont-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane fade" id="projects__three" role="tabpanel" aria-labelledby="projects__three">
                        <div class="col-xl-12">
                            <div class="aboutarea__content__tap__wraper">

                                <div class="row">
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                        <div class="single__event__wraper single__award" data-aos="fade-up">
                                            <div class="eventarea__img">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/about/award-1.jpg"
                                                    alt="event">
                                            </div>
                                            <div class="eventarea__content__wraper">
                                                <div class="single__event__heading">
                                                    <h4><a href="event-details.html">Forging relationships between
                                                            national</a></h4>
                                                </div>
                                                <div class="single__event__button">
                                                    <a href="event-details.html">Read More <i
                                                            class="icofont-simple-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                        <div class="single__event__wraper single__award" data-aos="fade-up">
                                            <div class="eventarea__img">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/about/award-2.jpg"
                                                    alt="event">
                                            </div>
                                            <div class="eventarea__content__wraper">
                                                <div class="single__event__heading">
                                                    <h4><a href="event-details.html">Lorem ipsum dolor sit amet conse
                                                            ctetur.</a></h4>
                                                </div>
                                                <div class="single__event__button">
                                                    <a href="event-details.html">Read More <i
                                                            class="icofont-simple-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                        <div class="single__event__wraper single__award" data-aos="fade-up">
                                            <div class="eventarea__img">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/about/award-3.jpg"
                                                    alt="event">
                                            </div>
                                            <div class="eventarea__content__wraper">
                                                <div class="single__event__heading">
                                                    <h4><a href="event-details.html">Forging relationships between
                                                            national</a></h4>
                                                </div>
                                                <div class="single__event__button">
                                                    <a href="event-details.html">Read More <i
                                                            class="icofont-simple-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                        <div class="single__event__wraper single__award" data-aos="fade-up">
                                            <div class="eventarea__img">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/about/award-4.jpg"
                                                    alt="event">
                                            </div>
                                            <div class="eventarea__content__wraper">
                                                <div class="single__event__heading">
                                                    <h4><a href="event-details.html">Lorem ipsum dolor sit amet conse
                                                            ctetur.</a></h4>
                                                </div>
                                                <div class="single__event__button">
                                                    <a href="event-details.html">Read More <i
                                                            class="icofont-simple-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>

                    <div class="tab-pane fade" id="projects__four" role="tabpanel" aria-labelledby="projects__four">
                        <div class="col-xl-12">
                            <div class="aboutarea__content__tap__wraper">
                                <div class="aboutarea__tap__heading">
                                    <h5>World best education site - (Computer engeenering)</h5>
                                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                        suffered alteration in some form, by injected humour, or randomised words which dont
                                        look even slightly believable. If you are
                                        going to useery</p>
                                </div>

                                <div class="aboutarea__tap__heading">
                                    <h5>Web and user interface design - Development</h5>
                                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                        suffered alteration in some form, by injected humour, or randomised words which dont
                                        look even slightly believable. If you are
                                        going to useery</p>
                                </div>
                                <div class="aboutarea__tap__heading">
                                    <h5>Interaction design - Animation</h5>
                                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                        suffered alteration in some form, by injected humour, or randomised words which dont
                                        look even slightly believable. If you are
                                        going to useery</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .about__tap__section__end -->

    <!-- testimonialarea__section__start -->
    {{-- @include('frontend.pages.widgets.testimonialarea') --}}
    <!-- testimonialarea__section__end -->
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
@endpush
