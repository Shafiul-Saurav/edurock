@extends('frontend.layouts.master')

@section('title', 'My Courses')

@push('frontend_style')
    @include('frontend.pages.common.style')
    <style>
        .user-card {
            /* border: 1px solid #edf0f5; */
            border-radius: 8px;
            /* padding: 28px; */
            margin-bottom: 30px;
        }

        .user-card .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
        }

        .user-card .header h4.title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .user-card .header-filters {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .user-card .header-filters .search-box {
            position: relative;
        }

        .user-card .header-filters .search-box input {
            height: 42px;
            padding-left: 36px;
            padding-right: 14px;
            border: 1px solid #edf0f5;
            border-radius: 6px;
            font-size: 13px;
        }

        .user-card .header-filters .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 13px;
        }

        .user-card .header-filters select {
            height: 42px;
            padding: 0 14px;
            border: 1px solid #edf0f5;
            border-radius: 6px;
            font-size: 13px;
            background: #fff;
            color: #374151;
        }

        /* Course Card Styling */
        .dashboard__content__wraper .gridarea__wraper {
            background: var(--whiteColor, #ffffff);
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 0 50px 10px rgba(95, 45, 237, 0.1);
            border: 1px solid #edf0f5;
            transition: all 0.3s ease;
            /* height: 100%; */
            display: flex;
            flex-direction: column;
            margin-bottom: 0;
        }

        .dashboard__content__wraper .gridarea__wraper:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(95, 45, 237, 0.12);
        }

        .dashboard__content__wraper .gridarea__img {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            /* height: 180px; */
            width: 100%;
            margin-bottom: 14px;
            flex-shrink: 0;
            background: #f8fafc;
        }

        .dashboard__content__wraper .gridarea__img a {
            display: block;
            width: 100%;
            /* height: 100%; */
        }

        .dashboard__content__wraper .gridarea__img img {
            width: 100%;
            /* height: 100%; */
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.4s ease;
        }

        .dashboard__content__wraper .gridarea__wraper:hover .gridarea__img img {
            transform: scale(1.06);
        }

        .dashboard__content__wraper .gridarea__small__button {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }

        .dashboard__content__wraper .gridarea__small__button .grid__badge {
            background: rgba(95, 45, 237, 0.9);
            backdrop-filter: blur(4px);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 4px;
            line-height: 1.2;
        }

        .dashboard__content__wraper .gridarea__discount__badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            z-index: 2;
        }

        .dashboard__content__wraper .gridarea__discount__badge span {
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

        .dashboard__content__wraper .gridarea__small__icon {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 2;
        }

        .dashboard__content__wraper .gridarea__small__icon a {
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

        .dashboard__content__wraper .gridarea__small__icon a:hover {
            background: #ff4757;
            color: #fff;
        }

        .dashboard__content__wraper .gridarea__content {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .dashboard__content__wraper .gridarea__list {
            margin-bottom: 10px;
        }

        .dashboard__content__wraper .gridarea__list ul {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 !important;
            margin: 0 !important;
            list-style: none !important;
        }

        .dashboard__content__wraper .gridarea__list ul li {
            font-size: 13px !important;
            color: #6b7280 !important;
            font-weight: 500 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
            width: auto !important;
            white-space: nowrap !important;
        }

        .dashboard__content__wraper .gridarea__list ul li i {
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

        .dashboard__content__wraper .gridarea__heading h3 a {
            color: var(--headingColor, var(--blackColor, #222));
            transition: color 0.25s ease;
        }

        .dashboard__content__wraper .gridarea__heading h3 a:hover {
            color: var(--primaryColor, #5f2ded);
        }

        .dashboard__content__wraper .gridarea__wraper .gridarea__content .gridarea__price {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .dashboard__content__wraper .gridarea__wraper .gridarea__content .gridarea__price .price__main {
            display: flex;
            align-items: baseline;
            gap: 6px;
            line-height: 1.2;
        }

        .dashboard__content__wraper .gridarea__price .price__current {
            font-size: 16px;
            font-weight: 700;
            color: var(--primaryColor, #5f2ded);
            margin-right: 0;
        }

        .grid__course__status {
            padding-top: 0;
        }

        .dashboard__content__wraper .gridarea__price .price__current.text-success {
            color: #10b981 !important;
        }

        .dashboard__content__wraper .gridarea__bottom {
            margin-top: 8px;
            border-top: 1px solid #edf0f5;
            padding-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dashboard__content__wraper .gridarea__bottom .gridarea__small__img {
            display: flex;
            align-items: center;
        }

        .dashboard__content__wraper .gridarea__wraper .gridarea__content .gridarea__price .price__main {
            margin-left: 0 !important;
        }

        .gridarea__wraper .gridarea__content .gridarea__price span {
            margin-left: 0 !important;
        }

        .dashboard__content__wraper .gridarea__bottom .gridarea__small__img img {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid var(--primaryColor, #5f2ded);
        }

        .dashboard__content__wraper .gridarea__bottom .gridarea__small__content h6 {
            font-size: 12px;
            font-weight: 600;
            margin: 0;
            color: #374151;
        }

        .dashboard__content__wraper .gridarea__star {
            display: flex;
            align-items: center;
            gap: 2px;
            font-size: 12px;
            color: #f59e0b;
        }

        .dashboard__content__wraper .gridarea__star span {
            font-size: 11px;
            color: #9ca3af;
            font-weight: 500;
            margin-left: 3px;
        }

        .is_dark .dashboard__content__wraper .gridarea__wraper {
            background: var(--whiteColor);
            border-color: rgba(255, 255, 255, 0.15);
        }

        .is_dark .dashboard__content__wraper .gridarea__heading h3 a {
            color: #ffffff;
        }

        .is_dark .dashboard__content__wraper .gridarea__bottom {
            border-top-color: rgba(255, 255, 255, 0.15);
        }

        .is_dark .dashboard__content__wraper .gridarea__bottom .gridarea__small__content h6 {
            color: #ffffff;
        }

        @media (max-width: 575.98px) {
            .dashboard__content__wraper .gridarea__wraper {
                padding: 5px;
            }

            .dashboard__content__wraper .gridarea__list ul li {
                font-size: 10px !important;
            }

            .gridarea__wraper .gridarea__content .gridarea__heading h3 {
                font-size: 13px;
            }

            .gridarea__wraper .gridarea__content .gridarea__price {
                font-size: 10px;
            }

            .gridarea__wraper .gridarea__content .gridarea__bottom {
                padding-top: 5px;
            }

            .dashboard__content__wraper .gridarea__price .price__old {
                font-size: 10px;
                /* color: #9ca3af; */
            }

            .dashboard__content__wraper .gridarea__bottom .gridarea__small__img img {
                width: 18px;
                height: 18px;
            }

            .gridarea__wraper .gridarea__content .gridarea__bottom .gridarea__star {
                font-size: 8px;
            }

            .dashboard__content__wraper .gridarea__star {
                gap: 0;
            }

            .default__button {
                padding: 10px 12px;
                font-size: 12px;
            }

            .dashboard__content__wraper .gridarea__price .price__current {
                font-size: 10px;
            }
        }
    </style>
@endpush

@section('frontend_content')
    @php
        $headerUser = $user ?? auth()->user();
        $headerProfileImage =
            $profileImage?->profile_image ?? ($headerUser?->profile?->profileImage?->profile_image ?? null);
        $headerEnrolledCount =
            $headerUser?->courseOrders()->where('status', 'Enrolled')->where('payment_status', 'Completed')->count() ??
            0;
        $headerCertificateCount =
            \App\Models\CreateCertificate::where('user_id', $headerUser?->id)->where('status', 'approved')->count() ??
            0;
    @endphp

    <div class="dashboardarea">
        <div class="container full__width__padding">
            <div class="row">
                <div class="col-xl-12">
                    <div class="dashboardarea__wraper">
                        <div class="dashboardarea__img">
                            <div class="dashboardarea__inner student__dashboard__inner">
                                <div class="dashboardarea__left">
                                    <div class="dashboardarea__left__img"><img loading="lazy"
                                            src="{{ $headerProfileImage ? asset($headerProfileImage) : asset('assets/frontend/img/testimonial/images.png') }}"
                                            alt="{{ $headerUser->name }}"></div>
                                    <div class="dashboardarea__left__content">
                                        <h4>{{ $headerUser->name }}</h4>
                                        <ul>
                                            <li><i class="fa-solid fa-book-open"></i> {{ $headerEnrolledCount }} Courses
                                                Enrolled</li>
                                            <li><i class="fa-solid fa-award"></i> {{ $headerCertificateCount }} Certificates
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="dashboardarea__right">
                                    <div class="dashboardarea__right__button"><a class="default__button"
                                            href="{{ route('courses') }}">Enroll A New Course <i
                                                class="fa-solid fa-arrow-right"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard">
        <div class="container full__width__padding">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-12">
                    @include('frontend.pages.account.sidebarmenu.sidebar')
                </div>
                <div class="col-xl-9 col-lg-9 col-md-12">
                    <div class="dashboard__content__wraper">
                        <div class="user-card">
                            <div class="header">
                                <h4 class="title">My Courses</h4>
                                <div class="header-filters">
                                    <div class="filter">
                                        <select name="status" id="status-filter">
                                            <option value="">All Status</option>
                                            <option value="1">In Progress</option>
                                            <option value="2">Completed</option>
                                        </select>
                                    </div>
                                    <div class="search-box">
                                        <input type="text" name="search" id="search-input"
                                            placeholder="Search courses..." />
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </div>
                                </div>
                            </div>

                            <div id="my-courses-container">
                                @include('frontend.pages.account.partials.mycourses_list')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
    <script>
        $(document).ready(function() {
            let debounceTimer;

            function fetchCourses(url = null) {
                if (!url) {
                    let urlParams = new URLSearchParams();
                    let search = $('#search-input').val();
                    let status = $('#status-filter').val();

                    if (search) urlParams.set('search', search);
                    if (status) urlParams.set('status', status);

                    url = window.location.pathname + '?' + urlParams.toString();
                }

                $('#my-courses-container').css('opacity', '0.5');

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        $('#my-courses-container').html(response.html);
                        $('#my-courses-container').css('opacity', '1');
                        history.pushState({}, '', url);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        $('#my-courses-container').css('opacity', '1');
                    }
                });
            }

            $(document).on('input', '#search-input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    fetchCourses();
                }, 300);
            });

            $(document).on('change', '#status-filter', function() {
                fetchCourses();
            });

            $(document).on('click', '#my-courses-container .main__page__pagination a', function(e) {
                e.preventDefault();
                let pageUrl = $(this).attr('href');
                if (pageUrl) {
                    fetchCourses(pageUrl);
                }
            });
        });
    </script>
@endpush
