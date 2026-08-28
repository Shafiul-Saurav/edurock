@extends('frontend.layouts.master')

@section('title', 'Dashboard')

@push('frontend_style')
    @include('frontend.pages.common.style')
    @include('frontend.pages.account.partials.order_table_styles')
    <style>
        .dashboard-summary-card {
            /* background: #fff; */
            border: 1px solid #edf0f5;
            border-radius: 8px;
            padding: 28px;
            margin-bottom: 30px;
        }

        .dashboard-summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .dashboard-summary-header h4 {
            margin: 0;
        }

        .dashboard-summary-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dashboard-role-badge,
        .dashboard-request-badge {
            display: inline-flex;
            align-items: center;
            padding: 9px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .dashboard-role-student {
            background: #e8e9ff;
            color: #3137b7;
        }

        .dashboard-role-instructor,
        .dashboard-request-approved {
            background: #e2f3cc;
            color: #579b0b;
        }

        .dashboard-request-pending {
            background: #fff3cd;
            color: #856404;
        }

        .dashboard-request-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .dashboard-instructor-btn {
            border: 0;
            background: transparent;
            color: #5F2DED;
            font-weight: 700;
            padding: 8px 0;
        }

        .dashboard-instructor-btn:hover {
            color: #4a1ec9;
        }

        .dashboard-summary-widget {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 132px;
            padding: 28px 36px;
            border: 1px solid #edf0f5;
            border-radius: 8px;
        }

        .dashboard-summary-widget h1 {
            margin: 0 0 8px;
            font-size: 28px;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .dashboard-summary-widget span {
            color: #45556d;
            font-size: 16px;
            font-weight: 600;
        }

        .dashboard-summary-widget .icon {
            display: grid;
            width: 84px;
            height: 84px;
            flex: 0 0 84px;
            place-items: center;
            border-radius: 20px;
            background: #e8e9ff;
            color: #5F2DED;
            font-size: 30px;
        }

        .dashboard-profile-summary {
            padding: 24px 16px 18px;
            text-align: center;
        }

        .dashboard-profile-image {
            position: relative;
            width: 126px;
            height: 126px;
            margin: 0 auto 14px;
        }

        .dashboard-profile-image img {
            width: 100%;
            height: 100%;
            border: 3px solid #5F2DED;
            border-radius: 50%;
            object-fit: cover;
        }

        .dashboard-profile-upload {
            position: absolute;
            right: -2px;
            bottom: 3px;
            display: grid;
            width: 34px;
            height: 34px;
            cursor: pointer;
            place-items: center;
            border: 3px solid #f2277e;
            border-radius: 50%;
            background: #000;
            color: #f2277e
        }

        #profileImageInput {
            display: none;
        }

        .dashboard-profile-summary h5 {
            margin-bottom: 4px;
        }

        .dashboard-profile-summary p {
            margin-bottom: 16px;
            color: #6b7a90;
            overflow-wrap: anywhere;
        }

        .dashboard-profile-completion {
            padding: 10px;
            border: 1px solid #edf0f5;
            border-radius: 8px;
            text-align: left;
        }

        .dashboard-profile-completion>div:first-child {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 11px;
        }

        .dashboard-profile-completion small {
            display: block;
            margin-top: 5px;
            color: #1ec902;
            font-size: 10px;
            font-weight: 600;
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
            margin-bottom: 24px;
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
            .dashboard-summary-card {
                padding: 20px 16px;
            }

            .dashboard-summary-widget {
                padding: 22px 20px;
            }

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
    <div class="dashboardarea">
        <div class="container full__width__padding">
            <div class="row">
                <div class="col-xl-12">
                    <div class="dashboardarea__wraper">
                        <div class="dashboardarea__img">
                            <div class="dashboardarea__inner student__dashboard__inner">
                                <div class="dashboardarea__left">
                                    <div class="dashboardarea__left__img"><img loading="lazy"
                                            src="{{ $profileImage?->profile_image ? asset($profileImage->profile_image) : asset('assets/frontend/img/testimonial/images.png') }}"
                                            alt="{{ $user->name }}"></div>
                                    <div class="dashboardarea__left__content">
                                        <h4>{{ $user->name }}</h4>
                                        <ul>
                                            <li><i class="fa-solid fa-book-open"></i> {{ $enrolledCount }} Courses
                                                Enrolled</li>
                                            <li><i class="fa-solid fa-award"></i> {{ $certificateCount }} Certificates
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
                        <div class="dashboard-summary-card">
                            <div class="dashboard-summary-header">
                                <h4>Summary</h4>
                                <div class="dashboard-summary-actions">
                                    @if (auth()->user()->role_id == 7)
                                        <span class="dashboard-role-badge dashboard-role-instructor">Instructor</span>
                                    @else
                                        <span class="dashboard-role-badge dashboard-role-student">Student</span>
                                        @if (auth()->user()->role_id == 4)
                                            @if ($instructorRequest && $instructorRequest->status === 'pending')
                                                <span class="dashboard-request-badge dashboard-request-pending">Request
                                                    Pending</span>
                                            @elseif ($instructorRequest && $instructorRequest->status === 'approved')
                                                <span class="dashboard-request-badge dashboard-request-approved">Request
                                                    Approved</span>
                                            @elseif ($instructorRequest && $instructorRequest->status === 'rejected')
                                                <span class="dashboard-request-badge dashboard-request-rejected">Request
                                                    Rejected</span>
                                            @else
                                                <button type="button" class="dashboard-instructor-btn"
                                                    id="openInstructorRequestModal">
                                                    <i class="fa-solid fa-chalkboard-user"></i> Become an Instructor
                                                </button>
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="dashboard-summary-widget">
                                        <div>
                                            <h1>{{ $user->name ?? 'N/A' }}</h1>
                                            <span>Welcome</span>
                                        </div>
                                        <div class="icon"><i class="fa-solid fa-user"></i></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="dashboard-summary-widget">
                                        <div>
                                            <h1>{{ $user->created_at?->format('M Y') ?? 'N/A' }}</h1>
                                            <span>Member Since</span>
                                        </div>
                                        <div class="icon"><i class="fa-solid fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dashboard__section__title">
                            <h4>My Courses</h4>
                        </div>
                        <div class="row">
                            <div class="col-xl-12" data-aos="fade-up">
                                <ul class="nav about__button__wrap dashboard__button__wrap" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation"><button class="single__tab__link active"
                                            data-bs-toggle="tab" data-bs-target="#projects__one" type="button"
                                            role="tab">Enrolled Courses</button></li>
                                    <li class="nav-item" role="presentation"><button class="single__tab__link"
                                            data-bs-toggle="tab" data-bs-target="#projects__two" type="button"
                                            role="tab">Active Courses</button></li>
                                    <li class="nav-item" role="presentation"><button class="single__tab__link"
                                            data-bs-toggle="tab" data-bs-target="#projects__three" type="button"
                                            role="tab">Completed Courses</button></li>
                                </ul>
                            </div>
                            <div class="tab-content tab__content__wrapper" id="myTabContent" data-aos="fade-up">
                                @php
                                    $courseTabs = [
                                        'projects__one' => fn($order) => true,
                                        'projects__two' => fn($order) => $order->progress < 100,
                                        'projects__three' => fn($order) => $order->progress >= 100,
                                    ];
                                @endphp
                                @foreach ($courseTabs as $tabId => $filter)
                                    <div class="tab-pane fade {{ $loop->first ? 'active show' : '' }}"
                                        id="{{ $tabId }}" role="tabpanel">
                                        <div class="row">
                                            @forelse ($enrolledCourses->filter($filter) as $order)
                                                @php
                                                    $course = $order->course;
                                                    if (!$course) {
                                                        continue;
                                                    }
                                                    $courseType = $course->live_or_record ?? 'recorded';
                                                    if ($courseType === 'record') {
                                                        $courseType = 'recorded';
                                                    }
                                                    $priceType =
                                                        $course->free_or_paid === 'free' ||
                                                        $course->price == 0 ||
                                                        $course->price === null
                                                            ? 'free'
                                                            : 'paid';
                                                    $dataType = trim($courseType . ' ' . $priceType);
                                                    $btnText = $course->button_type ?? 'Enroll Now';
                                                    $buttonText = $btnText;
                                                    $isComingSoon = in_array($btnText, ['Comming Soon', 'Coming Soon']);
                                                    $discountedPrice = max(
                                                        0,
                                                        (float) ($course->price ?? 0) -
                                                            (float) ($course->discount ?? 0),
                                                    );
                                                    $discountPercent =
                                                        ($course->price ?? 0) > 0
                                                            ? round(
                                                                ((float) ($course->discount ?? 0) /
                                                                    (float) $course->price) *
                                                                    100,
                                                            )
                                                            : 0;
                                                    $courseImage = !empty($course->image)
                                                        ? asset('uploads/courses/' . $course->image)
                                                        : asset('assets/frontend/img/grid/grid_1.png');
                                                    $lessonCount =
                                                        $course->lessons_count ??
                                                        (method_exists($course, 'lessons')
                                                            ? $course->lessons()->count()
                                                            : 0);
                                                    $moduleCount =
                                                        $course->course_modules_count ??
                                                        (method_exists($course, 'courseModules')
                                                            ? $course->courseModules()->count()
                                                            : 0);
                                                    $mainTeacher = $course->teachers?->first();
                                                    $teacherName =
                                                        $mainTeacher?->user?->name ??
                                                        ($mainTeacher?->name ?? 'Instructor');
                                                    $teacherImage = !empty($mainTeacher?->profile_image)
                                                        ? asset('uploads/teachers/' . $mainTeacher->profile_image)
                                                        : asset('assets/frontend/img/grid/grid_small_1.jpg');
                                                    $rating = method_exists($course, 'averageRating')
                                                        ? $course->averageRating() ?? 0
                                                        : 0;
                                                    $reviews = method_exists($course, 'reviewCount')
                                                        ? $course->reviewCount() ?? 0
                                                        : 0;
                                                    $progress = $order->progress ?? 0;
                                                @endphp
                                                <div class="col-xl-4 col-lg-6 col-md-6 col-6 px-1 px-sm-2 mb-2 mb-md-3"
                                                    data-course-type="{{ $dataType }}">
                                                    <div class="gridarea__wraper">
                                                        <div class="gridarea__img">
                                                            <a href="{{ route('course.details', $course->id) }}">
                                                                <img loading="lazy" src="{{ $courseImage }}"
                                                                    alt="{{ $course->name }}">
                                                            </a>
                                                            <div class="gridarea__small__button">
                                                                <div class="grid__badge">
                                                                    {{ $course->category?->name ?? 'Course' }}</div>
                                                            </div>
                                                            @if ($course->discount && $course->discount > 0 && $discountPercent > 0)
                                                                <div class="gridarea__discount__badge">
                                                                    <span>{{ $discountPercent }}% OFF</span>
                                                                </div>
                                                            @endif
                                                            <div class="gridarea__small__icon">
                                                                <a href="#"><i class="icofont-heart-alt"></i></a>
                                                            </div>
                                                        </div>
                                                        <div class="gridarea__content">
                                                            <div class="gridarea__list">
                                                                <ul>
                                                                    <li>
                                                                        <i class="icofont-book-alt"></i>
                                                                        {{ $lessonCount }} Lessons
                                                                    </li>
                                                                    <li>
                                                                        <i class="icofont-clock-time"></i>
                                                                        {{ $moduleCount }} Modules
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div
                                                                class="gridarea__heading d-flex justify-content-between align-items-center gap-1">
                                                                <h3 class="mb-0">
                                                                    <a href="{{ route('course.details', $course->id) }}"
                                                                        title="{{ $course->name }}">
                                                                        {{ Str::limit($course->name, 50) }}
                                                                    </a>
                                                                </h3>
                                                                <span
                                                                    class="course__type__badge {{ strtolower($courseType) === 'live' ? 'badge-live' : 'badge-recorded' }}">
                                                                    {{ ucfirst($courseType) }}
                                                                </span>
                                                            </div>
                                                            <div class="gridarea__price">
                                                                @if ($priceType === 'free')
                                                                    <div class="price__main">
                                                                        <span
                                                                            class="price__current text-success">Free</span>
                                                                    </div>
                                                                @elseif ($course->discount && $course->discount > 0)
                                                                    <div class="price__main">
                                                                        <span
                                                                            class="price__current">{{ number_format($discountedPrice, 2) }}
                                                                            Tk</span>
                                                                        <del class="price__old">/
                                                                            {{ number_format($course->price, 2) }} Tk</del>
                                                                    </div>
                                                                @else
                                                                    <div class="price__main">
                                                                        <span
                                                                            class="price__current">{{ number_format($course->price, 2) }}
                                                                            Tk</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="gridarea__bottom">
                                                                <a href="{{ route('course.details', $course->id) }}">
                                                                    <div class="gridarea__small__img">
                                                                        <img loading="lazy" src="{{ $teacherImage }}"
                                                                            alt="{{ $teacherName }}">
                                                                        <div class="gridarea__small__content">
                                                                            <h6 title="{{ $teacherName }}">
                                                                                {{ Str::limit($teacherName, 18) }}</h6>
                                                                        </div>
                                                                    </div>
                                                                </a>

                                                                <div class="gridarea__star">
                                                                    @for ($s = 1; $s <= 5; $s++)
                                                                        <i class="icofont-star"
                                                                            style="color: {{ $s <= round($rating) ? '#f59e0b' : ($rating > 0 ? '#e0e0e0' : '#f59e0b') }};"></i>
                                                                    @endfor
                                                                    <span>({{ $reviews }})</span>
                                                                </div>
                                                            </div>

                                                            <div class="grid__course__status populerarea__button mt-3">
                                                                <div class="progress mb-2"
                                                                    style="height: 6px; border-radius: 4px;">
                                                                    <div class="progress-bar" role="progressbar"
                                                                        aria-valuenow="{{ $progress }}"
                                                                        aria-valuemin="0" aria-valuemax="100"
                                                                        style="width:{{ $progress }}%; background-color: #5F2DED; border-radius: 4px;">
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="d-flex justify-content-between align-items-center mb-2">
                                                                    <span class="small text-muted"
                                                                        style="font-size: 11px; font-weight: 600;">Course
                                                                        Progress</span>
                                                                    <span class="small fw-bold"
                                                                        style="font-size: 11px; color: #5F2DED;">{{ $progress }}%</span>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex flex-column gap-2 mt-1">
                                                                <a href="{{ route('course.video', ['course_id' => $course->id]) }}"
                                                                    class="default__button py-1 w-100 text-center">
                                                                    Continue Learning <i
                                                                        class="fa-solid fa-arrow-right"></i>
                                                                </a>
                                                                @if ($progress >= 100)
                                                                    <a href="{{ route('user.certificates') }}"
                                                                        class="default__button default__button--2 py-1 w-100 text-center">
                                                                        View Certificate <i
                                                                            class="fa-solid fa-certificate"></i>
                                                                    </a>
                                                                @else
                                                                    <a href="{{ route('course.details', $course->id) }}"
                                                                        class="default__button default__button--3 py-1 w-100 text-center">
                                                                        Course Details <i
                                                                            class="fa-solid fa-circle-info"></i>
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="col-12">
                                                    <p class="text-center py-4 text-muted">No courses found.</p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="user-card mt-5 mb-0">
                            <div class="header">
                                <h4 class="title">Recent Orders</h4>
                                <div class="header-right"><a href="{{ route('user.course.orders') }}"
                                        class="theme-btn">View All <i class="fas fa-arrow-right"></i></a></div>
                            </div>
                            <div class="user-table table-responsive">
                                <table class="table table-borderless text-nowrap account-orders-table">
                                    <thead>
                                        <tr>
                                            <th>#Order No</th>
                                            <th>Purchased Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentOrders as $order)
                                            @php
                                                $status = strtolower($order->payment_status ?: $order->status);
                                                $badgeClass = match ($status) {
                                                    'completed', 'enrolled' => 'badge-success',
                                                    'pending' => 'badge-info',
                                                    'failed', 'cancelled' => 'badge-danger',
                                                    default => 'badge-primary',
                                                };
                                            @endphp
                                            <tr>
                                                <td><span
                                                        class="code">{{ $order->order_number ?? sprintf('#%s', str_pad($order->id, 6, '0', STR_PAD_LEFT)) }}</span>
                                                </td>
                                                <td>{{ $order->created_at?->format('F j, Y') }}</td>
                                                <td>{{ $order->currency ?? 'BDT' }}{{ number_format($order->amount, 2) }}
                                                </td>
                                                <td><span class="status-badge {{ $badgeClass }}">{{ $order->payment_status ? ucfirst($order->payment_status) : ucfirst($order->status) }}</span>
                                                </td>
                                                <td>
                                                    <div class="action-dropdown dropdown">
                                                        <button class="action-icon-btn" type="button" data-bs-toggle="dropdown"
                                                            aria-expanded="false" aria-label="Order actions" title="Order actions">
                                                            <i class="fa-solid fa-ellipsis"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('course.details', $order->course_id) }}"><i class="fa-solid fa-eye me-2"></i> View Course</a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('course.order.details', $order->id) }}"><i class="fa-solid fa-file-lines me-2"></i> View Order Details</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty <tr>
                                                <td colspan="5" class="text-center">No orders found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (auth()->user()->role_id == 4 && !$instructorRequest)
        <div class="modal fade" id="instructorRequestModal" tabindex="-1" aria-labelledby="instructorRequestModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="instructorRequestModalLabel">Become an Instructor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="instructorRequestForm" action="{{ route('instructor.request.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <p class="text-muted mb-3">Fill in your details below and submit your request for admin review.
                            </p>
                            <div class="mb-3">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea name="bio" id="bio" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="qualification" class="form-label">Qualification</label>
                                <textarea name="qualification" id="qualification" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="alert alert-info mb-0">Your profile must be 100% complete before sending the
                                request.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success"><i
                                    class="fa-solid fa-paper-plane me-2"></i>Send Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
    <script>
        $(function() {
            $('#openInstructorRequestModal').on('click', function(event) {
                event.preventDefault();
                @if ($profileCompletionPercentage < 100)
                    Swal.fire({
                        icon: 'warning',
                        title: 'Profile Incomplete',
                        text: 'To make request you need to complete your profile 100%.',
                        confirmButtonText: 'OK'
                    });
                @else
                    $('#instructorRequestModal').modal('show');
                @endif
            });

            $('#instructorRequestForm').on('submit', function(event) {
                event.preventDefault();
                const form = $(this);
                const submitButton = form.find('button[type=submit]');
                submitButton.prop('disabled', true);
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: response.type === 'success' ? 'success' : 'error',
                            title: response.type === 'success' ? 'Request Sent' :
                                'Request Failed',
                            text: response.message,
                            confirmButtonText: 'OK'
                        });
                        if (response.type === 'success') {
                            $('#instructorRequestModal').modal('hide');
                            setTimeout(function() {
                                window.location.reload();
                            }, 1200);
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request Failed',
                            text: xhr.responseJSON?.message || 'Something went wrong.',
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        submitButton.prop('disabled', false);
                    }
                });
            });
        });
    </script>
@endpush
