@extends('layouts.admin.master')
@section('title', __('Enquiry Details'))

@php
    $statusBadge = match ($enquiry->status) {
        'new' => 'badge-light-info',
        'read' => 'badge-light-secondary',
        'replied' => 'badge-light-success',
        'archived' => 'badge-light-warning',
        default => 'badge-light-secondary',
    };
@endphp

@section('content')
<div class="container-fluid nb-enquiry-detail">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header card-no-border d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <p class="nb-enquiry-kicker mb-1">{{ __('Contact inbox') }}</p>
                        <h5 class="mb-1">{{ __('Enquiry') }} #{{ $enquiry->id }}</h5>
                        <span class="badge {{ $statusBadge }}">{{ ucfirst($enquiry->status) }}</span>
                    </div>
                    <a href="{{ route('enquiries.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left pe-1"></i> {{ __('Back to Enquiries') }}
                    </a>
                </div>

                <div class="card-body pt-0">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="nb-enquiry-panel h-100">
                                <h6 class="nb-enquiry-panel-title">{{ __('Sender') }}</h6>
                                <div class="nb-enquiry-field">
                                    <span class="nb-enquiry-label">{{ __('Name') }}</span>
                                    <span class="nb-enquiry-value">{{ $enquiry->name }}</span>
                                </div>
                                <div class="nb-enquiry-field">
                                    <span class="nb-enquiry-label">{{ __('Email') }}</span>
                                    <a class="nb-enquiry-value" href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>
                                </div>
                                <div class="nb-enquiry-field mb-0">
                                    <span class="nb-enquiry-label">{{ __('Phone') }}</span>
                                    @if ($enquiry->phone)
                                        <a class="nb-enquiry-value" href="tel:{{ preg_replace('/\s+/', '', $enquiry->phone) }}">{{ $enquiry->phone }}</a>
                                    @else
                                        <span class="nb-enquiry-value text-muted">—</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="nb-enquiry-panel h-100">
                                <h6 class="nb-enquiry-panel-title">{{ __('Details') }}</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="nb-enquiry-field mb-0">
                                            <span class="nb-enquiry-label">{{ __('Received') }}</span>
                                            <span class="nb-enquiry-value">{{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="nb-enquiry-field mb-0">
                                            <span class="nb-enquiry-label">{{ __('Status') }}</span>
                                            <select
                                                id="enquiry-status"
                                                class="form-select form-select-sm nb-enquiry-status"
                                                data-url="{{ route('enquiries.update-status', $enquiry) }}"
                                            >
                                                @foreach (['new', 'read', 'replied', 'archived'] as $status)
                                                    <option value="{{ $status }}" @selected($enquiry->status === $status)>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="nb-enquiry-field mb-0">
                                            <span class="nb-enquiry-label">{{ __('Subject') }}</span>
                                            <span class="nb-enquiry-value">{{ $enquiry->subject ?: '—' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="nb-enquiry-panel nb-enquiry-message">
                                <h6 class="nb-enquiry-panel-title">{{ __('Message') }}</h6>
                                <div class="nb-enquiry-message-body">{{ $enquiry->message }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#enquiry-status').on('change', function () {
        const select = $(this);
        const url = select.data('url');
        const status = select.val();

        $.ajax({
            url: url,
            type: 'PATCH',
            data: { status: status },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            },
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: response.message || @json(__('Updated')),
                    timer: 1200,
                    showConfirmButton: false,
                });
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: @json(__('Could not update status')),
                });
            },
        });
    });
</script>
@endpush
