<div class="gridarea gridarea__2">
    <div class="container">
        <div class="row grid__row">

            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12" data-aos="fade-up">
                <div class="section__title__2">
                    <div class="section__title__button">
                        <div class="default__small__button">Course List</div>
                    </div>
                    <div class="section__title__heading__2 section__title__heading__3 heading__fontsize__2">
                        <h2>Popular Courses</h2>
                    </div>
                </div>
            </div>



            <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12" data-aos="fade-up">
                <div class="gridfilter_nav grid__filter__2 gridFilter">
                    <button class="active" data-filter="*">See All</button>
                    @foreach ($categories as $category)
                        <button data-filter=".category-{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row grid" data-aos="fade-up">
            @forelse ($popularCourses as $course)
                @php
                    $courseType = $course->live_or_record ?? 'recorded';
                    if ($courseType === 'record') {
                        $courseType = 'recorded';
                    }
                    $priceType =
                        $course->free_or_paid === 'free' || $course->price == 0 || $course->price === null
                            ? 'free'
                            : 'paid';
                    $dataType = trim($courseType . ' ' . $priceType);
                    $btnText = $course->button_type ?? 'Enroll Now';
                    $buttonText = $btnText;
                    $isComingSoon = in_array($btnText, ['Comming Soon', 'Coming Soon']);
                    $discountedPrice = max(0, (float) $course->price - (float) $course->discount);
                    $discountPercent =
                        $course->price > 0 ? round(((float) $course->discount / (float) $course->price) * 100) : 0;
                    $courseImage = !empty($course->image)
                        ? asset('uploads/courses/' . $course->image)
                        : asset('assets/frontend/img/grid/grid_1.png');
                    $lessonCount = $course->lessons_count ?? $course->lessons()->count();
                    $moduleCount = $course->course_modules_count ?? $course->courseModules()->count();
                    $mainTeacher = $course->teachers->first();
                    $teacherName = $mainTeacher?->user?->name ?? ($mainTeacher?->name ?? 'Instructor');
                    $teacherImage = !empty($mainTeacher?->profile_image)
                        ? asset('uploads/teachers/' . $mainTeacher->profile_image)
                        : asset('assets/frontend/img/grid/grid_small_1.jpg');
                @endphp
                <div class="col-6 col-sm-6 col-md-6 col-lg-4 col-xl-3 grid-item category-{{ $course->category_id }} px-1 px-sm-2 mb-2 mb-md-3"
                    data-course-type="{{ $dataType }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                    <div class="gridarea__wraper">
                        <div class="gridarea__img">
                            <a href="{{ route('course.details', $course->id) }}">
                                <img loading="lazy" src="{{ $courseImage }}" alt="{{ $course->name }}">
                            </a>
                            <div class="gridarea__small__button">
                                <div class="grid__badge">{{ $course->category->name ?? 'Course' }}</div>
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
                                        {{ Str::limit($course->name, 55) }}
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
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <span>({{ $course->reviewCount() }})</span>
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
            @empty
                <div class="col-12 text-center">
                    <p>No courses available yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
