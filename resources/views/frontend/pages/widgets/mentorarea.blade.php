<div class="teamarea sp_bottom_80 sp_top_50">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <div class="col-xl-12">
                <div class="section__title text-center">
                    <div class="section__title__button">
                        <div class="default__small__button">Our Mentors</div>
                    </div>
                    <div class="section__title__heading">
                        <h2>Learn from Experienced Professionals</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up">
            <div class="col-12">
                <div class="mentor-slider-wrap">
                    <div id="mentor-slider" class="mentor__slider__custom">
                        @forelse ($teachers as $teacher)
                            @php
                                $mentorImage = 'https://via.placeholder.com/300x350';
                                if ($teacher->profile_image && $teacher->profile_image !== 'default_profile_image.jpg') {
                                    $mentorImage = asset('uploads/teachers/' . $teacher->profile_image);
                                } elseif ($teacher->user->profile && $teacher->user->profile->profileImage) {
                                    $mentorImage = asset($teacher->user->profile->profileImage->profile_image);
                                }
                                $facebook = $teacher->facebook ?? ($teacher->user->profile->facebook ?? null);
                                $linkedin = $teacher->linkedin ?? ($teacher->user->profile->linkedIn ?? ($teacher->user->profile->linkedin ?? null));
                                $twitter = $teacher->twitter ?? ($teacher->user->profile->twitter ?? null);
                                $instagram = $teacher->instagram ?? ($teacher->user->profile->instagram ?? null);
                                $youtube = $teacher->youtube ?? ($teacher->user->profile->youtube ?? null);
                            @endphp
                            <div class="mentor-slide-item px-2">
                                <div class="single__team">
                                    <div class="teamarea__img">
                                        <img loading="lazy" src="{{ $mentorImage }}" alt="{{ $teacher->user->name ?? 'Mentor' }}" style="width: 100%; height: 280px; object-fit: cover;">
                                        <div class="teamarea__icon">
                                            <ul>
                                                @if (!empty($facebook))
                                                    <li><a href="{{ $facebook }}" target="_blank"><i class="icofont-facebook"></i></a></li>
                                                @endif
                                                @if (!empty($linkedin))
                                                    <li><a href="{{ $linkedin }}" target="_blank"><i class="icofont-linkedin"></i></a></li>
                                                @endif
                                                @if (!empty($twitter))
                                                    <li><a href="{{ $twitter }}" target="_blank"><i class="icofont-twitter"></i></a></li>
                                                @endif
                                                @if (!empty($instagram))
                                                    <li><a href="{{ $instagram }}" target="_blank"><i class="icofont-instagram"></i></a></li>
                                                @endif
                                                @if (!empty($youtube))
                                                    <li><a href="{{ $youtube }}" target="_blank"><i class="icofont-youtube-play"></i></a></li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="teamarea__content text-center">
                                        <h5><a href="{{ route('teacher.show', $teacher->id) }}">{{ $teacher->user->name ?? 'Mentor' }}</a></h5>
                                        <p>{{ $teacher->qualification ?? ($teacher->experience ?? 'Cybersecurity Mentor') }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <p class="text-muted">No mentors available at this time.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
