@extends('frontend.layouts.master')

@section('title', 'About Me')

@push('frontend_style')
    @include('frontend.pages.common.style')
    <style>
        .user-card {
            border: 1px solid #edf0f5;
            border-radius: 8px;
            padding: 28px;
            margin-bottom: 30px;
        }

        .user-card h4.title {
            margin: 0 0 24px 0;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 20px;
            font-weight: 700;
        }

        .info-group {
            margin-bottom: 16px;
        }

        .info-label {
            font-weight: 700;
            color: #111827;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .info-value {
            background: #f9fafb;
            border: 1px solid #edf0f5;
            border-radius: 8px;
            padding: 14px 18px;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            min-height: 52px;
            display: flex;
            align-items: center;
        }

        .info-icon {
            margin-right: 12px;
            color: #5F2DED;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .social-link-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        .social-link-btn i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .social-link-btn.facebook { background: #eff6ff; color: #1d4ed8; border-color: #dbeafe; }
        .social-link-btn.facebook:hover { background: #dbeafe; transform: translateY(-1px); }
        .social-link-btn.twitter { background: #f0f9ff; color: #0284c7; border-color: #e0f2fe; }
        .social-link-btn.twitter:hover { background: #e0f2fe; transform: translateY(-1px); }
        .social-link-btn.linkedin { background: #f0fdf4; color: #16a34a; border-color: #dcfce7; }
        .social-link-btn.linkedin:hover { background: #dcfce7; transform: translateY(-1px); }
        .social-link-btn.instagram { background: #fdf2f8; color: #db2777; border-color: #fce7f3; }
        .social-link-btn.instagram:hover { background: #fce7f3; transform: translateY(-1px); }
    </style>
@endpush

@section('frontend_content')
    @php
        $headerUser = $user ?? auth()->user();
        $headerProfileImage = $profileImage?->profile_image ?? ($headerUser?->profile?->profileImage?->profile_image ?? null);
        $headerEnrolledCount = $headerUser?->courseOrders()->where('status', 'Enrolled')->where('payment_status', 'Completed')->count() ?? 0;
        $headerCertificateCount = \App\Models\CreateCertificate::where('user_id', $headerUser?->id)->where('status', 'approved')->count() ?? 0;
    @endphp

    <div class="dashboardarea">
        <div class="container-fluid full__width__padding">
            <div class="row">
                <div class="col-xl-12">
                    <div class="dashboardarea__wraper">
                        <div class="dashboardarea__img">
                            <div class="dashboardarea__inner student__dashboard__inner">
                                <div class="dashboardarea__left">
                                    <div class="dashboardarea__left__img"><img loading="lazy"
                                            src="{{ $headerProfileImage ? asset($headerProfileImage) : asset('assets/frontend/img/testimonial/images.png') }}"
                                            alt="{{ $headerUser->name }}"></div>
                                    <div class="dashboardarea__left__content">
                                        <h4>{{ $headerUser->name }}</h4>
                                        <ul>
                                            <li><i class="fa-solid fa-book-open"></i> {{ $headerEnrolledCount }} Courses Enrolled</li>
                                            <li><i class="fa-solid fa-award"></i> {{ $headerCertificateCount }} Certificates</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="dashboardarea__right">
                                    <div class="dashboardarea__right__button"><a class="default__button"
                                            href="{{ route('courses') }}">Enroll A New Course <i
                                                class="fa-solid fa-arrow-right"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard">
        <div class="container-fluid full__width__padding">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-12">
                    @include('frontend.pages.account.sidebarmenu.sidebar')
                </div>
                <div class="col-xl-9 col-lg-9 col-md-12">
                    <div class="dashboard__content__wraper">
                        <div class="user-card">
                            <h4 class="title">About Me</h4>
                            <div class="user-info-display">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">Full Name</div>
                                            <div class="info-value">
                                                <i class="fa-solid fa-user info-icon"></i>
                                                {{ $user->name ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">Email Address</div>
                                            <div class="info-value">
                                                <i class="fa-solid fa-envelope info-icon"></i>
                                                {{ $user->email ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">Phone Number</div>
                                            <div class="info-value">
                                                <i class="fa-solid fa-phone info-icon"></i>
                                                {{ $user->phone ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">National ID Number</div>
                                            <div class="info-value">
                                                <i class="fa-solid fa-id-card info-icon"></i>
                                                {{ $profile->nid_num ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">Gender</div>
                                            <div class="info-value">
                                                <i class="fa-solid fa-venus-mars info-icon"></i>
                                                {{ $profile->gender ? ucfirst($profile->gender) : 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">Address</div>
                                            <div class="info-value">
                                                <i class="fa-solid fa-map-marker-alt info-icon"></i>
                                                {{ $profile->address ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <h5 style="font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 15px;">Social Media Profiles</h5>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                @if(!empty($profile->facebook))
                                                    <a href="{{ $profile->facebook }}" target="_blank" class="social-link-btn facebook">
                                                        <i class="fab fa-facebook-f"></i> Facebook Profile
                                                    </a>
                                                @else
                                                    <div class="info-value text-muted" style="border: 1px dashed #edf0f5;">
                                                        <i class="fab fa-facebook-f text-muted me-2"></i> Facebook URL not added
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                @if(!empty($profile->twitter))
                                                    <a href="{{ $profile->twitter }}" target="_blank" class="social-link-btn twitter">
                                                        <i class="fab fa-twitter"></i> Twitter Profile
                                                    </a>
                                                @else
                                                    <div class="info-value text-muted" style="border: 1px dashed #edf0f5;">
                                                        <i class="fab fa-twitter text-muted me-2"></i> Twitter URL not added
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                @if(!empty($profile->linkedIn))
                                                    <a href="{{ $profile->linkedIn }}" target="_blank" class="social-link-btn linkedin">
                                                        <i class="fab fa-linkedin-in"></i> LinkedIn Profile
                                                    </a>
                                                @else
                                                    <div class="info-value text-muted" style="border: 1px dashed #edf0f5;">
                                                        <i class="fab fa-linkedin-in text-muted me-2"></i> LinkedIn URL not added
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                @if(!empty($profile->instagram))
                                                    <a href="{{ $profile->instagram }}" target="_blank" class="social-link-btn instagram">
                                                        <i class="fab fa-instagram"></i> Instagram Profile
                                                    </a>
                                                @else
                                                    <div class="info-value text-muted" style="border: 1px dashed #edf0f5;">
                                                        <i class="fab fa-instagram text-muted me-2"></i> Instagram URL not added
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
@endpush
