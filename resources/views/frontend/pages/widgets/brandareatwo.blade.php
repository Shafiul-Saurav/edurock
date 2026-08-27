<div class="brandarea__2">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <div class="brandarea__wraper brandarea__wraper__2">
                @forelse ($partners as $partner)
                    <div class="brandarea__img">
                        <a href="#"><img loading="lazy" src="{{ asset('uploads/partners/' . $partner->partner_image) }}"
                                alt="{{ $partner->name ?? 'Partner' }}"></a>
                    </div>
                @empty
                    <div class="brandarea__img"><img loading="lazy" src="{{ asset('assets/frontend') }}/img/brand/brand_1.png" alt="brand"></div>
                @endforelse

            </div>
        </div>
    </div>
</div>
