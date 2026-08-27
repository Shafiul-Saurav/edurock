<div class="aboutarea__2 sp_top_30">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                <div class="about__right__wraper__2">
                    <div class="educationarea__img" data-tilt>
                        <img loading="lazy" class="aboutarea__2__img__1"
                            src="{{ asset($about->about_image?? null) }}" alt="{{ $about->title ?? 'About us' }}">
                        <img loading="lazy" class="aboutarea__2__img__2"
                            src="{{ asset($about->about_image_2nd??null) }}" alt="{{ $about->title ?? 'About us' }}">
                        <img loading="lazy" class="aboutarea__2__img__3"
                            src="{{ asset('assets/frontend') }}/img/about/about_4.png" alt="education">
                        <img loading="lazy" class="aboutarea__2__img__4"
                            src="{{ asset('assets/frontend') }}/img/about/about_11.png" alt="education">
                    </div>
                    <div class="aboutarea__2__text">
                        <div class="aboutarea__counter">
                            <span class="counter">{{ $awardsCounter['value'] ?? 0 }}</span>{{ $awardsCounter['unit'] ?? '' }}+
                        </div>

                        <p>YEARS EXPERIENCE JUST ACHIVED</p>


                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">

                <div class="aboutarea__content__wraper">
                    <div class="aboutarea__button">
                        <div class="default__small__button">{{ $about->sub_title ?? 'LEARNING MILESTONES ACHIEVED' }}</div>
                    </div>
                    <div class="aboutarea__headding heading__underline">
                        <h2>{{ $about->title ?? 'Welcome to the Online Learning Center' }}</h2>
                    </div>
                    <div class="aboutarea__para aboutarea__para__2">
                        <p>{!! $about->description ?? 'Learn from practical courses designed to help you build real-world skills.' !!}</p>
                    </div>
                    <div class="aboutarea__list__2">
                        <ul>
                            <li>
                                <i class="icofont-check"></i> Learn from experienced instructors
                            </li>

                            <li>
                                <i class="icofont-check"></i> Explore flexible courses and resources
                            </li>

                            <li>
                                <i class="icofont-check"></i> Build skills for your next opportunity
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
