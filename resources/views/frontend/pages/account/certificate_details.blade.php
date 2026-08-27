@extends('frontend.layouts.master')

@section('title', 'Certificate Details')

@push('frontend_style')
    @include('frontend.pages.common.style')
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .user-card {
            border: 1px solid #edf0f5;
            border-radius: 8px;
            padding: 28px;
            margin-bottom: 30px;
        }

        .user-card h3.title {
            margin: 0 0 24px 0;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 22px;
            font-weight: 700;
        }

        .cert-preview-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 1.414 / 1;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
            background: #040d18;
            font-family: 'Inter', sans-serif;
        }

        .cert-bg {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('certificate.png') }}');
            background-size: cover;
            background-position: center;
        }

        .cert-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(2, 14, 26, 0.48);
        }

        .cert-content {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3% 6%;
        }

        .cert-border-outer {
            position: absolute;
            inset: 2%;
            border: 3px solid #5F2DED;
            border-radius: 6px;
            pointer-events: none;
        }

        .cert-border-inner {
            position: absolute;
            inset: calc(2% + 10px);
            border: 1px solid #5F2DED;
            border-radius: 4px;
            pointer-events: none;
        }

        .cert-bar-top {
            position: absolute;
            left: calc(2% + 10px);
            right: calc(2% + 10px);
            top: calc(2% + 10px);
            height: 5px;
            background: #5F2DED;
            border-radius: 2px;
        }

        .cert-bar-bottom {
            position: absolute;
            left: calc(2% + 10px);
            right: calc(2% + 10px);
            bottom: calc(2% + 10px);
            height: 5px;
            background: #5F2DED;
            border-radius: 2px;
        }

        .cert-brand {
            font-size: 2.2em;
            font-weight: 800;
            letter-spacing: 0.05em;
            margin-bottom: 1%;
            text-transform: uppercase;
            font-family: 'Inter', sans-serif;
            text-align: center;
        }

        .cert-brand-cyber { color: #ffffff; }
        .cert-brand-bd { color: #5F2DED; }

        .cert-title {
            font-family: 'Cinzel', serif;
            font-size: 1.9em;
            font-weight: 700;
            color: #fff;
            text-align: center;
            line-height: 1.15;
            margin-bottom: 1%;
        }

        .cert-title-line {
            width: 40%;
            height: 1px;
            background: linear-gradient(90deg, transparent, #5F2DED, transparent);
            margin: 0 auto 2%;
        }

        .cert-subtitle {
            font-size: 0.65em;
            color: #b4cde6;
            margin-bottom: 1.5%;
        }

        .cert-name {
            font-family: 'Cinzel', serif;
            font-size: 1.6em;
            font-weight: 700;
            color: #5F2DED;
            text-align: center;
            margin-bottom: 0.5%;
        }

        .cert-name-line {
            width: 50%;
            height: 1px;
            background: #5F2DED;
            margin: 0 auto 1.5%;
            opacity: 0.6;
        }

        .cert-completed-text {
            font-size: 0.62em;
            color: #b4cde6;
            margin-bottom: 1%;
        }

        .cert-course {
            font-size: 1.1em;
            font-weight: 700;
            color: #fff;
            text-align: center;
            margin-bottom: 2%;
        }

        .cert-divider {
            display: flex;
            align-items: center;
            width: 70%;
            gap: 8px;
            margin-bottom: 2%;
        }

        .cert-divider-line {
            flex: 1;
            height: 1px;
            background: #5F2DED;
            opacity: 0.6;
        }

        .cert-divider-dot {
            width: 7px;
            height: 7px;
            background: #5F2DED;
            border-radius: 50%;
        }

        .cert-info-row {
            display: flex;
            justify-content: space-between;
            width: 78%;
            margin-bottom: 2.5%;
        }

        .cert-info-label {
            font-size: 0.48em;
            letter-spacing: 0.12em;
            color: #8caac8;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .cert-info-value {
            font-size: 0.62em;
            font-weight: 700;
            color: #5F2DED;
        }

        .cert-info-right { text-align: right; }

        .cert-sig-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            width: 78%;
            position: relative;
        }

        .cert-sig {
            text-align: center;
            flex: 1;
        }

        .cert-sig-line {
            width: 80%;
            height: 1px;
            background: #5F2DED;
            margin: 0 auto 4px;
        }

        .cert-sig-name {
            font-size: 0.55em;
            font-weight: 600;
            color: #fff;
        }

        .cert-sig-title {
            font-size: 0.45em;
            color: #8caac8;
        }

        .cert-download-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 24px;
            padding: 14px 32px;
            background: #5F2DED;
            color: #fff;
            font-weight: 700;
            border-radius: 50px;
            border: none;
            font-size: 0.95rem;
            box-shadow: 0 8px 24px rgba(95, 45, 237, 0.35);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .cert-download-btn:hover {
            background: #4a1ec9;
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(95, 45, 237, 0.5);
            color: #fff;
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
                            <h3 class="title">Certificate Details</h3>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <p class="text-muted mb-1" style="font-size:0.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">
                                        Course
                                    </p>
                                    <h6 class="mb-0">{{ $certificate->course->name ?? 'N/A' }}</h6>
                                </div>
                                <div class="col-sm-6">
                                    <p class="text-muted mb-1" style="font-size:0.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">
                                        Status
                                    </p>
                                    @if ($certificate->status === 'pending')
                                        <span class="badge bg-warning text-dark px-3 py-2">⏳ Pending Review</span>
                                    @elseif($certificate->status === 'approved')
                                        <span class="badge bg-success px-3 py-2">✅ Approved</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2">❌ Rejected</span>
                                    @endif
                                </div>

                                @if ($certificate->status === 'approved')
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-1" style="font-size:0.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">
                                            Certificate No.
                                        </p>
                                        <h6 class="mb-0 text-primary" style="font-family:monospace; color: #5F2DED !important;">
                                            {{ $certificate->certificate_number }}
                                        </h6>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-1" style="font-size:0.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">
                                            Issued Date
                                        </p>
                                        <h6 class="mb-0">{{ $certificate->issued_date->format('d M, Y') }}</h6>
                                    </div>
                                @endif
                            </div>

                            @if ($certificate->status === 'rejected')
                                <div class="alert alert-danger">
                                    <strong>Rejection Reason:</strong>
                                    <p class="mb-0">{{ $certificate->rejection_reason }}</p>
                                </div>
                            @endif

                            @if ($certificate->status === 'approved')
                                <hr class="my-4">
                                <h5 class="mb-3" style="font-weight:700;">📜 Certificate Preview</h5>

                                <div class="cert-preview-wrapper">
                                    <div class="cert-bg"></div>
                                    <div class="cert-border-outer"></div>
                                    <div class="cert-border-inner"></div>
                                    <div class="cert-bar-top"></div>
                                    <div class="cert-bar-bottom"></div>

                                    <div class="cert-content">
                                        <div class="cert-brand">
                                            <span class="cert-brand-cyber">CYBER</span> <span class="cert-brand-bd">BD</span>
                                        </div>

                                        <div class="cert-title">Certificate of Completion</div>
                                        <div class="cert-title-line"></div>

                                        <div class="cert-subtitle">This is to certify that</div>

                                        <div class="cert-name">{{ $certificate->user->name ?? 'Student Name' }}</div>
                                        <div class="cert-name-line"></div>

                                        <div class="cert-completed-text">has successfully completed the course</div>

                                        <div class="cert-course">{{ $certificate->course->name ?? 'N/A' }}</div>

                                        <div class="cert-divider">
                                            <div class="cert-divider-line"></div>
                                            <div class="cert-divider-dot"></div>
                                            <div class="cert-divider-line"></div>
                                        </div>

                                        <div class="cert-info-row">
                                            <div>
                                                <div class="cert-info-label">Certificate No.</div>
                                                <div class="cert-info-value">{{ $certificate->certificate_number }}</div>
                                            </div>
                                            <div class="cert-info-right">
                                                <div class="cert-info-label">Date of Issue</div>
                                                <div class="cert-info-value">{{ $certificate->issued_date->format('d M, Y') }}</div>
                                            </div>
                                        </div>

                                        <div class="cert-sig-row">
                                            <div class="cert-sig">
                                                <div class="cert-sig-line"></div>
                                                <div class="cert-sig-name">Authorized Signature</div>
                                                <div class="cert-sig-title">Director of Education</div>
                                            </div>
                                            <div style="flex:0.6;"></div>
                                            <div class="cert-sig">
                                                <div class="cert-sig-line"></div>
                                                <div class="cert-sig-name">Program Director</div>
                                                <div class="cert-sig-title">Academic Affairs</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-3">
                                    <button type="button" class="cert-download-btn certificate-download-btn"
                                        data-certificate-number="{{ $certificate->certificate_number }}"
                                        data-course-name="{{ $certificate->course->name ?? 'N/A' }}"
                                        data-user-name="{{ $certificate->user->name ?? 'Student' }}"
                                        data-issued-date="{{ $certificate->issued_date->format('d M, Y') }}"
                                        data-company-name="{{ $companyName ?? '' }}">
                                        <i class="fa-solid fa-download"></i> Download PDF Certificate
                                    </button>
                                </div>
                            @endif

                            <div class="mt-4">
                                <a href="{{ route('user.certificates') }}" class="default__button" style="background: #374151;">
                                    <i class="fa-solid fa-arrow-left"></i> Back to Certificates
                                </a>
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
    @if ($certificate->status === 'approved')
        @include('frontend.pages.account.certificates_js')
    @endif
@endpush
