<style>
    .dashboard-profile-summary {
        padding: 24px 16px 18px;
        text-align: center;
    }

    .dashboard-profile-image {
        position: relative;
        width: 126px;
        height: 126px;
        margin: 0 auto 14px;
    }

    .dashboard-profile-image img {
        width: 100%;
        height: 100%;
        border: 3px solid #5F2DED;
        border-radius: 50%;
        object-fit: cover;
        display: block;
    }

    .dashboard-profile-upload {
        position: absolute;
        right: -2px;
        bottom: 3px;
        display: grid;
        width: 34px;
        height: 34px;
        cursor: pointer;
        place-items: center;
        border: 3px solid #f2277e;
        border-radius: 50%;
        background: #000;
        color: #f2277e;
        font-size: 13px;
    }

    #profileImageInput {
        display: none;
    }

    .dashboard-profile-summary h5 {
        margin-bottom: 4px;
        font-size: 17px;
        font-weight: 700;
    }

    .dashboard-profile-summary p {
        margin-bottom: 16px;
        color: #6b7280;
        overflow-wrap: anywhere;
        font-size: 13px;
    }

    .dashboard-profile-completion {
        padding: 10px;
        border: 1px solid #edf0f5;
        border-radius: 8px;
        text-align: left;
    }

    .dashboard-profile-completion > div:first-child {
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
        font-size: 11px;
    }

    .dashboard-profile-completion small {
        display: block;
        margin-top: 5px;
        color: #1ec902;
        font-size: 10px;
        font-weight: 600;
    }
</style>

<div class="dashboard__inner sticky-top">
    @php
        $sidebarProfileImage = auth()->user()?->profile?->profileImage?->profile_image;
        $profilePercentage = auth()->user()?->profileCompletionPercentage() ?? 0;
        $profileBarColor = $profilePercentage < 50 ? '#f2277e' : ($profilePercentage < 90 ? '#ffc107' : '#1ec902');
    @endphp
    <div class="dashboard-profile-summary">
        <div class="dashboard-profile-image">
            <img id="profileImagePreview"
                src="{{ $sidebarProfileImage ? asset($sidebarProfileImage) : asset('assets/frontend/img/testimonial/images.png') }}"
                alt="{{ auth()->user()->name ?? 'Guest' }}">
            <label class="dashboard-profile-upload" for="profileImageInput" aria-label="Update profile image">
                <i class="fa-solid fa-camera"></i>
            </label>
            <input type="file" id="profileImageInput" name="profile_image" accept=".jpg,.jpeg,.png">
        </div>
        <h5>{{ auth()->user()->name ?? 'Guest' }}</h5>
        <p>{{ auth()->user()->email ?? 'No email' }}</p>
        <div class="dashboard-profile-completion">
            <div><strong>Profile Completion</strong><strong
                    style="color: {{ $profileBarColor }}">{{ $profilePercentage }}%</strong></div>
            <div class="progress" style="height: 6px">
                <div class="progress-bar" role="progressbar"
                    style="width: {{ $profilePercentage }}%; background-color: {{ $profileBarColor }}"
                    aria-valuenow="{{ $profilePercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            @if ($profilePercentage < 90)
                <small>* Complete 90% to finish courses.</small>
            @endif
        </div>
    </div>
    <div class="dashboard__nav">
        <ul>
            <li><a class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                    href="{{ route('user.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a class="{{ request()->routeIs('user.about.me') ? 'active' : '' }}"
                    href="{{ route('user.about.me') }}"><i class="fa-solid fa-address-card"></i> About Me</a></li>
            <li><a class="{{ request()->routeIs('general.setting') ? 'active' : '' }}"
                    href="{{ route('general.setting') }}"><i class="fa-solid fa-sliders"></i> General Setting</a></li>
            <li><a class="{{ request()->routeIs('personal.setting') ? 'active' : '' }}"
                    href="{{ route('personal.setting') }}"><i class="fa-solid fa-user-gear"></i> Personal Setting</a>
            </li>
            <li><a class="{{ request()->routeIs('my.courses') ? 'active' : '' }}" href="{{ route('my.courses') }}"><i
                        class="fa-solid fa-book-open-reader"></i> My Courses</a></li>
            <li><a class="{{ request()->routeIs('user.certificates') || request()->routeIs('certificate.details') ? 'active' : '' }}"
                    href="{{ route('user.certificates') }}"><i class="fa-solid fa-certificate"></i> Certificates</a>
            </li>
            <li><a class="{{ request()->routeIs('user.course.orders') || request()->routeIs('course.order.details') ? 'active' : '' }}"
                    href="{{ route('user.course.orders') }}"><i class="fa-solid fa-bag-shopping"></i> Course Orders</a>
            </li>
            <li><a class="{{ request()->routeIs('user.product.orders') || request()->routeIs('product.order.details') ? 'active' : '' }}"
                    href="{{ route('user.product.orders') }}"><i class="fa-solid fa-box"></i> Product Orders</a></li>
            <li><a class="{{ request()->routeIs('user.book.orders') || request()->routeIs('book.order.details') ? 'active' : '' }}"
                    href="{{ route('user.book.orders') }}"><i class="fa-solid fa-book"></i> Book Orders</a></li>
            <li><a class="{{ request()->routeIs('user.pdf.book.orders') || request()->routeIs('pdf.book.order.details') ? 'active' : '' }}"
                    href="{{ route('user.pdf.book.orders') }}"><i class="fa-solid fa-file-pdf"></i> PDF Book Orders</a></li>
            <li>
                <a href="#"
                    onclick="event.preventDefault(); document.getElementById('frontendLogoutForm').submit();"><i
                        class="fa-solid fa-right-from-bracket"></i> Logout</a>
                <form action="{{ route('user.logout') }}" id="frontendLogoutForm" method="POST">@csrf</form>
            </li>
        </ul>
    </div>
</div>
