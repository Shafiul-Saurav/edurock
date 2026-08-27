@extends('frontend.layouts.master')

@section('title', 'Home')

@push('frontend_style')
    @include('frontend.pages.common.style')
    <style>
        .star-icon.active {
            color: #ffc107 !important;
        }

        .single__team {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #edf0f5;
            transition: all 0.35s ease;
            margin: 10px 0 15px 0;
        }

        .single__team:hover {
            transform: translateY(-8px);
            box-shadow: 0px 18px 45px rgba(0, 0, 0, 0.14);
        }

        .single__team .teamarea__img {
            overflow: hidden;
            margin-bottom: 0;
            position: relative;
        }

        .single__team .teamarea__img img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 14px 14px 0 0;
            transition: transform 0.5s ease;
        }

        .single__team:hover .teamarea__img img {
            transform: scale(1.05);
        }

        .single__team .teamarea__content {
            background: #ffffff;
            padding: 22px 16px 20px;
            border-radius: 0 0 14px 14px;
        }

        .single__team .teamarea__content h5 {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .single__team .teamarea__content h5 a {
            color: var(--blackColor, #222);
            transition: color 0.3s;
        }

        .single__team .teamarea__content h5 a:hover {
            color: var(--primaryColor, #5f2ded);
        }

        .single__team .teamarea__content p {
            font-size: 14px;
            color: #68a900;
            font-weight: 600;
            margin: 0;
        }

        .single__testimonial__wraper {
            height: 100%;
            transition: all 0.3s ease;
        }

        .single__testimonial__wraper:hover {
            transform: translateY(-5px);
        }

        .mentor-slider-wrap,
        .testimonial-slider-wrap {
            position: relative;
            padding: 0 10px;
        }

        .slick-slide {
            height: auto;
        }

        .slick-dots {
            display: flex !important;
            justify-content: center;
            list-style: none;
            padding: 0;
            margin: 25px 0 0 0;
            gap: 8px;
        }

        .slick-dots li {
            margin: 0;
        }

        .slick-dots li button {
            font-size: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #d1d5db;
            border: none;
            padding: 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slick-dots li.slick-active button {
            background: var(--primaryColor, #5f2ded);
            width: 26px;
            border-radius: 10px;
        }

        .slick-arrow.prev_class,
        .slick-arrow.next_class {
            position: absolute;
            top: 40%;
            transform: translateY(-50%);
            z-index: 5;
            width: 42px;
            height: 42px;
            background: #fff;
            border-radius: 50%;
            display: flex !important;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            color: var(--blackColor, #222);
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .slick-arrow.prev_class {
            left: -15px;
        }

        .slick-arrow.next_class {
            right: -15px;
        }

        .slick-arrow.prev_class:hover,
        .slick-arrow.next_class:hover {
            background: var(--primaryColor, #5f2ded);
            color: #fff;
        }

        @media (max-width: 767px) {
            .slick-arrow.prev_class {
                left: 0px;
            }

            .slick-arrow.next_class {
                right: 0px;
            }
        }

        /* Popular Courses Equal Height Grid Styles */
        .gridarea .grid-item {
            display: flex;
            flex-direction: column;
            margin-bottom: 24px;
        }

        .gridarea .gridarea__wraper {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
            /* background: #ffffff; */
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 0 50px 10px rgba(95, 45, 237, 0.1);
            border: 1px solid #edf0f5;
            transition: all 0.3s ease;
            margin-bottom: 0;
        }

        .gridarea .gridarea__wraper:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(95, 45, 237, 0.12);
        }

        .gridarea .gridarea__img {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            height: 180px;
            width: 100%;
            margin-bottom: 14px;
            flex-shrink: 0;
            background: #f8fafc;
        }

        .gridarea .gridarea__img a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .gridarea .gridarea__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.4s ease;
        }

        .gridarea .gridarea__wraper:hover .gridarea__img img {
            transform: scale(1.06);
        }

        .gridarea .gridarea__small__button {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }

        .gridarea .gridarea__small__button .grid__badge {
            background: rgba(95, 45, 237, 0.9);
            backdrop-filter: blur(4px);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 4px;
            line-height: 1.2;
        }

        .gridarea .gridarea__discount__badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            z-index: 2;
        }

        .gridarea .gridarea__discount__badge span {
            background: #ff4757;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            line-height: 1.2;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 2px 6px rgba(255, 71, 87, 0.35);
            letter-spacing: 0.3px;
        }

        .gridarea .gridarea__small__icon {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 2;
        }

        .gridarea .gridarea__small__icon a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(4px);
            border-radius: 50%;
            color: #4b5563;
            font-size: 13px;
            transition: all 0.25s ease;
        }

        .gridarea .gridarea__small__icon a:hover {
            background: #ff4757;
            color: #fff;
        }

        .gridarea .gridarea__content {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .gridarea__wraper .gridarea__content .gridarea__list,
        .gridarea .gridarea__list {
            margin-bottom: 10px;
        }

        .gridarea__wraper .gridarea__content .gridarea__list ul,
        .gridarea .gridarea__list ul {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 !important;
            margin: 0 !important;
            list-style: none !important;
        }

        .gridarea__wraper .gridarea__content .gridarea__list ul li,
        .gridarea .gridarea__list ul li {
            font-size: 13px !important;
            color: #6b7280 !important;
            font-weight: 500 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
            width: auto !important;
            white-space: nowrap !important;
        }

        .gridarea__wraper .gridarea__content .gridarea__list ul li i,
        .gridarea .gridarea__list ul li i {
            color: var(--primaryColor, #5f2ded) !important;
            font-size: 14px !important;
            margin-right: 0 !important;
        }

        .course__type__badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 8px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            text-transform: capitalize;
            line-height: 1;
            white-space: nowrap;
            letter-spacing: 0.2px;
            flex-shrink: 0;
        }

        .course__type__badge.badge-live {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .course__type__badge.badge-recorded {
            background: #ede9fe;
            color: #6d28d9;
            border: 1px solid #ddd6fe;
        }

        .gridarea .gridarea__heading h3 a {
            color: var(--blackColor, #222);
            transition: color 0.25s ease;
        }

        .gridarea .gridarea__heading h3 a:hover {
            color: var(--primaryColor, #5f2ded);
        }

        .gridarea .gridarea__heading p {
            font-size: 13px;
            line-height: 1.45;
            color: #64748b;
            margin-bottom: 12px;
            height: 38px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .gridarea .gridarea__price {
            min-height: 32px;
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .gridarea .gridarea__price .price__main {
            display: flex;
            align-items: baseline;
            gap: 6px;
            line-height: 1.2;
        }

        .gridarea .gridarea__price .price__current {
            font-size: 16px;
            font-weight: 700;
            color: var(--primaryColor, #5f2ded);
        }

        .gridarea .gridarea__price .price__current.text-success {
            color: #10b981 !important;
        }

        .gridarea .gridarea__price .price__old {
            font-size: 12px;
            color: #9ca3af;
        }

        .gridarea .gridarea__bottom {
            margin-top: auto;
            border-top: 1px solid #edf0f5;
            padding-top: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .gridarea .gridarea__bottom .gridarea__small__img {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .gridarea .gridarea__bottom .gridarea__small__img img {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            object-fit: cover;
        }

        .gridarea .gridarea__bottom .gridarea__small__content h6 {
            font-size: 12px;
            font-weight: 600;
            margin: 0;
            color: #374151;
        }

        .gridarea .gridarea__bottom .gridarea__star {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            color: #f59e0b;
            white-space: nowrap;
        }

        .gridarea .gridarea__bottom .gridarea__star i {
            font-size: 13px;
            color: #f59e0b;
            line-height: 1;
        }

        .gridarea .gridarea__bottom .gridarea__star span {
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
            margin-left: 2px;
            line-height: 1;
        }

        .gridarea__wraper .gridarea__content .gridarea__price span {
            margin-left: 0;
        }

        @media (max-width: 575.98px) {
            .gridarea .grid-item {
                margin-bottom: 14px;
            }

            .gridarea .gridarea__wraper {
                padding: 5px;
                border-radius: 10px;
            }

            .gridarea .gridarea__img {
                height: 110px;
                margin-bottom: 8px;
                border-radius: 6px;
            }

            .gridarea .gridarea__img img {
                border-radius: 6px;
            }

            .gridarea .gridarea__small__button {
                top: 5px;
                left: 5px;
            }

            .gridarea .gridarea__small__button .grid__badge {
                font-size: 9px;
                padding: 2px 5px;
                border-radius: 3px;
            }

            .gridarea .gridarea__discount__badge {
                bottom: 5px;
                right: 5px;
            }

            .gridarea .gridarea__discount__badge span {
                font-size: 9px;
                padding: 2px 5px;
                border-radius: 3px;
            }

            .gridarea .gridarea__small__icon {
                top: 5px;
                right: 5px;
            }

            .gridarea .gridarea__small__icon a {
                width: 22px;
                height: 22px;
                font-size: 11px;
            }

            .gridarea__wraper .gridarea__content .gridarea__list,
            .gridarea .gridarea__list {
                margin-bottom: 6px;
            }

            .gridarea__wraper .gridarea__content .gridarea__list ul,
            .gridarea .gridarea__list ul {
                display: flex !important;
                flex-wrap: nowrap !important;
                justify-content: space-between !important;
                align-items: center !important;
                gap: 4px !important;
            }

            .gridarea__wraper .gridarea__content .gridarea__list ul li,
            .gridarea .gridarea__list ul li {
                font-size: 10px !important;
                width: auto !important;
                display: inline-flex !important;
                align-items: center !important;
                gap: 2px !important;
                white-space: nowrap !important;
            }

            .gridarea__wraper .gridarea__content .gridarea__list ul li i,
            .gridarea .gridarea__list ul li i {
                font-size: 11px !important;
                margin-right: 2px !important;
            }

            .gridarea__wraper .gridarea__content .gridarea__heading h3 {
                font-size: 13px;
                height: 20px;
                line-height: 1.35;
                margin-bottom: 4px;
            }

            .course__type__badge {
                padding: 2px 5px;
                font-size: 8px;
                border-radius: 3px;
            }

            .gridarea__wraper .gridarea__content .gridarea__price {
                /* min-height: 26px; */
                margin-bottom: 0px;
            }

            .gridarea .gridarea__price .price__current {
                font-size: 9px;
            }

            .gridarea .gridarea__price .price__old {
                font-size: 9px;
            }

            .gridarea .gridarea__bottom {
                padding-top: 6px;
            }

            .gridarea .gridarea__bottom .gridarea__small__img img {
                width: 18px;
                height: 18px;
            }

            .gridarea .gridarea__bottom .gridarea__small__content h6 {
                font-size: 10px;
            }

            .gridarea .gridarea__bottom .gridarea__star {
                display: inline-flex;
                align-items: center;
                gap: 1px;
                white-space: nowrap;
            }

            .gridarea .gridarea__bottom .gridarea__star i {
                font-size: 8px;
                line-height: 1;
            }

            .gridarea .gridarea__bottom .gridarea__star span {
                font-size: 9px;
                margin-left: 1px;
                line-height: 1;
            }

            .gridarea__wraper .gridarea__content .gridarea__price del {
                font-size: 10px;
            }
        }
    </style>
@endpush

@section('frontend_content')
    <!-- theme fixed shadow -->
    {{-- <div>
            <div class="theme__shadow__circle"></div>
            <div class="theme__shadow__circle shadow__right"></div>
        </div> --}}
    <!-- theme fixed shadow -->

    <!-- herobannerarea__section__start -->
    @include('frontend.pages.widgets.herobannerarea')
    <!-- herobannerarea__section__end-->

    <!-- brand__section__start -->
    @include('frontend.pages.widgets.brandareatwo')
    <!-- brand__section__end -->

    <!-- aboutarea__2__section__start -->
    @include('frontend.pages.widgets.aboutareatwo')
    <!-- aboutarea__2__section__end -->

    <!-- counter__section__start -->
    @include('frontend.pages.widgets.counterarea')
    <!-- counter__section__end-->

    <!-- grid__section__start -->
    @include('frontend.pages.widgets.gridarea')
    <!-- grid__section__end -->

    <!-- mentorarea__section__start -->
    @include('frontend.pages.widgets.mentorarea')
    <!-- mentorarea__section__end -->

    <!-- galleryarea__section__start -->
    @include('frontend.pages.widgets.galleryarea')
    <!-- galleryarea__section__end -->

    <!-- testimonialarea__section__start -->
    @include('frontend.pages.widgets.testimonialarea')
    <!-- testimonialarea__section__end -->

    <!-- blog__section__start -->
    @include('frontend.pages.widgets.blogarea')
    <!-- blog__section__end -->

@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')

    <script>
        $(document).ready(function() {
            // AOS Refresh Helper
            function refreshAOS() {
                if (typeof AOS !== 'undefined') {
                    AOS.refresh();
                }
            }

            // Initialize Mentor Slider
            function initMentorSlider() {
                var $mentorSlider = $('#mentor-slider');
                if ($mentorSlider.length && $mentorSlider.find('.mentor-slide-item').length > 0) {
                    if ($mentorSlider.hasClass('slick-initialized')) {
                        $mentorSlider.slick('unslick');
                    }
                    var count = $mentorSlider.find('.mentor-slide-item').length;
                    $mentorSlider.on('init setPosition reInit', function() {
                        refreshAOS();
                    });
                    $mentorSlider.slick({
                        infinite: count > 4,
                        slidesToShow: 4,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: true,
                        autoplay: true,
                        autoplaySpeed: 3000,
                        prevArrow: '<span class="prev_class slick-arrow"><i class="icofont-long-arrow-left"></i></span>',
                        nextArrow: '<span class="next_class slick-arrow"><i class="icofont-long-arrow-right"></i></span>',
                        responsive: [{
                                breakpoint: 1367,
                                settings: {
                                    slidesToShow: 4,
                                    infinite: count > 4
                                }
                            },
                            {
                                breakpoint: 993,
                                settings: {
                                    slidesToShow: 3,
                                    infinite: count > 3
                                }
                            },
                            {
                                breakpoint: 769,
                                settings: {
                                    slidesToShow: 2,
                                    infinite: count > 2
                                }
                            },
                            {
                                breakpoint: 500,
                                settings: {
                                    slidesToShow: 1,
                                    infinite: count > 1
                                }
                            }
                        ]
                    });
                }
            }

            // Initialize Testimonial Slider
            function initTestimonialSlider() {
                var $testSlider = $('#testimonial-active-slider');
                if ($testSlider.length && $testSlider.find('.testimonial-slide-item').length > 0) {
                    if ($testSlider.hasClass('slick-initialized')) {
                        $testSlider.slick('unslick');
                    }
                    var count = $testSlider.find('.testimonial-slide-item').length;
                    $testSlider.on('init setPosition reInit', function() {
                        refreshAOS();
                    });
                    $testSlider.slick({
                        infinite: count > 3,
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: true,
                        autoplay: true,
                        autoplaySpeed: 3500,
                        prevArrow: '<span class="prev_class slick-arrow"><i class="icofont-long-arrow-left"></i></span>',
                        nextArrow: '<span class="next_class slick-arrow"><i class="icofont-long-arrow-right"></i></span>',
                        responsive: [{
                                breakpoint: 1200,
                                settings: {
                                    slidesToShow: 2,
                                    infinite: count > 2
                                }
                            },
                            {
                                breakpoint: 768,
                                settings: {
                                    slidesToShow: 1,
                                    infinite: count > 1
                                }
                            }
                        ]
                    });
                }
            }

            // Run initial sliders
            initMentorSlider();
            initTestimonialSlider();
            refreshAOS();

            // Refresh Isotope Grid Helper
            function refreshGrid() {
                if (typeof $.fn.isotope !== 'undefined' && $('.grid').data('isotope')) {
                    $('.grid').isotope('layout');
                }
            }

            // Refresh AOS & Grid on images loaded and timers
            if ($.fn.imagesLoaded) {
                $('body').imagesLoaded(function() {
                    refreshAOS();
                    refreshGrid();
                });
            }
            setTimeout(function() {
                refreshAOS();
                refreshGrid();
            }, 300);
            setTimeout(function() {
                refreshAOS();
                refreshGrid();
            }, 800);
            setTimeout(function() {
                refreshAOS();
                refreshGrid();
            }, 1500);

            $(window).on('load', function() {
                refreshAOS();
                refreshGrid();
                setTimeout(function() {
                    refreshAOS();
                    refreshGrid();
                }, 500);
            });

            // Testimonial tab switching (Customer / Student)
            $(document).on('click', '.testimonial-tab-btn', function() {
                var $btn = $(this);
                if ($btn.hasClass('active')) return;

                $('.testimonial-tab-btn').removeClass('active');
                $btn.addClass('active');

                var targetTab = $btn.data('tab');
                var $slider = $('#testimonial-active-slider');

                if ($slider.hasClass('slick-initialized')) {
                    $slider.slick('unslick');
                }

                var newContent = targetTab === 'customer' ?
                    $('#customer-reviews-data').html() :
                    $('#student-reviews-data').html();

                $slider.html(newContent);
                initTestimonialSlider();
                refreshAOS();
            });

            // Testimonial Modal Open
            $(document).on('click', '#give-testimonial-btn', function() {
                $('#testimonialModal').modal('show');
            });

            // Star Rating Hover & Click
            $(document).on('mouseover', '.star-icon', function() {
                var val = $(this).data('value');
                $('.star-icon').each(function() {
                    if ($(this).data('value') <= val) {
                        $(this).addClass('active').removeClass('text-muted');
                    } else {
                        $(this).removeClass('active').addClass('text-muted');
                    }
                });
            });

            $(document).on('mouseout', '.star-icon', function() {
                var selected = $('#testimonial-rating').val();
                $('.star-icon').each(function() {
                    if (selected && $(this).data('value') <= selected) {
                        $(this).addClass('active').removeClass('text-muted');
                    } else {
                        $(this).removeClass('active').addClass('text-muted');
                    }
                });
            });

            $(document).on('click', '.star-icon', function() {
                var val = $(this).data('value');
                $('#testimonial-rating').val(val);
                validateReviewForm();
            });

            $(document).on('input', 'textarea[name="review"], input[name="short_description"]', validateReviewForm);

            function validateReviewForm() {
                var rating = $('#testimonial-rating').val();
                var review = $('textarea[name="review"]').val().trim();
                var shortDesc = $('input[name="short_description"]').val().trim();
                var btn = $('#submit-testimonial-btn');

                if (rating && review.length > 0 && review.length <= 200 && shortDesc.length <= 40) {
                    btn.prop('disabled', false);
                } else {
                    btn.prop('disabled', true);
                }
            }

            // AJAX submit for testimonial
            $(document).on('submit', '#testimonial-form', function(e) {
                e.preventDefault();
                var btn = $('#submit-testimonial-btn');
                btn.prop('disabled', true).text('Sending...');

                $.ajax({
                    url: "{{ route('testimonial.store') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        $('#testimonialModal').modal('hide');
                        $('#testimonial-form')[0].reset();
                        $('.star-icon').removeClass('active').addClass('text-muted');
                        btn.prop('disabled', false).text('Send Review');

                        Swal.fire({
                            icon: 'success',
                            title: res.success || 'Thank you for your review!',
                            confirmButtonColor: '#5f2ded'
                        }).then(function() {
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text('Send Review');
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors || {};
                            Swal.fire('Error', Object.values(errors).map(function(v) {
                                return v[0];
                            }).join('\n'), 'error');
                        } else if (xhr.status === 401) {
                            Swal.fire('Error', 'Please login to post a review.', 'error');
                        } else {
                            Swal.fire('Error', xhr.responseJSON?.error ||
                                'Failed to send review.', 'error');
                        }
                    }
                });
            });
        });
    </script>
@endpush
