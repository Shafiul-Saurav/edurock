<div class="galleryarea sp_bottom_80 sp_top_50">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <div class="col-xl-12">
                <div class="section__title text-center">
                    <div class="section__title__button">
                        <div class="default__small__button">Gallery</div>
                    </div>
                    <div class="section__title__heading">
                        <h2>Building the Cybersecurity Community</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up">
            @forelse ($photoGalleries as $gallery)
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
                    <div class="gridarea__wraper" style="overflow: hidden; border-radius: 10px; border: 1px solid var(--borderColor);">
                        <div class="gridarea__img" style="height: 250px; overflow: hidden; position: relative;">
                            <a href="{{ asset('uploads/photogalleries/' . $gallery->gall_image) }}" class="popup__img">
                                <img loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"
                                    src="{{ asset('uploads/photogalleries/' . $gallery->gall_image) }}"
                                    alt="{{ $gallery->title ?? 'Gallery' }}">
                            </a>
                            @if ($gallery->photoCategory?->category_name)
                                <div class="gridarea__small__button">
                                    <div class="grid__badge">{{ $gallery->photoCategory->category_name }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="gridarea__content" style="padding: 18px 20px;">
                            <div class="gridarea__heading">
                                <h3><a href="{{ route('photo.gallery') }}">{{ $gallery->title ?? 'Cybersecurity Activity' }}</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No gallery photos available yet.</p>
                </div>
            @endforelse
        </div>
        <div class="row" data-aos="fade-up">
            <div class="col-12 text-center sp_top_20">
                <a href="{{ route('photo.gallery') }}" class="default__button">View All Gallery <i class="icofont-long-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
