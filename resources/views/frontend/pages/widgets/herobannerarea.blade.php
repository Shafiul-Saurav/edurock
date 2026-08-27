<div class="herobannerarea herobannerarea__box">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                <div class="herobannerarea__content__wraper">

                    <div class="herobannerarea__title">
                        <div class="herobannerarea__small__title">
                            <span>{{ $homebanner->small_title ?? 'Education Solution' }}</span>
                        </div>
                        <div class="herobannerarea__title__heading__2">
                            <h2>{{ $homebanner->title ?? 'Cloud-based LMS Trusted by 1000+' }}</h2>
                        </div>
                    </div>

                    <div class="herobannerarea__text">
                        <p>{{ $homebanner->sub_title ?? '' }}</p>
                        @if ($homebanner->description ?? null)
                            <p>{!! $homebanner->description !!}</p>
                        @endif
                    </div>
                    <div class="hreobannerarea__button">
                        <a class="herobannerarea__button__1" href="">
                            {{ $homebanner->button_one_text ?? 'View Courses' }}
                        </a>
                        <a class="herobannerarea__button__2" href="">
                            {{ $homebanner->button_two_text ?? 'Find out more' }}
                            <i class="icofont-long-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                <div class="aboutarea__img__inner text-center">
                    <div class="aboutarea__img" data-tilt>
                        <img loading="lazy" class="aboutimg__1"
                            src="{{ $homebanner->banner_image ? asset($homebanner->banner_image) : asset('assets/frontend/img/about/about_8.png') }}"
                            alt="banner image">
                        <img loading="lazy" class="aboutimg__2"
                            src="{{ $homebanner->banner_image_2nd ? asset($homebanner->banner_image_2nd) : asset('assets/frontend/img/about/about_1.png') }}"
                            alt="banner image">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="herobannerarea__icon">
        <img loading="lazy" class="hero__icon__1" src="{{ asset('assets/frontend') }}/img/register/register__2.png"
            alt="photo">
        <img loading="lazy" class="hero__icon__2" src="{{ asset('assets/frontend') }}/img/herobanner/herobanner__6.png"
            alt="photo">
        <img loading="lazy" class="hero__icon__3" src="{{ asset('assets/frontend') }}/img/herobanner/herobanner__7.png"
            alt="photo">
        <img loading="lazy" class="hero__icon__4" src="{{ asset('assets/frontend') }}/img/herobanner/herobanner__7.png"
            alt="photo">
    </div>
</div>
