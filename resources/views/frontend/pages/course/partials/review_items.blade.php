@forelse($reviews as $review)
    @php
        $reviewer = $review->user;
        $reviewerName = optional($reviewer)->name ?? 'Anonymous';
        $profileImg = optional(optional(optional(optional($reviewer)->profile)->profileImage))->image_path ?? null;
    @endphp
    <li class="property__comment__list">
        <div class="property__comment__img">
            @if ($profileImg)
                <img loading="lazy" src="{{ asset('storage/' . $profileImg) }}" alt="{{ $reviewerName }}">
            @else
                <img loading="lazy" src="{{ asset('assets/frontend/img/teacher/teacher__2.png') }}" alt="{{ $reviewerName }}">
            @endif
        </div>
        <div class="property__comment__comment">
            <h6><a href="javascript:void(0)">{{ $reviewerName }}</a></h6>
            <div class="property__sidebar__icon">
                <ul>
                    @for ($i = 1; $i <= 5; $i++)
                        <li>
                            <i class="icofont-star" style="color: {{ $i <= $review->rating ? '#f5a623' : '#ccc' }}"></i>
                        </li>
                    @endfor
                </ul>
            </div>
            <p>{{ $review->comment }}</p>
            <span class="property__comment__reply__btn">
                {{ optional($review->created_at)->diffForHumans() }}
            </span>
        </div>
    </li>
@empty
    <li class="w-100 no-reviews-alert" style="list-style: none;">
        <div class="alert alert-warning mb-0 text-center">No reviews yet. Be the first to review this course!</div>
    </li>
@endforelse
