<div class="blogarea sp_bottom_70 sp_top_100">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <div class="col-xl-12">
                <div class="section__title text-center">
                    <div class="section__title__button">
                        <div class="default__small__button">News & Blogs</div>
                    </div>
                    <div class="section__title__heading">
                            <h2>Latest News & Blog</h2>
                    </div>
                </div>
            </div>
        </div>
            <div class="row">
                @forelse ($posts->take(3) as $post)
                    <div class="col-xl-4 col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="blogarea__content__wraper">
                            <div class="blogarea__img">
                                <a href="{{ route('news.details', $post->id) }}">
                                    <img loading="lazy" src="{{ asset('uploads/posts/' . $post->post_image) }}" alt="{{ $post->title }}">
                                </a>
                                <div class="blogarea__date small__date">
                                    {{ $post->created_at->format('d') }}
                                    <span>{{ $post->created_at->format('M') }}</span>
                                </div>
                            </div>
                            <div class="blogarea__text__wraper blogarea__text__wraper__2">
                                <h3>
                                    <a href="{{ route('news.details', $post->id) }}">{{ Str::limit($post->title, 70) }}</a>
                                </h3>
                                <p>{{ Str::limit(strip_tags($post->short_des ?? $post->description), 110) }}</p>
                                <div class="blogarea__name">
                                    <span>By</span>: {{ $post->user->name ?? 'Admin' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No articles available yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
