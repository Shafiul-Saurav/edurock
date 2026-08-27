<div class="counterarea sp_bottom_100 sp_top_50">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                <div class="counterarea__text__wraper">
                    <div class="counter__img">
                        <img loading="lazy" src="{{ asset('assets/frontend') }}/img/counter/counter__1.png" alt="counter">
                    </div>
                    <div class="counter__content__wraper">
                        <div class="counter__number">
                            <span class="counter">{{ $awardsCounter['value'] ?? 0 }}</span>{{ $awardsCounter['unit'] ?? '' }}+

                        </div>
                        <p>Total Achievement</p>

                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                <div class="counterarea__text__wraper">
                    <div class="counter__img">
                        <img loading="lazy" src="{{ asset('assets/frontend') }}/img/counter/counter__2.png"
                            alt="counter">
                    </div>
                    <div class="counter__content__wraper">
                        <div class="counter__number">
                            <span class="counter">{{ $studentsCounter['value'] ?? 0 }}</span>{{ $studentsCounter['unit'] ?? '' }}+

                        </div>
                        <p>TOTAL STUDENTS</p>

                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                <div class="counterarea__text__wraper">
                    <div class="counter__img">
                        <img loading="lazy" src="{{ asset('assets/frontend') }}/img/counter/counter__3.png"
                            alt="counter">
                    </div>
                    <div class="counter__content__wraper">
                        <div class="counter__number">
                            <span class="counter">{{ $tutorsCounter['value'] ?? 0 }}</span>{{ $tutorsCounter['unit'] ?? '' }}+

                        </div>
                        <p>tOTAL INSTRUCTOR</p>

                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                <div class="counterarea__text__wraper">
                    <div class="counter__img">
                        <img loading="lazy" src="{{ asset('assets/frontend') }}/img/counter/counter__4.png"
                            alt="counter">
                    </div>
                    <div class="counter__content__wraper">
                        <div class="counter__number">
                            <span class="counter">{{ $coursesCounter['value'] ?? 0 }}</span>{{ $coursesCounter['unit'] ?? '' }}+

                        </div>
                        <p>ACTIVE COURSES</p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
