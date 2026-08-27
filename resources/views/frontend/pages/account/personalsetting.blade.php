@extends('frontend.layouts.master')

@section('title', 'Personal Setting')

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
                            <h4 class="title">Profile Info</h4>
                            <div class="user-form">
                                <form action="{{ route('personal.store') }}" method="POST" id="personalInfoForm" novalidate>
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">National ID</label>
                                                <div class="form-icon-contact">
                                                    <input type="number" name="nid_num"
                                                        class="form-control @error('nid_num') is-invalid @enderror"
                                                        value="{{ old('nid_num', $profile->nid_num ?? '') }}"
                                                        placeholder="National ID Number" />
                                                    <i class="fa-solid fa-id-card input-icon"></i>
                                                </div>
                                                @error('nid_num')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Gender</label>
                                                <div class="form-icon-contact">
                                                    <select name="gender"
                                                        class="form-control @error('gender') is-invalid @enderror">
                                                        <option value="">Select Gender</option>
                                                        <option value="male" @selected(old('gender', $profile->gender ?? '') === 'male')>Male</option>
                                                        <option value="female" @selected(old('gender', $profile->gender ?? '') === 'female')>Female</option>
                                                        <option value="other" @selected(old('gender', $profile->gender ?? '') === 'other')>Other</option>
                                                    </select>
                                                    <i class="fa-solid fa-venus-mars input-icon"></i>
                                                </div>
                                                @error('gender')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Facebook</label>
                                                <div class="form-icon-contact">
                                                    <input type="url" name="facebook"
                                                        class="form-control @error('facebook') is-invalid @enderror"
                                                        value="{{ old('facebook', $profile->facebook ?? '') }}"
                                                        placeholder="Facebook Profile URL" />
                                                    <i class="fab fa-facebook-f input-icon"></i>
                                                </div>
                                                @error('facebook')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Twitter</label>
                                                <div class="form-icon-contact">
                                                    <input type="url" name="twitter"
                                                        class="form-control @error('twitter') is-invalid @enderror"
                                                        value="{{ old('twitter', $profile->twitter ?? '') }}"
                                                        placeholder="Twitter Profile URL" />
                                                    <i class="fab fa-twitter input-icon"></i>
                                                </div>
                                                @error('twitter')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">LinkedIn</label>
                                                <div class="form-icon-contact">
                                                    <input type="url" name="linkedIn"
                                                        class="form-control @error('linkedIn') is-invalid @enderror"
                                                        value="{{ old('linkedIn', $profile->linkedIn ?? '') }}"
                                                        placeholder="LinkedIn Profile URL" />
                                                    <i class="fab fa-linkedin-in input-icon"></i>
                                                </div>
                                                @error('linkedIn')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Instagram</label>
                                                <div class="form-icon-contact">
                                                    <input type="url" name="instagram"
                                                        class="form-control @error('instagram') is-invalid @enderror"
                                                        value="{{ old('instagram', $profile->instagram ?? '') }}"
                                                        placeholder="Instagram Profile URL" />
                                                    <i class="fab fa-instagram input-icon"></i>
                                                </div>
                                                @error('instagram')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Experience</label>
                                                <div class="form-icon-contact">
                                                    <input type="text" name="experience"
                                                        class="form-control @error('experience') is-invalid @enderror"
                                                        value="{{ old('experience', $profile->experience ?? '') }}"
                                                        placeholder="Experience (e.g., 2 years, 5+ years)" />
                                                    <i class="fa-solid fa-briefcase input-icon"></i>
                                                </div>
                                                @error('experience')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group-contact">
                                                <label class="form-label">Address</label>
                                                <div class="form-icon-contact">
                                                    <input type="text" name="address"
                                                        class="form-control @error('address') is-invalid @enderror"
                                                        value="{{ old('address', $profile->address ?? '') }}"
                                                        placeholder="Address" />
                                                    <i class="fa-solid fa-map-marker-alt input-icon"></i>
                                                </div>
                                                @error('address')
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('personalInfoForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Warning!',
                        html: `
                            <div class="text-start" style="font-size: 14px; line-height: 1.6; text-align: left;">
                                <p style="font-size: 14px; color: #e05a2b; font-style: italic;">
                                    Please provide authentic information. If any fake or false information is found during verification, the administration reserves the right to restrict account access.
                                </p>
                            </div>
                        `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#5F2DED',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Proceed',
                        cancelButtonText: 'Cancel',
                        customClass: {
                            popup: 'rounded-3'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            }
        });
    </script>
@endpush
