@if ($certificates->count() > 0)
    <div class="user-table table-responsive">
        <table class="table table-borderless table-hover align-middle text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Requested</th>
                    <th>Issued</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($certificates as $certificate)
                    <tr>
                        <td>{{ $certificates->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $certificate->course->name ?? 'N/A' }}</strong></td>
                        <td>
                            @if ($certificate->status === 'pending')
                                <span class="badge badge-info">Pending</span>
                            @elseif($certificate->status === 'approved')
                                <span class="badge badge-success">Approved</span>
                            @else
                                <span class="badge badge-danger">Rejected</span>
                            @endif
                        </td>
                        <td>{{ $certificate->created_at->format('d M, Y') }}</td>
                        <td>{{ $certificate->issued_date ? $certificate->issued_date->format('d M, Y') : '-' }}</td>
                        <td>
                            @if ($certificate->status === 'approved')
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('certificate.details', $certificate->id) }}" class="action-icon-btn" title="View Certificate Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm text-white certificate-download-btn"
                                        style="background-color: #5F2DED; border-radius: 6px; font-weight: 600; padding: 6px 14px;"
                                        data-certificate-number="{{ $certificate->certificate_number }}"
                                        data-course-name="{{ $certificate->course->name ?? 'N/A' }}"
                                        data-user-name="{{ auth()->user()->name ?? 'Student' }}"
                                        data-issued-date="{{ $certificate->issued_date ? $certificate->issued_date->format('d M, Y') : now()->format('d M, Y') }}"
                                        data-company-name="{{ $companyName ?? '' }}">
                                        <i class="fa-solid fa-download"></i> Download
                                    </button>
                                </div>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled style="border-radius: 6px; font-weight: 600; padding: 6px 14px;">
                                    <i class="fa-solid fa-clock"></i> Not Ready
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($certificates->hasPages())
        <div class="main__pagination__wrapper mt-4 d-flex justify-content-center">
            <ul class="main__page__pagination">
                @if ($certificates->onFirstPage())
                    <li class="disabled"><span aria-label="Previous"><i class="icofont-double-left"></i></span></li>
                @else
                    <li><a href="{{ $certificates->previousPageUrl() }}" aria-label="Previous"><i class="icofont-double-left"></i></a></li>
                @endif

                @foreach ($certificates->getUrlRange(1, $certificates->lastPage()) as $page => $url)
                    <li><a class="{{ $page == $certificates->currentPage() ? 'active' : '' }}" href="{{ $url }}">{{ $page }}</a></li>
                @endforeach

                @if ($certificates->hasMorePages())
                    <li><a href="{{ $certificates->nextPageUrl() }}" aria-label="Next"><i class="icofont-double-right"></i></a></li>
                @else
                    <li class="disabled"><span aria-label="Next"><i class="icofont-double-right"></i></span></li>
                @endif
            </ul>
        </div>
    @endif
@else
    <div class="alert alert-info">You have not requested any certificates yet.</div>
@endif
