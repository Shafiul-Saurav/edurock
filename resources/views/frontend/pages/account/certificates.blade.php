@extends('frontend.layouts.master')

@section('title', 'My Certificates')

@push('frontend_style')
    @include('frontend.pages.common.style')
    <style>
        .user-card {
            border: 1px solid #edf0f5;
            border-radius: 8px;
            padding: 28px;
            margin-bottom: 30px;
        }

        .user-card .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
        }

        .user-card .header h4.title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }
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
                            <div class="header">
                                <div>
                                    <h4 class="title">Certificate Requests</h4>
                                    <p class="text-muted mb-0" style="font-size: 13px;">Track your pending and approved certificates.</p>
                                </div>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('my.courses') }}" class="default__button" style="padding: 8px 18px; font-size: 13px;">
                                        Completed Courses <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    @if(\Illuminate\Support\Facades\Route::has('verify.certificate'))
                                        <a href="{{ route('verify.certificate') }}" class="default__button" style="background: #374151; padding: 8px 18px; font-size: 13px;">
                                            Verify Certificate <i class="fa-solid fa-shield-halved"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @include('frontend.pages.account.partials.certificates_list', ['certificates' => $certificates])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
    @include('frontend.pages.account.certificates_js')
@endpush
