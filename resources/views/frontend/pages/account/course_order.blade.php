@extends('frontend.layouts.master')

@section('title', 'Course Orders')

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

        .course-orders-table th:last-child,
        .course-orders-table td:last-child {
            text-align: right;
        }

        .course-orders-table .status-badge {
            display: inline-flex;
            align-items: center;
            min-width: 88px;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        .course-orders-table .status-badge.badge-success {
            background: #e8f8ef;
            color: #16834b;
        }

        .course-orders-table .status-badge.badge-info {
            background: #e8f4ff;
            color: #1769aa;
        }

        .course-orders-table .status-badge.badge-danger {
            background: #fff0f0;
            color: #c53030;
        }

        .course-orders-table .status-badge.badge-primary {
            background: #f0ecff;
            color: #5b35d5;
        }

        .course-orders-table .action-dropdown {
            position: relative;
            display: inline-block;
        }

        .course-orders-table .action-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            padding: 0;
            border: 1px solid #e3e7ef;
            border-radius: 8px;
            background: transparent !important;
            color: #5d6675;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .course-orders-table .action-icon-btn:hover,
        .course-orders-table .action-icon-btn:focus {
            border-color: #5b35d5;
            background: transparent !important;
            color: #5b35d5;
            box-shadow: 0 0 0 3px rgba(91, 53, 213, 0.1);
        }

        .course-orders-table .action-dropdown .dropdown-menu {
            display: none;
            min-width: 210px;
            margin-top: 8px;
            padding: 8px;
            border: 1px solid #edf0f5;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(25, 35, 55, 0.12);
        }

        .course-orders-table .action-dropdown .dropdown-menu.show {
            display: block;
        }

        .course-orders-table .action-dropdown .dropdown-menu > li {
            display: block !important;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .course-orders-table .action-dropdown .dropdown-item {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 9px 10px;
            border-radius: 6px;
            color: #273142;
            font-size: 13px;
            font-weight: 500;
        }

        .course-orders-table .action-dropdown .dropdown-item:hover {
            background: #f5f2ff;
            color: #5b35d5;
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
                        <div class="user-card mb-0">
                            <div class="header">
                                <h4 class="title">Course Orders</h4>
                                <a href="{{ route('user.dashboard') }}" class="default__button" style="padding: 8px 18px; font-size: 13px;">
                                    Back to Dashboard <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                            <div class="user-table table-responsive">
                                <table class="table table-borderless table-hover align-middle text-nowrap course-orders-table">
                                    <thead>
                                        <tr>
                                            <th>#Order No</th>
                                            <th>Purchased Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($orders as $order)
                                            @php
                                                $status = strtolower($order->payment_status ?: $order->status);
                                                $badgeClass = match ($status) {
                                                    'completed', 'enrolled' => 'badge-success',
                                                    'pending' => 'badge-info',
                                                    'failed', 'cancelled' => 'badge-danger',
                                                    default => 'badge-primary',
                                                };
                                                $displayStatus = $order->payment_status
                                                    ? ucfirst($order->payment_status)
                                                    : ucfirst($order->status);
                                            @endphp
                                            <tr>
                                                <td>
                                                    <span class="code">{{ $order->order_number ?? sprintf('#%s', str_pad($order->id, 6, '0', STR_PAD_LEFT)) }}</span>
                                                </td>
                                                <td>{{ $order->created_at?->format('F j, Y') ?? optional($order->date)->format('F j, Y') }}</td>
                                                <td>{{ $order->currency ?? 'BDT' }}{{ number_format($order->amount, 2) }}</td>
                                                <td><span class="status-badge {{ $badgeClass }}">{{ $displayStatus }}</span></td>
                                                <td>
                                                    <div class="action-dropdown dropdown">
                                                        <button class="action-icon-btn" type="button" data-bs-toggle="dropdown"
                                                            aria-expanded="false" aria-label="Order actions" title="Order actions">
                                                            <i class="fa-solid fa-ellipsis"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end" style="max-height: none !important; overflow: visible !important;">
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('course.details', $order->course_id) }}"><i class="fa-solid fa-eye me-2"></i> View Course</a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('course.order.details', $order->id) }}"><i class="fa-solid fa-file-lines me-2"></i> View Order Details</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5">
                                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px;">
                                                        <i class="fa-solid fa-shopping-cart" style="font-size: 48px; color: #d1d5db;"></i>
                                                        <p style="color: #6b7280; font-weight: 600; margin: 0;">No Course Orders Yet</p>
                                                        <a href="{{ route('courses') }}" class="default__button">
                                                            <i class="fa-solid fa-book"></i> Enroll in a Course
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($orders->hasPages())
                                <div class="main__pagination__wrapper mt-4 d-flex justify-content-center">
                                    <ul class="main__page__pagination">
                                        @if ($orders->onFirstPage())
                                            <li class="disabled"><span aria-label="Previous"><i class="icofont-double-left"></i></span></li>
                                        @else
                                            <li><a href="{{ $orders->previousPageUrl() }}" aria-label="Previous"><i class="icofont-double-left"></i></a></li>
                                        @endif

                                        @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                                            <li><a class="{{ $page == $orders->currentPage() ? 'active' : '' }}" href="{{ $url }}">{{ $page }}</a></li>
                                        @endforeach

                                        @if ($orders->hasMorePages())
                                            <li><a href="{{ $orders->nextPageUrl() }}" aria-label="Next"><i class="icofont-double-right"></i></a></li>
                                        @else
                                            <li class="disabled"><span aria-label="Next"><i class="icofont-double-right"></i></span></li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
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
