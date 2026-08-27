@extends('frontend.layouts.master')

@section('title', 'PDF Book Order Details')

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

        .details-table th {
            width: 30%;
            color: #4b5563;
            font-weight: 700;
            padding: 12px 16px;
            border-bottom: 1px solid #edf0f5;
        }

        .details-table td {
            color: #111827;
            font-weight: 600;
            padding: 12px 16px;
            border-bottom: 1px solid #edf0f5;
        }
    </style>
@endpush

@section('frontend_content')
    @php
        $headerUser = auth()->user();
        $headerProfileImage = $headerUser?->profile?->profileImage?->profile_image ?? null;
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
                                <h4 class="title">PDF Book Order Details</h4>
                                <a href="{{ route('user.pdf.book.orders') }}" class="default__button" style="padding: 8px 18px; font-size: 13px;">
                                    Back to Orders
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table details-table">
                                    <tbody>
                                        <tr>
                                            <th>Order Number</th>
                                            <td><strong>{{ $order->order_number ?? sprintf('#%s', str_pad($order->id, 6, '0', STR_PAD_LEFT)) }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>PDF Book</th>
                                            <td>
                                                @if(\Illuminate\Support\Facades\Route::has('pdf.book.details'))
                                                    <a href="{{ route('pdf.book.details', $order->pdf_book_id) }}" class="text-primary font-weight-bold" style="color: #5F2DED !important;">
                                                        {{ $order->pdfBook?->title ?? ($order->pdfBook?->name ?? 'PDF Book details') }}
                                                    </a>
                                                @else
                                                    <strong>{{ $order->pdfBook?->title ?? ($order->pdfBook?->name ?? 'PDF Book details') }}</strong>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Purchased Date</th>
                                            <td>{{ $order->created_at?->format('F j, Y') ?? optional($order->date)->format('F j, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Total Amount</th>
                                            <td><strong>{{ $order->currency ?? 'BDT' }}{{ number_format($order->amount, 2) }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Payment Method</th>
                                            <td>
                                                @php $pm = $order->payment_method ?? '' @endphp
                                                @if (strtolower($pm) === 'sslcommerz')
                                                    <span class="badge badge-info">SSLCommerz</span>
                                                @elseif(strtolower($pm) === 'shurjopay')
                                                    <span class="badge badge-success">ShurjoPay</span>
                                                @elseif(strtolower($pm) === 'stripe')
                                                    <span class="badge badge-info">Stripe</span>
                                                @elseif(strtolower($pm) === 'paypal')
                                                    <span class="badge badge-info">PayPal</span>
                                                @else
                                                    <span class="badge badge-primary">{{ $order->payment_method ?? 'Unknown' }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Payment Status</th>
                                            <td>
                                                @php $pstat = strtolower($order->payment_status ?? 'pending') @endphp
                                                @if ($pstat === 'pending')
                                                    <span class="badge badge-info">Pending</span>
                                                @elseif($pstat === 'completed')
                                                    <span class="badge badge-success">Completed</span>
                                                @elseif($pstat === 'failed')
                                                    <span class="badge badge-danger">Failed</span>
                                                @elseif($pstat === 'cancelled')
                                                    <span class="badge badge-secondary">Cancelled</span>
                                                @else
                                                    <span class="badge badge-primary">{{ ucfirst($order->payment_status ?? 'Unknown') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Order Status</th>
                                            <td>
                                                @php $ostat = strtolower($order->status ?? 'pending') @endphp
                                                @if ($ostat === 'pending')
                                                    <span class="badge badge-info">Pending</span>
                                                @elseif($ostat === 'processing')
                                                    <span class="badge badge-info">Processing</span>
                                                @elseif($ostat === 'shipped')
                                                    <span class="badge badge-primary">Shipped</span>
                                                @elseif($ostat === 'delivered' || $ostat === 'enrolled' || $ostat === 'completed')
                                                    <span class="badge badge-success">{{ ucfirst($order->status) }}</span>
                                                @elseif($ostat === 'cancelled')
                                                    <span class="badge badge-danger">Cancelled</span>
                                                @else
                                                    <span class="badge badge-primary">{{ ucfirst($order->status ?? 'Unknown') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if ($order->transaction_id)
                                            <tr>
                                                <th>Transaction ID</th>
                                                <td><code>{{ $order->transaction_id }}</code></td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <th>Billing Name</th>
                                            <td>{{ $order->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Billing Email</th>
                                            <td>{{ $order->email ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Billing Phone</th>
                                            <td>{{ $order->phone ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Billing Address</th>
                                            <td>{{ $order->address ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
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
