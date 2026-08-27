<div class="row g-4">
    @forelse ($enrolledCourses as $order)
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
                $course->free_or_paid === 'free' || $course->price == 0 || $course->price === null ? 'free' : 'paid';
            $dataType = trim($courseType . ' ' . $priceType);
            $btnText = $course->button_type ?? 'Enroll Now';
            $buttonText = $btnText;
            $isComingSoon = in_array($btnText, ['Comming Soon', 'Coming Soon']);
            $discountedPrice = max(0, (float) ($course->price ?? 0) - (float) ($course->discount ?? 0));
            $discountPercent =
                ($course->price ?? 0) > 0
                    ? round(((float) ($course->discount ?? 0) / (float) $course->price) * 100)
                    : 0;
            $courseImage = !empty($course->image)
                ? asset('uploads/courses/' . $course->image)
                : asset('assets/frontend/img/grid/grid_1.png');
            $lessonCount =
                $course->lessons_count ?? (method_exists($course, 'lessons') ? $course->lessons()->count() : 0);
            $moduleCount =
                $course->course_modules_count ??
                (method_exists($course, 'courseModules') ? $course->courseModules()->count() : 0);
            $mainTeacher = $course->teachers?->first();
            $teacherName = $mainTeacher?->user?->name ?? ($mainTeacher?->name ?? 'Instructor');
            $teacherImage = !empty($mainTeacher?->profile_image)
                ? asset('uploads/teachers/' . $mainTeacher->profile_image)
                : asset('assets/frontend/img/grid/grid_small_1.jpg');
            $rating = method_exists($course, 'averageRating') ? $course->averageRating() ?? 0 : 0;
            $reviews = method_exists($course, 'reviewCount') ? $course->reviewCount() ?? 0 : 0;
            $progress = $order->progress ?? 0;
            $certificateStatus = $certificateRequests[$course->id] ?? null;
        @endphp

        <div class="col-xl-4 col-lg-6 col-md-6 col-6 px-1 px-sm-2 mb-2 mb-md-3" data-course-type="{{ $dataType }}">
            <div class="gridarea__wraper">
                <div class="gridarea__img">
                    <a href="{{ route('course.details', $course->id) }}">
                        <img loading="lazy" src="{{ $courseImage }}" alt="{{ $course->name }}">
                    </a>
                    <div class="gridarea__small__button">
                        <div class="grid__badge">{{ $course->category?->name ?? 'Course' }}</div>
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
                                <i class="icofont-book-alt"></i> {{ $lessonCount }} Lessons
                            </li>
                            <li>
                                <i class="icofont-clock-time"></i> {{ $moduleCount }} Modules
                            </li>
                        </ul>
                    </div>
                    <div class="gridarea__heading d-flex justify-content-between align-items-center gap-1">
                        <h3 class="mb-0">
                            <a href="{{ route('course.details', $course->id) }}" title="{{ $course->name }}">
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
                                <span class="price__current text-success">Free</span>
                            </div>
                        @elseif ($course->discount && $course->discount > 0)
                            <div class="price__main">
                                <span class="price__current">{{ number_format($discountedPrice, 2) }} Tk</span>
                                <del class="price__old">/ {{ number_format($course->price, 2) }} Tk</del>
                            </div>
                        @else
                            <div class="price__main">
                                <span class="price__current">{{ number_format($course->price, 2) }} Tk</span>
                            </div>
                        @endif
                    </div>
                    <div class="gridarea__bottom">
                        <a href="{{ route('course.details', $course->id) }}">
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

                    <div class="grid__course__status populerarea__button mt-3">
                        <div class="progress mb-2" style="height: 6px; border-radius: 4px;">
                            <div class="progress-bar" role="progressbar" aria-valuenow="{{ $progress }}"
                                aria-valuemin="0" aria-valuemax="100"
                                style="width:{{ $progress }}%; background-color: #5F2DED; border-radius: 4px;">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted" style="font-size: 11px; font-weight: 600;">Course
                                Progress</span>
                            <span class="small fw-bold"
                                style="font-size: 11px; color: #5F2DED;">{{ $progress }}%</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-1">
                        @if ($progress >= 100 || $moduleCount === 0)
                            @if ($certificateStatus)
                                <span class="badge bg-info text-white p-2 d-inline-block w-100 text-center"
                                    style="font-size: 13px;">
                                    Certificate: {{ ucfirst($certificateStatus) }}
                                </span>
                            @else
                                <form action="{{ route('certificates.apply') }}" method="POST" class="d-inline w-100">
                                    @csrf
                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                    <button type="submit"
                                        class="default__button default__button--2 py-1 w-100 text-center border-0"
                                        style="cursor: pointer;">
                                        Apply Certificate <i class="fa-solid fa-certificate"></i>
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('course.video', ['course_id' => $course->id]) }}"
                                class="default__button py-1 w-100 text-center">
                                Continue Learning <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @endif
                        <a href="{{ route('course.details', $course->id) }}"
                            class="default__button default__button--3 py-1 w-100 text-center">
                            Course Details <i class="fa-solid fa-circle-info"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div
                style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; padding: 48px 16px; border: 1px solid #edf0f5; border-radius: 8px;">
                <i class="fa-solid fa-book-open" style="font-size: 48px; color: #d1d5db;"></i>
                <p style="color: #6b7280; font-weight: 600; margin: 0;">No Courses Yet</p>
                <a href="{{ route('courses') ?? '#' }}" class="default__button">
                    <i class="fa-solid fa-graduation-cap"></i> Explore Courses
                </a>
            </div>
        </div>
    @endforelse
</div>

@if ($enrolledCourses->hasPages())
    <div class="main__pagination__wrapper mt-4 d-flex justify-content-center">
        <ul class="main__page__pagination">
            @if ($enrolledCourses->onFirstPage())
                <li class="disabled"><span aria-label="Previous"><i class="icofont-double-left"></i></span></li>
            @else
                <li><a href="{{ $enrolledCourses->previousPageUrl() }}" aria-label="Previous"><i
                            class="icofont-double-left"></i></a></li>
            @endif

            @foreach ($enrolledCourses->getUrlRange(1, $enrolledCourses->lastPage()) as $page => $url)
                <li><a class="{{ $page == $enrolledCourses->currentPage() ? 'active' : '' }}"
                        href="{{ $url }}">{{ $page }}</a></li>
            @endforeach

            @if ($enrolledCourses->hasMorePages())
                <li><a href="{{ $enrolledCourses->nextPageUrl() }}" aria-label="Next"><i
                            class="icofont-double-right"></i></a></li>
            @else
                <li class="disabled"><span aria-label="Next"><i class="icofont-double-right"></i></span></li>
            @endif
        </ul>
    </div>
@endif
