@extends('layouts.admin.master')
@section('title', __('Payment gateway'))

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <form method="POST" action="{{ route('settings.payment-gateway.update') }}" id="payment-gateway-form">
            @csrf
            @method('PUT')

            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h4 class="mb-1">{{ __('Payment gateway') }}</h4>
                    <p class="text-muted mb-0">{{ __('Stripe keys are saved in the dashboard, encrypted at rest, and override .env at runtime.') }}</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button
                        type="button"
                        id="verify-stripe-btn"
                        class="btn btn-outline-primary"
                        data-url="{{ route('settings.payment-gateway.verify') }}"
                    >
                        {{ __('Verify connection') }}
                    </button>
                    <button type="submit" class="btn btn-primary">{{ __('Save gateway') }}</button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header card-no-border">
                    <h5 class="mb-0">{{ __('Stripe payment gateway') }}</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border mb-4">
                        <strong>{{ __('Gateway status') }}:</strong> {{ $gatewayStatus }}
                        @if (! $hasActiveKeys)
                            <span class="text-muted">— {{ __('Add publishable + secret keys for the selected environment.') }}</span>
                        @endif
                    </div>

                    <div class="row custom-input">
                        <div class="col-md-4 mb-3">
                            <div class="form-check custom-switch">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    name="stripe_enabled"
                                    id="stripe_enabled"
                                    value="1"
                                    @checked(old('stripe_enabled', $settings['stripe_enabled'] ?? '1') === '1')
                                >
                                <label class="form-check-label" for="stripe_enabled">{{ __('Enable Stripe') }}</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="stripe_environment">{{ __('Environment') }}</label>
                            <select name="stripe_environment" id="stripe_environment" class="form-select" required>
                                <option value="test" @selected(old('stripe_environment', $settings['stripe_environment'] ?? 'test') === 'test')>{{ __('Test') }}</option>
                                <option value="live" @selected(old('stripe_environment', $settings['stripe_environment'] ?? '') === 'live')>{{ __('Live') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="stripe_currency">{{ __('Payment currency') }}</label>
                            @php $currency = strtoupper(old('stripe_currency', $settings['stripe_currency'] ?? 'usd')); @endphp
                            <select name="stripe_currency" id="stripe_currency" class="form-select" required>
                                @foreach (['USD', 'EUR', 'GBP', 'CAD', 'AUD'] as $code)
                                    <option value="{{ strtolower($code) }}" @selected($currency === $code)>{{ $code }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header card-no-border">
                    <h5 class="mb-0">{{ __('Test keys') }}</h5>
                    <small class="text-muted">{{ __('Used when Environment is Test') }}</small>
                </div>
                <div class="card-body">
                    <div class="row custom-input">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="stripe_test_publishable_key">{{ __('Test publishable key') }}</label>
                            <input
                                type="text"
                                name="stripe_test_publishable_key"
                                id="stripe_test_publishable_key"
                                class="form-control"
                                value="{{ old('stripe_test_publishable_key', $settings['stripe_test_publishable_key'] ?? '') }}"
                                placeholder="pk_test_..."
                                autocomplete="off"
                            >
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" for="stripe_test_secret_key">
                                {{ __('Test secret key') }}
                                @if (!empty($settings['stripe_test_secret_set']))
                                    <span class="text-muted">({{ __('saved — leave blank to keep') }})</span>
                                @endif
                            </label>
                            <input
                                type="password"
                                name="stripe_test_secret_key"
                                id="stripe_test_secret_key"
                                class="form-control"
                                value=""
                                placeholder="{{ !empty($settings['stripe_test_secret_set']) ? '••••••••' : 'sk_test_...' }}"
                                autocomplete="new-password"
                            >
                            @if (!empty($settings['stripe_test_secret_set']))
                                <div class="form-check mt-2">
                                    <input type="checkbox" class="form-check-input" name="clear_test_secret" id="clear_test_secret" value="1">
                                    <label class="form-check-label" for="clear_test_secret">{{ __('Clear test secret') }}</label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header card-no-border">
                    <h5 class="mb-0">{{ __('Live keys') }}</h5>
                    <small class="text-muted">{{ __('Used when Environment is Live — switch carefully') }}</small>
                </div>
                <div class="card-body">
                    <div class="row custom-input">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="stripe_live_publishable_key">{{ __('Live publishable key') }}</label>
                            <input
                                type="text"
                                name="stripe_live_publishable_key"
                                id="stripe_live_publishable_key"
                                class="form-control"
                                value="{{ old('stripe_live_publishable_key', $settings['stripe_live_publishable_key'] ?? '') }}"
                                placeholder="pk_live_..."
                                autocomplete="off"
                            >
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" for="stripe_live_secret_key">
                                {{ __('Live secret key') }}
                                @if (!empty($settings['stripe_live_secret_set']))
                                    <span class="text-muted">({{ __('saved — leave blank to keep') }})</span>
                                @endif
                            </label>
                            <input
                                type="password"
                                name="stripe_live_secret_key"
                                id="stripe_live_secret_key"
                                class="form-control"
                                value=""
                                placeholder="{{ !empty($settings['stripe_live_secret_set']) ? '••••••••' : 'sk_live_...' }}"
                                autocomplete="new-password"
                            >
                            @if (!empty($settings['stripe_live_secret_set']))
                                <div class="form-check mt-2">
                                    <input type="checkbox" class="form-check-input" name="clear_live_secret" id="clear_live_secret" value="1">
                                    <label class="form-check-label" for="clear_live_secret">{{ __('Clear live secret') }}</label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">{{ __('Save gateway') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#verify-stripe-btn').on('click', function () {
        const btn = $(this);
        const url = btn.data('url');
        btn.prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            },
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: response.message || @json(__('Verified')),
                    timer: 2200,
                    showConfirmButton: false,
                });
            },
            error: function (xhr) {
                const message = xhr.responseJSON?.message || @json(__('Could not verify Stripe connection'));
                Swal.fire({
                    icon: 'error',
                    title: @json(__('Verification failed')),
                    text: message,
                });
            },
            complete: function () {
                btn.prop('disabled', false);
            },
        });
    });
</script>
@endpush
