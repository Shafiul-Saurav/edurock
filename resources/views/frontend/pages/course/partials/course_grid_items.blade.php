{{--
    Partial: course_grid_items
    Rendered inside frontend.pages.course.courses
--}}
@php
    $totalItems = 0;
    if (!empty($groupedCourses)) {
        foreach ($groupedCourses as $list) {
            $totalItems += $list->count();
        }
    }
    $colClass = $colClass ?? 'col-xl-4 col-lg-6 col-md-6 col-sm-6 col-6 column__custom__class px-1 px-md-2';
@endphp

@if ($totalItems > 0)
    @foreach ($categories as $category)
        @if (!empty($groupedCourses[$category->id]) && $groupedCourses[$category->id]->count() > 0)
            <div class="col-12 mb-3 mt-2 category-group-title">
                <h4
                    style="font-weight: 700; color: var(--headingColor, #222); border-left: 4px solid var(--primaryColor, #5F2DED); padding-left: 12px; margin-bottom: 0;">
                    {{ $category->name }}
                    <span
                        style="font-size: 14px; font-weight: 500; color: var(--lightGrey, #7B8696);">({{ $groupedCourses[$category->id]->count() }})</span>
                </h4>
            </div>

            @foreach ($groupedCourses[$category->id] as $course)
                @php
                    $courseType = $course->live_or_record ?? 'recorded';
                    if ($courseType === 'record') {
                        $courseType = 'recorded';
                    }
                    $isFree = $course->free_or_paid === 'free' || (!$course->price || $course->price == 0);
                    $discountedPrice = max(0, (float) ($course->price ?? 0) - (float) ($course->discount ?? 0));
                    $discountPercent =
                        ($course->price ?? 0) > 0
                            ? round(((float) ($course->discount ?? 0) / (float) $course->price) * 100)
                            : 0;
                    $courseImage = !empty($course->image)
                        ? asset('uploads/courses/' . $course->image)
                        : asset('assets/frontend/img/grid/grid_1.png');
                    $btnText = $course->button_type ?? 'Enroll Now';
                    $buttonText = $btnText;
                    $isComingSoon = in_array($btnText, ['Comming Soon', 'Coming Soon']);
                    $lessonCount =
                        $course->lessons_count ?? (method_exists($course, 'lessons') ? $course->lessons()->count() : 0);
                    $moduleCount =
                        $course->course_modules_count ??
                        (method_exists($course, 'courseModules') ? $course->courseModules()->count() : 0);
                    $mainTeacher = $course->teachers->first();
                    $teacherName =
                        $mainTeacher?->user?->name ??
                        ($mainTeacher?->name ?? ($course->instructor->name ?? 'Instructor'));
                    $teacherImage = !empty($mainTeacher?->profile_image)
                        ? asset('uploads/teachers/' . $mainTeacher->profile_image)
                        : asset('assets/frontend/img/grid/grid_small_1.jpg');
                    $rating = method_exists($course, 'averageRating') ? $course->averageRating() ?? 0 : 0;
                    $reviews = method_exists($course, 'reviewCount') ? $course->reviewCount() ?? 0 : 0;
                @endphp

                <div class="{{ $colClass }} course-item-wrapper mb-2 mb-md-3 mb-lg-4">
                    <div class="gridarea__wraper product__grid course-card-frontend">
                        <div class="gridarea__img">
                            <a href="{{ route('course.details', $course->id) }}">
                                <img loading="lazy" src="{{ $courseImage }}" alt="{{ $course->name }}">
                            </a>
                            <div class="gridarea__small__button">
                                <div class="grid__badge">{{ $course->category->name ?? ($category->name ?? 'Course') }}
                                </div>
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

                            <div class="gridarea__heading d-flex justify-content-between align-items-start gap-1">
                                <h3 class="mb-0">
                                    <a href="{{ route('course.details', $course->id) }}" title="{{ $course->name }}">
                                        {{ \Illuminate\Support\Str::limit($course->name, 50) }}
                                    </a>
                                </h3>
                                <span
                                    class="course__type__badge {{ strtolower($courseType) === 'live' ? 'badge-live' : 'badge-recorded' }}">
                                    {{ ucfirst($courseType) }}
                                </span>
                            </div>

                            <div class="gridarea__price">
                                @if ($isFree)
                                    <div class="price__main">
                                        <span class="price__current text-success">Free</span>
                                    </div>
                                @elseif($course->discount && $course->discount > 0)
                                    <div class="price__main">
                                        <span class="price__current">{{ number_format($discountedPrice, 2) }} Tk</span>
                                        <del class="price__old">/ {{ number_format($course->price, 2) }} Tk</del>
                                    </div>
                                @elseif($course->price > 0)
                                    <div class="price__main">
                                        <span class="price__current">{{ number_format($course->price, 2) }} Tk</span>
                                    </div>
                                @else
                                    <div class="price__main">
                                        <span class="price__current text-success">Free</span>
                                    </div>
                                @endif
                            </div>
                            <div class="gridarea__bottom">
                                <a href="{{ route('course.details', $course->id) }}">
                                    <div class="gridarea__small__img">
                                        <img loading="lazy" src="{{ $teacherImage }}" alt="{{ $teacherName }}">
                                        <div class="gridarea__small__content">
                                            <h6 title="{{ $teacherName }}">
                                                {{ \Illuminate\Support\Str::limit($teacherName, 18) }}</h6>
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
                                <a href="{{ route('course.details', $course->id) }}"
                                    class="default__button py-1 w-100">{{ $btnText }} <i
                                        class="fa-solid {{ $isComingSoon ? 'fa-clock' : 'fa-arrow-right' }}"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    @endforeach
@else
    <div class="col-12 text-center py-5">
        <div class="alert alert-warning" style="display: inline-block; padding: 20px 40px; border-radius: 8px;">
            <h4 class="mb-2">No Courses Found</h4>
            <p class="mb-0 text-muted">Try adjusting your search, category, level, or price filters.</p>
        </div>
    </div>
@endif
