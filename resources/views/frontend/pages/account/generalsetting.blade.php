@extends('frontend.layouts.master')

@section('title', 'General Setting')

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

        .form-group-contact {
            margin-bottom: 20px;
        }

        .form-group-contact label.form-label {
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
            font-size: 14px;
            display: inline-block;
        }

        .form-icon-contact {
            position: relative;
        }

        .form-icon-contact i.input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 15px;
            transition: 0.3s;
            z-index: 5;
        }

        .form-icon-contact .form-control {
            padding-left: 48px;
            border-radius: 8px;
            border: 1px solid #edf0f5;
            font-size: 14px;
            font-weight: 600;
            background: #fff;
            color: #111827;
            transition: 0.3s;
            box-shadow: none;
            height: 50px;
        }

        .form-icon-contact .form-control:focus {
            border-color: #5F2DED;
            box-shadow: 0 0 0 4px rgba(95, 45, 237, 0.12);
            outline: none;
        }

        .form-icon-contact .form-control:focus ~ i.input-icon {
            color: #5F2DED;
        }

        .btn-theme-submit {
            min-width: 170px;
            padding: 0 24px;
            height: 48px;
            background: #5F2DED;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-theme-submit:hover {
            background: #4a1ec9;
            color: #fff;
            box-shadow: 0 8px 25px rgba(95, 45, 237, 0.3);
            transform: translateY(-1px);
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
                            <h4 class="title">General Info</h4>
                            <div class="user-form">
                                <form action="{{ route('general.store') }}" method="POST" novalidate>
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Full Name</label>
                                                <div class="form-icon-contact">
                                                    <input type="text" name="name" class="form-control bg-light"
                                                        value="{{ $user->name ?? (auth()->user()->name ?? '') }}"
                                                        placeholder="Full Name" disabled />
                                                    <i class="fa-solid fa-user input-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Email</label>
                                                <div class="form-icon-contact">
                                                    <input type="text" name="email" class="form-control bg-light"
                                                        value="{{ $user->email ?? (auth()->user()->email ?? '') }}"
                                                        placeholder="Email" disabled />
                                                    <i class="fa-solid fa-envelope input-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group-contact">
                                                <label class="form-label">Phone</label>
                                                <div class="form-icon-contact">
                                                    <input type="text" name="phone"
                                                        class="form-control @error('phone') is-invalid @enderror"
                                                        value="{{ old('phone', $user->phone ?? (auth()->user()->phone ?? '')) }}"
                                                        placeholder="Phone" />
                                                    <i class="fa-solid fa-phone input-icon"></i>
                                                </div>
                                                @error('phone')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" class="btn-theme-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="user-card">
                            <h4 class="title">Change Password</h4>
                            <div class="user-form">
                                <form action="{{ route('mypostupdate.password') }}" method="POST" novalidate>
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group-contact">
                                                <label class="form-label">Old Password</label>
                                                <div class="form-icon-contact">
                                                    <input type="password" name="old_password"
                                                        class="form-control @error('old_password') is-invalid @enderror"
                                                        placeholder="Old Password" />
                                                    <i class="fa-solid fa-lock input-icon"></i>
                                                </div>
                                                @error('old_password')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group-contact">
                                                <label class="form-label">New Password</label>
                                                <div class="form-icon-contact">
                                                    <input type="password" name="password"
                                                        class="form-control @error('password') is-invalid @enderror"
                                                        placeholder="New Password" />
                                                    <i class="fa-solid fa-lock input-icon"></i>
                                                </div>
                                                @error('password')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group-contact">
                                                <label class="form-label">Re-Type Password</label>
                                                <div class="form-icon-contact">
                                                    <input type="password" name="password_confirmation"
                                                        class="form-control @error('password_confirmation') is-invalid @enderror"
                                                        placeholder="Re-Type Password" />
                                                    <i class="fa-solid fa-lock input-icon"></i>
                                                </div>
                                                @error('password_confirmation')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" class="btn-theme-submit"><i class="fa-solid fa-key"></i> Change Password</button>
                                    </div>
                                </form>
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
