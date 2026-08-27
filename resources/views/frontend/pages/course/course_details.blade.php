@extends('frontend.layouts.master')

@section('title', $courseInfo->name . ' | Courses')

@push('frontend_style')
    @include('frontend.pages.common.style')
    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 4px;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            font-size: 1.5rem;
            color: #ccc;
            cursor: pointer;
            transition: color .2s;
        }

        .sidebar-card {
            background: transparent;
            border-radius: 20px;
            box-shadow: 0 0 50px 10px rgba(95, 45, 237, 0.1);
            padding: 15px;
            position: fixed;
            top: 110px !important;
            width: inherit;
            z-index: 10;
        }

        .sidebar-card .thumb {
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 15px;
            position: relative;
        }

        .sidebar-card .thumb img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 14px;
            display: block;
        }

        /* Course Video Button Styling */
        .registerarea__content.course__details__video {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 5;
            margin: 0;
        }

        .registerarea__content.course__details__video .registerarea__video {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .registerarea__content.course__details__video .video__pop__btn {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .registerarea__content.course__details__video .video-btn {
            width: 65px;
            height: 65px;
            line-height: 65px;
            background: var(--secondaryColor, #F2277E);
            color: #ffffff !important;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0;
            text-align: center;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
            box-shadow: 0 0 25px rgba(242, 39, 126, 0.6);
            text-decoration: none;
        }

        .registerarea__content.course__details__video .video-btn i {
            color: #ffffff !important;
            font-size: 22px;
            margin-left: 3px;
        }

        .registerarea__content.course__details__video .video-btn:hover {
            transform: scale(1.1);
            color: #ffffff !important;
        }

        @media (min-width: 992px) {
            .sidebar-scroll {
                max-height: calc(100vh - 90px - 310px);
                overflow-y: auto;
                scroll-behavior: smooth;
                padding-right: 6px;
                scrollbar-width: thin;
                scrollbar-color: transparent transparent;
            }

            .sidebar-scroll::-webkit-scrollbar {
                width: 6px;
            }

            .sidebar-scroll::-webkit-scrollbar-track {
                background: transparent;
                border-radius: 999px;
            }

            .sidebar-scroll::-webkit-scrollbar-thumb {
                background: transparent;
                border-radius: 999px;
                transition: background 0.2s ease;
            }

            .sidebar-scroll:hover::-webkit-scrollbar-track {
                background: rgba(0, 0, 0, 0.05);
            }

            .sidebar-scroll:hover::-webkit-scrollbar-thumb {
                background: var(--primaryColor, #5F2DED);
            }

            .sidebar-scroll:hover {
                scrollbar-color: var(--primaryColor, #5F2DED) rgba(0, 0, 0, 0.05);
            }
        }

        @media (max-width: 991px) {
            .sidebar-card {
                position: static !important;
                width: 100% !important;
                top: auto !important;
            }
        }

        /* Course Card Styling for Related Courses */
        .online__course__wrap .gridarea__wraper {
            background: var(--whiteColor, #ffffff);
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 0 50px 10px rgba(95, 45, 237, 0.1);
            border: 1px solid #edf0f5;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            margin: 0 8px;
        }

        .online__course__wrap .gridarea__wraper:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(95, 45, 237, 0.12);
        }

        .online__course__wrap .gridarea__img {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            height: 180px;
            width: 100%;
            margin-bottom: 14px;
            flex-shrink: 0;
            background: #f8fafc;
        }

        .online__course__wrap .gridarea__img a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .online__course__wrap .gridarea__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.4s ease;
        }

        .online__course__wrap .gridarea__wraper:hover .gridarea__img img {
            transform: scale(1.06);
        }

        .online__course__wrap .gridarea__small__button {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }

        .online__course__wrap .gridarea__small__button .grid__badge {
            background: rgba(95, 45, 237, 0.9);
            backdrop-filter: blur(4px);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 4px;
            line-height: 1.2;
        }

        .online__course__wrap .gridarea__discount__badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            z-index: 2;
        }

        .online__course__wrap .gridarea__discount__badge span {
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

        .online__course__wrap .gridarea__small__icon {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 2;
        }

        .online__course__wrap .gridarea__small__icon a {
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

        .online__course__wrap .gridarea__small__icon a:hover {
            background: #ff4757;
            color: #fff;
        }

        .online__course__wrap .gridarea__content {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .online__course__wrap .gridarea__list {
            margin-bottom: 10px;
        }

        .online__course__wrap .gridarea__list ul {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 !important;
            margin: 0 !important;
            list-style: none !important;
        }

        .online__course__wrap .gridarea__list ul li {
            font-size: 13px !important;
            color: #6b7280 !important;
            font-weight: 500 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
            width: auto !important;
            white-space: nowrap !important;
        }

        .online__course__wrap .gridarea__list ul li i {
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

        .online__course__wrap .gridarea__heading h3 a {
            color: var(--headingColor, var(--blackColor, #222));
            transition: color 0.25s ease;
        }

        .online__course__wrap .gridarea__heading h3 a:hover {
            color: var(--primaryColor, #5f2ded);
        }

        .online__course__wrap .gridarea__price {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .online__course__wrap .gridarea__price .price__main {
            display: flex;
            align-items: baseline;
            gap: 6px;
            line-height: 1.2;
        }

        .online__course__wrap .gridarea__price .price__current {
            font-size: 16px;
            font-weight: 700;
            color: var(--primaryColor, #5f2ded);
        }

        .online__course__wrap .gridarea__price .price__current.text-success {
            color: #10b981 !important;
        }

        .online__course__wrap .gridarea__price .price__old {
            font-size: 12px;
            color: #9ca3af;
        }

        .online__course__wrap .gridarea__bottom {
            margin-top: 8px;
            border-top: 1px solid #edf0f5;
            padding-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .online__course__wrap .gridarea__bottom .gridarea__small__img {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .online__course__wrap .gridarea__bottom .gridarea__small__img img {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid var(--primaryColor, #5f2ded);
        }

        .online__course__wrap .gridarea__bottom .gridarea__small__content h6 {
            font-size: 12px;
            font-weight: 600;
            margin: 0;
            color: #374151;
        }

        .online__course__wrap .gridarea__star {
            display: flex;
            align-items: center;
            gap: 2px;
            font-size: 12px;
            color: #f59e0b;
        }

        .online__course__wrap .gridarea__star span {
            font-size: 11px;
            color: #9ca3af;
            font-weight: 500;
            margin-left: 3px;
        }

        .is_dark .online__course__wrap .gridarea__wraper {
            background: var(--whiteColor);
            border-color: rgba(255, 255, 255, 0.15);
        }

        .is_dark .online__course__wrap .gridarea__heading h3 a {
            color: #ffffff;
        }

        .is_dark .online__course__wrap .gridarea__bottom {
            border-top-color: rgba(255, 255, 255, 0.15);
        }

        .is_dark .online__course__wrap .gridarea__bottom .gridarea__small__content h6 {
            color: #ffffff;
        }
    </style>
@endpush

@section('frontend_content')
    @php
        $mainTeacher = $courseInfo->teachers->first();
        $avgRating = $courseInfo->averageRating();
        $instructorName = optional(optional($mainTeacher)->user)->name ?? 'Instructor';
        $totalReviews = $courseInfo->reviewCount();
        $userHasReviewed = false;
        if (Auth::check()) {
            $userHasReviewed = $courseInfo->reviews()->where('user_id', Auth::id())->exists();
        }
        $starCounts = [];
        for ($s = 5; $s >= 1; $s--) {
            $starCounts[$s] = $courseInfo->reviews()->where('is_approved', 1)->where('rating', $s)->count();
        }
    @endphp

    {{-- Breadcrumb --}}
    <div class="breadcrumbarea breadcrumbarea--2">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <div class="breadcrumb__content__wraper" data-aos="fade-up">
                        <div class="breadcrumb__inner text-start">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>{{ $courseInfo->name }}</li>
                            </ul>
                        </div>
                    </div>
                    <div class="course__details__top--2">
                        <div class="course__button__wraper" data-aos="fade-up">
                            <div class="course__button">
                                @if ($courseInfo->category)
                                    <a
                                        href="{{ route('category.courses', $courseInfo->category->id) }}">{{ $courseInfo->category->name }}</a>
                                @endif
                                @if ($courseInfo->free_or_paid)
                                    <a class="course__2" href="#">{{ ucfirst($courseInfo->free_or_paid) }}</a>
                                @endif
                            </div>
                        </div>
                        <div class="course__details__heading" data-aos="fade-up">
                            <h3>{{ $courseInfo->name }}</h3>
                        </div>
                        <div class="course__details__price" data-aos="fade-up">
                            <ul>
                                <li>
                                    <div class="course__details__date">
                                        <i class="icofont-book-alt"></i> {{ $lessonCount }}
                                        {{ Str::plural('Lesson', $lessonCount) }}
                                    </div>
                                </li>
                                <li>
                                    <div class="course__details__date">
                                        <i class="icofont-education"></i> {{ $moduleCount }}
                                        {{ Str::plural('Module', $moduleCount) }}
                                    </div>
                                </li>
                                <li>
                                    <div class="course__star">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="icofont-star"
                                                style="color: {{ $i <= round($avgRating) ? '#f5a623' : '#ccc' }}"></i>
                                        @endfor
                                        <span>{{ $avgRating }} ({{ $totalReviews }}
                                            {{ Str::plural('Review', $totalReviews) }})</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="course__date">
                                        <p>Last Update:<span>
                                                {{ optional($courseInfo->updated_at)->format('M d, Y') }}</span></p>
                                    </div>
                                </li>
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

    <div class="blogarea__2 sp_top_100 sp_bottom_100">
        <div class="container">
            <div class="row">

                {{-- ===== Main Content Column ===== --}}
                <div class="col-xl-8 col-lg-8">
                    <div class="blog__details__content__wraper">
                        <div class="course__details__tab__wrapper" data-aos="fade-up">
                            <div class="row">
                                <div class="col-xl-12">
                                    <ul class="nav course__tap__wrap" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="single__tab__link" data-bs-toggle="tab"
                                                data-bs-target="#projects__two" type="button">
                                                <i class="icofont-book-alt"></i>Curriculum
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="single__tab__link active" data-bs-toggle="tab"
                                                data-bs-target="#projects__one" type="button">
                                                <i class="icofont-paper"></i>Description
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="single__tab__link" data-bs-toggle="tab"
                                                data-bs-target="#projects__three" type="button">
                                                <i class="icofont-star"></i>Reviews
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="single__tab__link" data-bs-toggle="tab"
                                                data-bs-target="#projects__four" type="button">
                                                <i class="icofont-teacher"></i>Instructor
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="tab-content tab__content__wrapper" id="myTabContent">

                                {{-- ===== Curriculum Tab ===== --}}
                                <div class="tab-pane fade" id="projects__two" role="tabpanel"
                                    aria-labelledby="projects__two">
                                    <div class="accordion content__cirriculum__wrap" id="accordionCurriculum">
                                        @forelse($lessons as $lessonIndex => $lesson)
                                            @php
                                                $collapseId = 'collapse_lesson_' . $lesson->id;
                                                $headingId = 'heading_lesson_' . $lesson->id;
                                                $lessonModules = $lesson->courseModules;
                                                $isFirst = $lessonIndex === 0;
                                            @endphp
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="{{ $headingId }}">
                                                    <button class="accordion-button {{ $isFirst ? '' : 'collapsed' }}"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#{{ $collapseId }}"
                                                        aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                                        aria-controls="{{ $collapseId }}">
                                                        {{ $lesson->title ?? ($lesson->name ?? 'Lesson ' . ($lessonIndex + 1)) }}
                                                        @if ($lessonModules->count() > 0)
                                                            <span>{{ $lessonModules->count() }}
                                                                {{ Str::plural('module', $lessonModules->count()) }}</span>
                                                        @endif
                                                    </button>
                                                </h2>
                                                <div id="{{ $collapseId }}"
                                                    class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}"
                                                    aria-labelledby="{{ $headingId }}"
                                                    data-bs-parent="#accordionCurriculum">
                                                    <div class="accordion-body">
                                                        @forelse($lessonModules as $module)
                                                            @php
                                                                $isFree = $module->free_paid === 'free';
                                                                $hasAccess =
                                                                    $isEnrolled ||
                                                                    $isFree ||
                                                                    $courseInfo->free_or_paid === 'free' ||
                                                                    $courseInfo->price == 0;
                                                            @endphp
                                                            <div class="scc__wrap">
                                                                <div class="scc__info">
                                                                    @if ($module->video_url ?? ($module->video_file ?? null))
                                                                        <i class="icofont-video-alt"></i>
                                                                        <h5><span>Video:</span>
                                                                            {{ $module->title ?? $module->name }}</h5>
                                                                    @else
                                                                        <i class="icofont-file-text"></i>
                                                                        <h5>{{ $module->title ?? $module->name }}</h5>
                                                                    @endif
                                                                </div>
                                                                <div class="scc__meta">
                                                                    @if ($module->duration ?? null)
                                                                        <span class="time"><i
                                                                                class="icofont-clock-time"></i>
                                                                            {{ $module->duration }}</span>
                                                                    @endif
                                                                    @if ($hasAccess)
                                                                        <a
                                                                            href="{{ route('course.video', ['course_id' => $courseInfo->id, 'module_id' => $module->id]) }}">
                                                                            <span class="question"><i
                                                                                    class="icofont-eye"></i> Preview</span>
                                                                        </a>
                                                                    @else
                                                                        <a href="#"><span><i
                                                                                    class="icofont-lock"></i></span></a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <p class="text-muted ps-3">No modules in this lesson.</p>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            @if ($modules->count() > 0)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="heading_all_modules">
                                                        <button class="accordion-button" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapse_all_modules" aria-expanded="true">
                                                            Course Modules
                                                            <span>{{ $modules->count() }}
                                                                {{ Str::plural('module', $modules->count()) }}</span>
                                                        </button>
                                                    </h2>
                                                    <div id="collapse_all_modules"
                                                        class="accordion-collapse collapse show"
                                                        data-bs-parent="#accordionCurriculum">
                                                        <div class="accordion-body">
                                                            @foreach ($modules as $module)
                                                                @php
                                                                    $isFree = $module->free_paid === 'free';
                                                                    $hasAccess =
                                                                        $isEnrolled ||
                                                                        $isFree ||
                                                                        $courseInfo->free_or_paid === 'free' ||
                                                                        $courseInfo->price == 0;
                                                                @endphp
                                                                <div class="scc__wrap">
                                                                    <div class="scc__info">
                                                                        @if ($module->video_url ?? ($module->video_file ?? null))
                                                                            <i class="icofont-video-alt"></i>
                                                                            <h5><span>Video:</span>
                                                                                {{ $module->title ?? $module->name }}</h5>
                                                                        @else
                                                                            <i class="icofont-file-text"></i>
                                                                            <h5>{{ $module->title ?? $module->name }}</h5>
                                                                        @endif
                                                                    </div>
                                                                    <div class="scc__meta">
                                                                        @if ($module->duration ?? null)
                                                                            <span class="time"><i
                                                                                    class="icofont-clock-time"></i>
                                                                                {{ $module->duration }}</span>
                                                                        @endif
                                                                        @if ($hasAccess)
                                                                            <a
                                                                                href="{{ route('course.video', ['course_id' => $courseInfo->id, 'module_id' => $module->id]) }}">
                                                                                <span class="question"><i
                                                                                        class="icofont-eye"></i>
                                                                                    Preview</span>
                                                                            </a>
                                                                        @else
                                                                            <a href="#"><span><i
                                                                                        class="icofont-lock"></i></span></a>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="p-4 text-center text-muted">
                                                    <p>Curriculum content will be available soon.</p>
                                                </div>
                                            @endif
                                        @endforelse

                                        @if ($exams->count() > 0)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="heading_exams">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapse_exams"
                                                        aria-expanded="false">
                                                        Course Exams
                                                        <span>{{ $exams->count() }}
                                                            {{ Str::plural('Exam', $exams->count()) }}</span>
                                                    </button>
                                                </h2>
                                                <div id="collapse_exams" class="accordion-collapse collapse"
                                                    data-bs-parent="#accordionCurriculum">
                                                    <div class="accordion-body">
                                                        @foreach ($exams as $exam)
                                                            <div class="scc__wrap">
                                                                <div class="scc__info">
                                                                    <i class="icofont-file-text"></i>
                                                                    <h5><span>Exam:</span>
                                                                        {{ $exam->name ?? $exam->title }}</h5>
                                                                </div>
                                                                <div class="scc__meta">
                                                                    @if ($exam->total_marks ?? null)
                                                                        <span><i class="icofont-question-circle"></i>
                                                                            {{ $exam->total_marks }} Marks</span>
                                                                    @endif
                                                                    @if ($isLoggedIn)
                                                                        <a
                                                                            href="{{ route('frontend.exam.start', ['course_id' => $courseInfo->id, 'exam_id' => $exam->id]) }}">
                                                                            <span class="question"><i
                                                                                    class="icofont-eye"></i> Start</span>
                                                                        </a>
                                                                    @else
                                                                        <span><i class="icofont-lock"></i></span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                {{-- End Curriculum Tab --}}

                                {{-- ===== Description Tab ===== --}}
                                <div class="tab-pane fade active show" id="projects__one" role="tabpanel"
                                    aria-labelledby="projects__one">
                                    <div class="experence__heading">
                                        <h5>About This Course</h5>
                                    </div>
                                    <div class="experence__description">
                                        @if ($courseInfo->description)
                                            <div class="description__1">{!! $courseInfo->description !!}</div>
                                        @else
                                            <p class="text-muted">No description available for this course.</p>
                                        @endif
                                        @if ($courseInfo->requirements ?? null)
                                            <div class="mt-4">
                                                <h6><strong>Requirements</strong></h6>
                                                <p>{{ $courseInfo->requirements }}</p>
                                            </div>
                                        @endif
                                        @if ($courseInfo->what_you_will_learn ?? null)
                                            <div class="mt-4">
                                                <h6><strong>What You'll Learn</strong></h6>
                                                <p>{{ $courseInfo->what_you_will_learn }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                {{-- End Description Tab --}}

                                {{-- ===== Reviews Tab ===== --}}
                                <div class="tab-pane fade" id="projects__three" role="tabpanel"
                                    aria-labelledby="projects__three">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                                        <div>
                                            <h4 class="mb-1">Student Reviews</h4>
                                            <p class="text-muted mb-0">Read feedback from learners who took this course.
                                            </p>
                                        </div>
                                        <div id="review-action-area">
                                            @auth
                                                @if (!$userHasReviewed)
                                                    <button type="button" class="default__button border-0"
                                                        id="give-review-btn">
                                                        Give Review <i class="icofont-ui-edit ms-1"></i>
                                                    </button>
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="default__button">
                                                    Login to Review <i class="icofont-sign-in ms-1"></i>
                                                </a>
                                            @endauth
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="review__box">
                                                <div class="review__number">{{ number_format($avgRating, 1) }}</div>
                                                <div class="review__icon">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="icofont-star"
                                                            style="color: {{ $i <= round($avgRating) ? '#f5a623' : '#ccc' }}"></i>
                                                    @endfor
                                                </div>
                                                <span>(<span id="review-count">{{ $totalReviews }}</span>
                                                    {{ Str::plural('Review', $totalReviews) }})</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col--30">
                                            <div class="review__wrapper">
                                                @for ($s = 5; $s >= 1; $s--)
                                                    @php
                                                        $count = $starCounts[$s] ?? 0;
                                                        $pct =
                                                            $totalReviews > 0
                                                                ? round(($count / $totalReviews) * 100)
                                                                : 0;
                                                    @endphp
                                                    <div class="single__progress__bar">
                                                        <div class="rating__text">{{ $s }} <i
                                                                class="icofont-star"></i></div>
                                                        <div class="progress">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: {{ $pct }}%"
                                                                aria-valuenow="{{ $pct }}" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <span class="rating-value">{{ $count }}</span>
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>

                                    <div class="property__facts__feature property__facts__feature__2">
                                        <h4>Customer Reviews</h4>
                                        <ul class="property__comment" id="review-list">
                                            @include('frontend.pages.course.partials.review_items', [
                                                'reviews' => $reviews,
                                            ])
                                        </ul>

                                        @if ($reviews->hasMorePages())
                                            <div class="text-center mt-4" id="load-more-container">
                                                <button type="button" class="default__button" id="load-more-reviews"
                                                    data-page="2">
                                                    Load More Reviews <i class="icofont-refresh ms-1"></i>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                {{-- End Reviews Tab --}}

                                {{-- ===== Instructor Tab ===== --}}
                                <div class="tab-pane fade" id="projects__four" role="tabpanel"
                                    aria-labelledby="projects__four">
                                    @forelse($courseInfo->teachers as $teacher)
                                        @php
                                            $tUser = optional($teacher->user);
                                            $tName = $tUser->name ?? 'Instructor';
                                            $tImg =
                                                optional(optional(optional($tUser->profile)->profileImage))
                                                    ->image_path ?? null;
                                            $tDesignation =
                                                optional($tUser->profile)->designation ??
                                                ($teacher->designation ?? 'Instructor');
                                            $tBio = optional($tUser->profile)->bio ?? ($teacher->bio ?? null);
                                        @endphp
                                        <div class="blogsidebar__content__wraper__2 tab__instructor mb-4">
                                            <div class="blogsidebar__content__inner__2">
                                                <div class="blogsidebar__img__2">
                                                    @if ($tImg)
                                                        <img loading="lazy" src="{{ asset('storage/' . $tImg) }}"
                                                            alt="{{ $tName }}">
                                                    @else
                                                        <img loading="lazy"
                                                            src="{{ asset('assets/frontend/img/blog/blog_10.png') }}"
                                                            alt="{{ $tName }}">
                                                    @endif
                                                </div>
                                                <div class="tab__instructor__inner">
                                                    <div class="blogsidebar__name__2">
                                                        <h5><a
                                                                href="{{ route('teacher.show', $teacher->id) }}">{{ $tName }}</a>
                                                        </h5>
                                                        <p>{{ $tDesignation }}</p>
                                                    </div>
                                                    @if ($tBio)
                                                        <div class="blog__sidebar__text__2">
                                                            <p>{{ Str::limit($tBio, 200) }}</p>
                                                        </div>
                                                    @endif
                                                    <div class="blogsidbar__icon__2">
                                                        <ul>
                                                            <li><a href="{{ $teacher->facebook ?? '#' }}"
                                                                    target="_blank"><i class="icofont-facebook"></i></a>
                                                            </li>
                                                            <li><a href="{{ $teacher->youtube ?? '#' }}"
                                                                    target="_blank"><i
                                                                        class="icofont-youtube-play"></i></a></li>
                                                            <li><a href="{{ $teacher->instagram ?? '#' }}"
                                                                    target="_blank"><i class="icofont-instagram"></i></a>
                                                            </li>
                                                            <li><a href="{{ $teacher->twitter ?? '#' }}"
                                                                    target="_blank"><i class="icofont-twitter"></i></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted p-4">No instructor information available.</p>
                                    @endforelse
                                </div>
                                {{-- End Instructor Tab --}}

                            </div>
                        </div>

                        {{-- ===== What You'll Learn (outside tabs) ===== --}}
                        @if ($courseInfo->what_you_will_learn ?? null)
                            <div class="course__list__wraper" data-aos="fade-up">
                                <div class="blog__details__heading__2">
                                    <h5>What You'll Learn</h5>
                                </div>
                                <div class="aboutarea__list__2 blog__details__list__2" data-aos="fade-up">
                                    <ul>
                                        @foreach (preg_split('/\r\n|\r|\n/', $courseInfo->what_you_will_learn) as $item)
                                            @if (trim($item))
                                                <li>
                                                    <i class="icofont-check"></i>
                                                    <p>{{ trim($item) }}</p>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        {{-- ===== Category / Share ===== --}}
                        <div class="blog__details__tag" data-aos="fade-up">
                            <ul>
                                <li class="heading__tag">Category</li>
                                @if ($courseInfo->category)
                                    <li><a
                                            href="{{ route('category.courses', $courseInfo->category->id) }}">{{ $courseInfo->category->name }}</a>
                                    </li>
                                @endif
                                @if ($courseInfo->subcategory ?? null)
                                    <li><a
                                            href="{{ route('subcategory.courses', $courseInfo->subcategory->id) }}">{{ $courseInfo->subcategory->name }}</a>
                                    </li>
                                @endif
                                @if ($courseInfo->course_level ?? null)
                                    <li><a href="#">{{ ucfirst($courseInfo->course_level) }}</a></li>
                                @endif
                            </ul>
                            <ul class="share__list">
                                <li class="heading__tag">Share</li>
                                <li>
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($courseInfo->name) }}"
                                        target="_blank">
                                        <i class="icofont-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                        target="_blank">
                                        <i class="icofont-facebook"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($courseInfo->name) }}"
                                        target="_blank">
                                        <i class="icofont-linkedin"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        {{-- ===== Related Courses ===== --}}
                        @if ($relatedCourses->count() > 0)
                            <div class="online__course__wrap">
                                <div class="instructor__heading__2" data-aos="fade-up">
                                    <h3>Related Courses</h3>
                                    <a href="{{ route('courses') }}">More Courses...</a>
                                </div>
                                <div class="row instructor__slider__active row__custom__class" data-aos="fade-up">
                                    @foreach ($relatedCourses as $related)
                                        @php
                                            $courseType = $related->live_or_record ?? 'recorded';
                                            if ($courseType === 'record') {
                                                $courseType = 'recorded';
                                            }
                                            $priceType =
                                                $related->free_or_paid === 'free' ||
                                                $related->price == 0 ||
                                                $related->price === null
                                                    ? 'free'
                                                    : 'paid';
                                            $dataType = trim($courseType . ' ' . $priceType);
                                            $btnText = $related->button_type ?? 'Enroll Now';
                                            $buttonText = $btnText;
                                            $isComingSoon = in_array($btnText, ['Comming Soon', 'Coming Soon']);
                                            $discountedPrice = max(
                                                0,
                                                (float) ($related->price ?? 0) - (float) ($related->discount ?? 0),
                                            );
                                            $discountPercent =
                                                ($related->price ?? 0) > 0
                                                    ? round(
                                                        ((float) ($related->discount ?? 0) /
                                                            (float) $related->price) *
                                                            100,
                                                    )
                                                    : 0;
                                            $courseImage = !empty($related->image)
                                                ? asset('uploads/courses/' . $related->image)
                                                : asset('assets/frontend/img/grid/grid_1.png');
                                            $lessonCount =
                                                $related->lessons_count ??
                                                (method_exists($related, 'lessons') ? $related->lessons()->count() : 0);
                                            $moduleCount =
                                                $related->course_modules_count ??
                                                (method_exists($related, 'courseModules')
                                                    ? $related->courseModules()->count()
                                                    : 0);
                                            $relTeacher = $related->teachers->first();
                                            $teacherName =
                                                $relTeacher?->user?->name ?? ($relTeacher?->name ?? 'Instructor');
                                            $teacherImage = !empty($relTeacher?->profile_image)
                                                ? asset('uploads/teachers/' . $relTeacher->profile_image)
                                                : asset('assets/frontend/img/grid/grid_small_1.jpg');
                                            $rating = method_exists($related, 'averageRating')
                                                ? $related->averageRating() ?? 0
                                                : 0;
                                            $reviews = method_exists($related, 'reviewCount')
                                                ? $related->reviewCount() ?? 0
                                                : 0;
                                        @endphp
                                        <div class="col-xl-6 column__custom__class" data-course-type="{{ $dataType }}">
                                            <div class="gridarea__wraper">
                                                <div class="gridarea__img">
                                                    <a href="{{ route('course.details', $related->id) }}">
                                                        <img loading="lazy" src="{{ $courseImage }}" alt="{{ $related->name }}">
                                                    </a>
                                                    <div class="gridarea__small__button">
                                                        <div class="grid__badge">{{ $related->category->name ?? 'Course' }}</div>
                                                    </div>
                                                    @if ($related->discount && $related->discount > 0 && $discountPercent > 0)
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
                                                                <i class="icofont-book-alt"></i> {{ $lessonCount }} Lessons
                                                            </li>
                                                            <li>
                                                                <i class="icofont-clock-time"></i> {{ $moduleCount }} Modules
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="gridarea__heading d-flex justify-content-between align-items-center gap-1">
                                                        <h3 class="mb-0">
                                                            <a href="{{ route('course.details', $related->id) }}" title="{{ $related->name }}">
                                                                {{ Str::limit($related->name, 55) }}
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
                                                                <span class="price__current text-success">Free</span>
                                                            </div>
                                                        @elseif ($related->discount && $related->discount > 0)
                                                            <div class="price__main">
                                                                <span class="price__current">{{ number_format($discountedPrice, 2) }} Tk</span>
                                                                <del class="price__old">/ {{ number_format($related->price, 2) }} Tk</del>
                                                            </div>
                                                        @else
                                                            <div class="price__main">
                                                                <span class="price__current">{{ number_format($related->price, 2) }} Tk</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="gridarea__bottom">
                                                        <a href="{{ route('course.details', $related->id) }}">
                                                            <div class="gridarea__small__img">
                                                                <img loading="lazy" src="{{ $teacherImage }}" alt="{{ $teacherName }}">
                                                                <div class="gridarea__small__content">
                                                                    <h6 title="{{ $teacherName }}">{{ Str::limit($teacherName, 18) }}</h6>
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
                                                    <div class="mt-2">
                                                        <a href="{{ route('course.details', $related->id) }}"
                                                            class="default__button py-1 w-100">{{ $btnText }} <i
                                                                class="fa-solid {{ $isComingSoon ? 'fa-clock' : 'fa-arrow-right' }}"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
                {{-- End Main Content --}}

                {{-- ===== Sidebar ===== --}}
                <div class="col-xl-4 col-lg-4" id="sidebarCol">
                    <div class="course__details__sidebar--2 sidebar-card">
                        <div class="event__sidebar__wraper p-0 border-0 shadow-none">

                            {{-- Course Thumbnail --}}
                            @php
                                $thumbSrc = null;
                                if (!empty($courseInfo->image)) {
                                    if (file_exists(public_path('uploads/courses/' . $courseInfo->image))) {
                                        $thumbSrc = asset('uploads/courses/' . $courseInfo->image);
                                    } elseif (file_exists(public_path('storage/' . $courseInfo->image))) {
                                        $thumbSrc = asset('storage/' . $courseInfo->image);
                                    } else {
                                        $thumbSrc = asset('uploads/courses/' . $courseInfo->image);
                                    }
                                } elseif (!empty($courseInfo->thumbnail)) {
                                    if (file_exists(public_path('storage/' . $courseInfo->thumbnail))) {
                                        $thumbSrc = asset('storage/' . $courseInfo->thumbnail);
                                    } elseif (file_exists(public_path('uploads/courses/' . $courseInfo->thumbnail))) {
                                        $thumbSrc = asset('uploads/courses/' . $courseInfo->thumbnail);
                                    } else {
                                        $thumbSrc = asset('storage/' . $courseInfo->thumbnail);
                                    }
                                }
                                $courseVideoUrl =
                                    $courseInfo->video_link ??
                                    ($courseInfo->intro_video_url ?? ($courseInfo->intro_video ?? null));
                            @endphp
                            <div class="blogarae__img__2 course__details__img__2 thumb m-0">
                                @if ($thumbSrc)
                                    <img loading="lazy" src="{{ $thumbSrc }}" alt="{{ $courseInfo->name }}">
                                @else
                                    <img loading="lazy" src="{{ asset('assets/frontend/img/blog/blog_7.png') }}"
                                        alt="{{ $courseInfo->name }}">
                                @endif
                                @if ($courseVideoUrl)
                                    <div class="registerarea__content course__details__video">
                                        <div class="registerarea__video">
                                            <div class="video__pop__btn">
                                                <a class="video-btn" href="{{ $courseVideoUrl }}">
                                                    <i class="icofont-ui-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Scrollable Details Area --}}
                            <div class="sidebar-scroll">
                                {{-- Price --}}
                                <div class="event__price__wraper mb-0 pt-3">
                                    <div class="event__price">
                                        @if ($courseInfo->free_or_paid === 'free' || $courseInfo->price == 0 || $courseInfo->price === null)
                                            <span class="text-success fw-bold fs-4">Free</span>
                                        @else
                                            ৳{{ number_format($courseInfo->price, 2) }}
                                            @if ($courseInfo->old_price ?? null)
                                                <del>/ ৳{{ number_format($courseInfo->old_price, 2) }}</del>
                                            @endif
                                        @endif
                                    </div>
                                    @if (($courseInfo->old_price ?? null) && ($courseInfo->price ?? null) && $courseInfo->old_price > $courseInfo->price)
                                        @php $discount = round((($courseInfo->old_price - $courseInfo->price) / $courseInfo->old_price) * 100); @endphp
                                        <div class="event__Price__button">
                                            <a href="#">{{ $discount }}% OFF</a>
                                        </div>
                                    @endif
                                </div>

                                {{-- Course Summary --}}
                                <div class="course__summery__lists">
                                    <ul>
                                        <li>
                                            <div class="course__summery__item">
                                                <span class="sb_label">Instructor:</span>
                                                <span class="sb_content">
                                                    @if ($mainTeacher)
                                                        <a
                                                            href="{{ route('teacher.show', $mainTeacher->id) }}">{{ $instructorName }}</a>
                                                    @else
                                                        N/A
                                                    @endif
                                                </span>
                                            </div>
                                        </li>
                                        @if ($courseInfo->start_date ?? null)
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Start Date</span>
                                                    <span
                                                        class="sb_content">{{ \Carbon\Carbon::parse($courseInfo->start_date)->format('d M Y') }}</span>
                                                </div>
                                            </li>
                                        @endif
                                        <li>
                                            <div class="course__summery__item">
                                                <span class="sb_label">Lessons</span>
                                                <span class="sb_content">{{ $lessonCount }}</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="course__summery__item">
                                                <span class="sb_label">Modules</span>
                                                <span class="sb_content">{{ $moduleCount }}</span>
                                            </div>
                                        </li>
                                        @if ($courseInfo->course_level ?? null)
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Skill Level</span>
                                                    <span
                                                        class="sb_content">{{ ucfirst($courseInfo->course_level) }}</span>
                                                </div>
                                            </li>
                                        @endif
                                        @if ($courseInfo->language ?? null)
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Language</span>
                                                    <span class="sb_content">{{ $courseInfo->language }}</span>
                                                </div>
                                            </li>
                                        @endif
                                        @if ($courseInfo->live_or_record ?? null)
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Type</span>
                                                    <span
                                                        class="sb_content">{{ ucfirst($courseInfo->live_or_record) }}</span>
                                                </div>
                                            </li>
                                        @endif
                                        <li>
                                            <div class="course__summery__item">
                                                <span class="sb_label">Exam</span>
                                                <span
                                                    class="sb_content">{{ $exams->count() > 0 ? 'Yes (' . $exams->count() . ')' : 'No' }}</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="course__summery__item">
                                                <span class="sb_label">Certificate</span>
                                                <span class="sb_content">Yes</span>
                                            </div>
                                        </li>
                                        @if ($courseInfo->batches->count() > 0)
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Batch</span>
                                                    <span
                                                        class="sb_content">{{ $courseInfo->batches->pluck('name')->implode(', ') }}</span>
                                                </div>
                                            </li>
                                        @endif
                                    </ul>
                                </div>

                                {{-- Inquiry --}}
                                <div class="course__summery__button">
                                    <p>More inquiry about this course.</p>
                                    @if ($courseInfo->contact_number ?? null)
                                        <a class="default__button default__button--3 w-100 justify-content-center"
                                            href="tel:{{ $courseInfo->contact_number }}">
                                            <i class="icofont-phone"></i> {{ $courseInfo->contact_number }}
                                        </a>
                                    @elseif(optional($website_link)->phone ?? null)
                                        <a class="default__button default__button--3 w-100 justify-content-center"
                                            href="tel:{{ $website_link->phone }}">
                                            <i class="icofont-phone"></i> {{ $website_link->phone }}
                                        </a>
                                    @else
                                        <a class="default__button default__button--3 w-100 justify-content-center"
                                            href="{{ route('contact.page') }}">
                                            <i class="icofont-phone"></i> Contact Us
                                        </a>
                                    @endif
                                </div>

                                {{-- Follow Us --}}
                                <div class="blogsidebar__content__wraper__2 mt-4" data-aos="fade-up">
                                    <h4 class="sidebar__title">Follow Us</h4>
                                    <div class="follow__icon">
                                        <ul>
                                            <li><a href="{{ optional($website_link)->facebook ?? '#' }}"
                                                    target="_blank"><i class="icofont-facebook"></i></a></li>
                                            <li><a href="{{ optional($website_link)->youtube ?? '#' }}"
                                                    target="_blank"><i class="icofont-youtube-play"></i></a></li>
                                            <li><a href="{{ optional($website_link)->instagram ?? '#' }}"
                                                    target="_blank"><i class="icofont-instagram"></i></a></li>
                                            <li><a href="{{ optional($website_link)->twitter ?? '#' }}"
                                                    target="_blank"><i class="icofont-twitter"></i></a></li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- Related Courses in Sidebar --}}
                                {{-- @if ($relatedCourses->count() > 0)
                                    <div class="blogsidebar__content__wraper__2 mt-4">
                                        <h4 class="sidebar__title">Related Courses</h4>
                                        <ul class="course__details__populer__list">
                                            @foreach ($relatedCourses->take(3) as $sidebarCourse)
                                                @php
                                                    $sidebarCourseImg = $sidebarCourse->image
                                                        ? asset('uploads/courses/' . $sidebarCourse->image)
                                                        : ($sidebarCourse->thumbnail
                                                            ? asset('storage/' . $sidebarCourse->thumbnail)
                                                            : asset('assets/frontend/img/blog-details/blog-details__6.png'));
                                                @endphp
                                                <li>
                                                    <div class="course__details__populer__img">
                                                        <img src="{{ $sidebarCourseImg }}"
                                                            alt="{{ $sidebarCourse->name }}">
                                                    </div>
                                                    <div class="course__details__populer__content">
                                                        <span>
                                                            @if ($sidebarCourse->free_or_paid === 'free' || $sidebarCourse->price == 0)
                                                                Free
                                                            @else
                                                                ৳{{ number_format($sidebarCourse->price, 2) }}
                                                            @endif
                                                        </span>
                                                        <h6>
                                                            <a
                                                                href="{{ route('course.details', $sidebarCourse->id) }}">{{ Str::limit($sidebarCourse->name, 50) }}</a>
                                                        </h6>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif --}}
                            </div>

                            {{-- Fixed Bottom Action / Enroll Button --}}
                            <div class="course__summery__button mt-3 pt-2">
                                @if ($isEnrolled)
                                    <a class="default__button w-100 text-center justify-content-center"
                                        href="{{ route('course.video', ['course_id' => $courseInfo->id]) }}">
                                        Continue Learning
                                    </a>
                                @elseif($courseInfo->free_or_paid === 'free' || $courseInfo->price == 0 || $courseInfo->price === null)
                                    <a class="default__button w-100 text-center justify-content-center"
                                        href="{{ $isLoggedIn ? route('checkout', $courseInfo->id) : route('login') }}">
                                        Enroll For Free
                                    </a>
                                @else
                                    <a class="default__button w-100 text-center justify-content-center"
                                        href="{{ $isLoggedIn ? route('checkout', $courseInfo->id) : route('login') }}">
                                        {{ $isLoggedIn ? 'Enroll Now' : 'Login to Enroll' }}
                                    </a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
                {{-- End Sidebar --}}

            </div>
        </div>
    </div>
    {{-- ===== Review Modal Popup ===== --}}
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div>
                        <span class="text-uppercase text-muted small d-block font-weight-bold"
                            style="font-size: 11px; letter-spacing: 1px; color: #7B8696;">STUDENT REVIEW</span>
                        <h4 class="modal-title fs-5 mb-0" id="reviewModalLabel"
                            style="font-weight: 700; color: #121416;">Post a review for {{ $courseInfo->name }}</h4>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="review-form">
                        @csrf
                        <input type="hidden" name="course_id" value="{{ $courseInfo->id }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold mb-2" style="font-size: 14px;">Give a rating <span
                                    class="text-danger">*</span></label>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <i class="icofont-star star-icon" data-value="1"
                                    style="cursor: pointer; color: #ccc; font-size: 28px; transition: color .2s;"></i>
                                <i class="icofont-star star-icon" data-value="2"
                                    style="cursor: pointer; color: #ccc; font-size: 28px; transition: color .2s;"></i>
                                <i class="icofont-star star-icon" data-value="3"
                                    style="cursor: pointer; color: #ccc; font-size: 28px; transition: color .2s;"></i>
                                <i class="icofont-star star-icon" data-value="4"
                                    style="cursor: pointer; color: #ccc; font-size: 28px; transition: color .2s;"></i>
                                <i class="icofont-star star-icon" data-value="5"
                                    style="cursor: pointer; color: #ccc; font-size: 28px; transition: color .2s;"></i>
                                <input type="hidden" name="rating" id="rating-value" value="">
                            </div>
                            <span class="text-danger small error-rating"></span>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2" style="font-size: 14px;">Leave your review <span
                                    class="text-danger">*</span></label>
                            <textarea name="comment" class="form-control" rows="4" placeholder="Write your thoughts about this course..."
                                style="border: 1.5px solid #e5e5f0; border-radius: 8px; padding: 12px; font-size: 14px; resize: vertical;"></textarea>
                            <span class="text-danger small error-comment"></span>
                        </div>

                        <button type="submit" class="default__button w-100 justify-content-center text-center border-0"
                            id="submit-review-btn" disabled style="display: block; width: 100%; border-radius: 8px;">
                            Send Review
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
    <script>
        $(function() {
            function setStars(value) {
                $('.star-icon').each(function() {
                    if ($(this).data('value') <= value) {
                        $(this).css('color', '#f5a623');
                    } else {
                        $(this).css('color', '#ccc');
                    }
                });
            }

            function validateForm() {
                let rating = $('#rating-value').val();
                let comment = $('textarea[name="comment"]').val().trim();
                $('#submit-review-btn').prop('disabled', !(rating && comment.length > 0));
            }

            $(document).on('mouseover', '.star-icon', function() {
                setStars($(this).data('value'));
            });

            $(document).on('mouseout', '.star-icon', function() {
                setStars($('#rating-value').val() || 0);
            });

            $(document).on('click', '.star-icon', function() {
                $('#rating-value').val($(this).data('value'));
                validateForm();
            });

            $(document).on('input', 'textarea[name="comment"]', validateForm);

            $(document).on('click', '#give-review-btn', function() {
                $('#reviewModal').modal('show');
            });

            $(document).on('submit', '#review-form', function(e) {
                e.preventDefault();
                let btn = $('#submit-review-btn');
                btn.prop('disabled', true).html(
                    '<i class="icofont-spinner icofont-spin me-2"></i>Sending...');
                $('.error-rating').text('');
                $('.error-comment').text('');

                $.ajax({
                    url: "{{ route('course.reviews.store') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#reviewModal').modal('hide');
                        $('#review-form')[0].reset();
                        $('.star-icon').css('color', '#ccc');
                        $('#rating-value').val('');
                        validateForm();

                        if ($('#review-list .no-reviews-alert').length) {
                            $('#review-list').html(response.review);
                        } else {
                            $('#review-list').prepend(response.review);
                        }

                        let countElem = $('#review-count');
                        let currentCount = parseInt(countElem.text(), 10) || 0;
                        countElem.text(currentCount + 1);

                        $('#give-review-btn').remove();

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.success,
                            confirmButtonColor: '#5F2DED'
                        });
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text('Send Review');
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors || {};
                            $('.error-rating').text(errors.rating ? errors.rating[0] : '');
                            $('.error-comment').text(errors.comment ? errors.comment[0] : '');
                        } else if (xhr.status === 401) {
                            Swal.fire('Error', 'Please login to post a review.', 'error');
                        } else if (xhr.responseJSON && xhr.responseJSON.error) {
                            Swal.fire('Error', xhr.responseJSON.error, 'error');
                        } else {
                            Swal.fire('Error', 'Something went wrong. Please try again.',
                                'error');
                        }
                    }
                });
            });

            $(document).on('click', '#load-more-reviews', function() {
                let btn = $(this);
                let page = btn.data('page');
                let courseId = "{{ $courseInfo->id }}";
                btn.html('<i class="icofont-spinner icofont-spin me-2"></i>Loading...');

                $.ajax({
                    url: `/course-reviews/${courseId}?page=${page}`,
                    type: 'GET',
                    success: function(response) {
                        $('#review-list').append(response.html);
                        if (response.hasMore) {
                            btn.data('page', response.nextPage).html(
                                'Load More Reviews <i class="icofont-refresh ms-1"></i>');
                        } else {
                            $('#load-more-container').remove();
                        }
                    },
                    error: function() {
                        btn.html('Load More Reviews <i class="icofont-refresh ms-1"></i>');
                        Swal.fire('Error', 'Failed to load more reviews.', 'error');
                    }
                });
            });
        });
    </script>
    <script>
        (function() {
            if (window.innerWidth < 992) return;

            var sidebar = document.querySelector('.sidebar-card');
            var sidebarCol = document.getElementById('sidebarCol');
            var blogArea = document.querySelector('.blogarea__2');

            if (!sidebar || !sidebarCol) return;

            var TOP_OFFSET = 90;
            var GAP = 20;

            // Make the column a positioned container for absolute fallback
            sidebarCol.style.position = 'relative';

            function update() {
                if (window.innerWidth < 992) {
                    sidebar.style.cssText = '';
                    sidebarCol.style.position = '';
                    return;
                }

                var colWidth = sidebarCol.offsetWidth;
                var sidebarH = sidebar.offsetHeight;
                var containerBottom = (blogArea ? blogArea.getBoundingClientRect().bottom : sidebarCol.parentElement
                    .getBoundingClientRect().bottom) + window.pageYOffset;
                var colTop = sidebarCol.getBoundingClientRect().top + window.pageYOffset;
                var scrollY = window.pageYOffset;

                // Scroll position at which sidebar bottom would touch container bottom
                var unstickAt = containerBottom - TOP_OFFSET - sidebarH - GAP;

                if (scrollY >= unstickAt) {
                    // Detach: position absolute inside column
                    sidebar.style.position = 'absolute';
                    sidebar.style.top = Math.max(0, unstickAt - colTop + TOP_OFFSET) + 'px';
                    sidebar.style.width = colWidth + 'px';
                } else {
                    // Fixed to viewport
                    sidebar.style.position = 'fixed';
                    sidebar.style.top = TOP_OFFSET + 'px';
                    sidebar.style.width = colWidth + 'px';
                }
            }

            window.addEventListener('scroll', update, {
                passive: true
            });
            window.addEventListener('resize', update);
            update();
        })();
    </script>
@endpush
