<div class="testmonialarea sp_bottom_80 sp_top_50">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <div class="col-xl-12">
                <div class="section__title text-center">
                    <div class="section__title__button">
                        <div class="default__small__button">Testimonials</div>
                    </div>
                    <div class="section__title__heading">
                        <h2>What Our Students & Clients Say</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- Review Category Tabs (Customer / Student) --}}
        <div class="row justify-content-center mb-4" data-aos="fade-up">
            <div class="col-auto">
                <div class="gridfilter_nav grid__filter__2">
                    <button type="button" class="active testimonial-tab-btn" id="btn-customer-tab"
                        data-tab="customer">Customer Reviews</button>
                    <button type="button" class="testimonial-tab-btn" id="btn-student-tab" data-tab="student">Student
                        Reviews</button>
                </div>
            </div>
        </div>

        {{-- Active Slider Display Area --}}
        <div class="row" data-aos="fade-up">
            <div class="col-12">
                <div class="testimonial-slider-wrap">
                    <div id="testimonial-active-slider" class="testimonial__slider__custom">
                        @forelse ($customerTestimonials ?? collect() as $testimonial)
                            @php
                                $avatar = data_get($testimonial, 'user.profile.profileImage.profile_image');
                                $name = data_get(
                                    $testimonial,
                                    'user.name',
                                    data_get($testimonial, 'name', 'Anonymous'),
                                );
                                $role =
                                    data_get($testimonial, 'short_description') ??
                                    (data_get($testimonial, 'user.role_id') == 4 ? 'Student' : 'Customer');
                                $rating = (int) data_get($testimonial, 'rating', 5);
                                $review = data_get($testimonial, 'review', '');
                            @endphp
                            <div class="testimonial-slide-item px-2">
                                <div class="single__testimonial__wraper h-100">
                                    <div class="single__testimonial__inner">
                                        <div class="testimonial__img">
                                            <img loading="lazy"
                                                src="{{ $avatar ? asset($avatar) : asset('assets/frontend/img/testimonial/images.png') }}"
                                                alt="{{ $name }}"
                                                style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover;">
                                        </div>
                                        <div class="testimonial__icon">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $rating)
                                                    <i class="icofont-star"></i>
                                                @else
                                                    <i class="icofont-star dark__color"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="testimonial__name mb-3">
                                        <h6 class="mb-0">{{ $name }}</h6>
                                        <span style="color: #5f2ded;">{{ $role }}</span>
                                    </div>
                                    <div class="testimonial__content">
                                        <p>{{ $review }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4 empty-notice">
                                <p class="text-muted">No customer reviews available yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Hidden Store: Customer Reviews --}}
        <div id="customer-reviews-data" style="display: none;">
            @forelse ($customerTestimonials ?? collect() as $testimonial)
                @php
                    $avatar = data_get($testimonial, 'user.profile.profileImage.profile_image');
                    $name = data_get($testimonial, 'user.name', data_get($testimonial, 'name', 'Anonymous'));
                    $role =
                        data_get($testimonial, 'short_description') ??
                        (data_get($testimonial, 'user.role_id') == 4 ? 'Student' : 'Customer');
                    $rating = (int) data_get($testimonial, 'rating', 5);
                    $review = data_get($testimonial, 'review', '');
                @endphp
                <div class="testimonial-slide-item px-2">
                    <div class="single__testimonial__wraper h-100">
                        <div class="single__testimonial__inner">
                            <div class="testimonial__img">
                                <img loading="lazy"
                                    src="{{ $avatar ? asset($avatar) : asset('assets/frontend/img/testimonial/images.png') }}"
                                    alt="{{ $name }}"
                                    style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover;">
                            </div>
                            <div class="testimonial__icon">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $rating)
                                        <i class="icofont-star"></i>
                                    @else
                                        <i class="icofont-star dark__color"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="testimonial__name mb-3">
                            <h6 class="mb-0">{{ $name }}</h6>
                            <span style="color: #5f2ded;">{{ $role }}</span>
                        </div>
                        <div class="testimonial__content">
                            <p>{{ $review }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 empty-notice">
                    <p class="text-muted">No customer reviews available yet.</p>
                </div>
            @endforelse
        </div>

        {{-- Hidden Store: Student Reviews --}}
        <div id="student-reviews-data" style="display: none;">
            @forelse ($studentTestimonials ?? collect() as $testimonial)
                @php
                    $avatar = data_get($testimonial, 'user.profile.profileImage.profile_image');
                    $name = data_get($testimonial, 'user.name', data_get($testimonial, 'name', 'Anonymous'));
                    $role = data_get($testimonial, 'short_description') ?? 'Student';
                    $rating = (int) data_get($testimonial, 'rating', 5);
                    $review = data_get($testimonial, 'review', '');
                @endphp
                <div class="testimonial-slide-item px-2">
                    <div class="single__testimonial__wraper h-100">
                        <div class="single__testimonial__inner">
                            <div class="testimonial__img">
                                <img loading="lazy"
                                    src="{{ $avatar ? asset($avatar) : asset('assets/frontend/img/testimonial/images.png') }}"
                                    alt="{{ $name }}"
                                    style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover;">
                            </div>
                            <div class="testimonial__icon">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $rating)
                                        <i class="icofont-star"></i>
                                    @else
                                        <i class="icofont-star dark__color"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="testimonial__name mb-3">
                            <h6 class="mb-0">{{ $name }}</h6>
                            <span style="color: #5f2ded;">{{ $role }}</span>
                        </div>
                        <div class="testimonial__content">
                            <p>{{ $review }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 empty-notice">
                    <p class="text-muted">No student reviews available yet.</p>
                </div>
            @endforelse
        </div>

        {{-- Give Review Button --}}
        <div class="row mt-3" data-aos="fade-up">
            <div class="col-12 text-center">
                @auth
                    @if (!auth()->user()->testimonial)
                        <button type="button" id="give-testimonial-btn" class="default__button">Write a Review <i
                                class="icofont-comment"></i></button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="default__button">Login to Write a Review <i
                            class="icofont-user-alt-4"></i></a>
                @endauth
            </div>
        </div>

        {{-- Write Review Modal --}}
        <div class="modal fade" id="testimonialModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 16px;">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title" style="font-weight: 700;">Write a Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form id="testimonial-form">
                            @csrf
                            <div id="testimonial-validation-errors" class="alert alert-danger" style="display:none;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Rating</label>
                                <div class="rating-stars-container">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="star-icon icofont-star text-muted" data-value="{{ $i }}"
                                            style="font-size: 24px; cursor: pointer;"></i>
                                    @endfor
                                    <input type="hidden" name="rating" id="testimonial-rating" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Short Title (Designation / Course)</label>
                                <input type="text" name="short_description" class="form-control"
                                    placeholder="e.g. SOC Student, Dhaka" maxlength="40">
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Review</label>
                                <textarea name="review" class="form-control" rows="4" placeholder="Write your review here..."
                                    maxlength="200" required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" id="submit-testimonial-btn" class="default__button"
                                    disabled>Send Review</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
