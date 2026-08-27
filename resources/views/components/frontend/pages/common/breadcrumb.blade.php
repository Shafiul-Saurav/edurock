@props([
    'title' => 'Page Title',
    'breadcrumb' => [],
])

<style>
    .breadcrumbarea {
        padding: 130px 0 !important;
    }

    @media (max-width: 575.98px) {
        .breadcrumbarea {
            padding: 80px 0 !important;
        }

        .breadcrumb__content__wraper .breadcrumb__title h2 {
            line-height: 50px;
        }

    }
</style>

<!-- breadcrumbarea__section__start -->
<div class="breadcrumbarea" data-aos="fade-up">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper">
                    <div class="breadcrumb__title">
                        <h2 class="heading">{{ $title }}</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            @foreach ($breadcrumb as $item)
                                @if ($loop->last)
                                    <li>{{ $item['name'] }}</li>
                                @else
                                    <li><a href="{{ $item['url'] }}">{{ $item['name'] }}</a></li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="shape__icon__2">
        <img loading="lazy" class="shape__icon__img shape__icon__img__1"
            src="{{ asset('assets/frontend/img/herobanner/herobanner__1.png') }}" alt="photo">
        <img loading="lazy" class="shape__icon__img shape__icon__img__2"
            src="{{ asset('assets/frontend/img/herobanner/herobanner__2.png') }}" alt="photo">
        <img loading="lazy" class="shape__icon__img shape__icon__img__3"
            src="{{ asset('assets/frontend/img/herobanner/herobanner__3.png') }}" alt="photo">
        <img loading="lazy" class="shape__icon__img shape__icon__img__4"
            src="{{ asset('assets/frontend/img/herobanner/herobanner__5.png') }}" alt="photo">
    </div>
</div>
<!-- breadcrumbarea__section__end-->
