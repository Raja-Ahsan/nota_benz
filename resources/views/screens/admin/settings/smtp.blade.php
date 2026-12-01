@extends('layouts.admin.master')
@section('title', __('SMTP configuration'))

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <form method="POST" action="{{ route('settings.smtp.update') }}">
            @csrf
            @method('PUT')

            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h4 class="mb-1">{{ __('SMTP configuration') }}</h4>
                    <p class="text-muted mb-0">{{ __('These values override .env mail settings at runtime and stay editable from the dashboard.') }}</p>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Save SMTP') }}</button>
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
                <div class="card-body">
                    <div class="row custom-input">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_mailer">{{ __('Mail driver') }}</label>
                            <select name="mail_mailer" id="mail_mailer" class="form-select" required>
                                <option value="smtp" @selected(old('mail_mailer', $settings['mail_mailer'] ?? 'smtp') === 'smtp')>SMTP</option>
                                <option value="log" @selected(old('mail_mailer', $settings['mail_mailer'] ?? '') === 'log')>Log</option>
                                <option value="sendmail" @selected(old('mail_mailer', $settings['mail_mailer'] ?? '') === 'sendmail')>Sendmail</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_encryption">{{ __('Encryption') }}</label>
                            @php $enc = old('mail_encryption', $settings['mail_encryption'] ?: 'tls'); @endphp
                            <select name="mail_encryption" id="mail_encryption" class="form-select">
                                <option value="tls" @selected($enc === 'tls')>TLS</option>
                                <option value="ssl" @selected($enc === 'ssl')>SSL</option>
                                <option value="null" @selected($enc === '' || $enc === 'null')>{{ __('None') }}</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_host">{{ __('SMTP host') }}</label>
                            <input
                                type="text"
                                name="mail_host"
                                id="mail_host"
                                class="form-control"
                                value="{{ old('mail_host', $settings['mail_host'] ?? '') }}"
                                placeholder="smtp.gmail.com"
                            >
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_port">{{ __('SMTP port') }}</label>
                            <input
                                type="number"
                                name="mail_port"
                                id="mail_port"
                                class="form-control"
                                value="{{ old('mail_port', $settings['mail_port'] ?? '587') }}"
                                placeholder="587"
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_username">{{ __('SMTP username') }}</label>
                            <input
                                type="text"
                                name="mail_username"
                                id="mail_username"
                                class="form-control"
                                value="{{ old('mail_username', $settings['mail_username'] ?? '') }}"
                                autocomplete="off"
                            >
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_password">{{ __('SMTP password') }}</label>
                            <input
                                type="password"
                                name="mail_password"
                                id="mail_password"
                                class="form-control"
                                value=""
                                placeholder="{{ !empty($settings['mail_password_set']) ? __('Leave blank to keep current') : '' }}"
                                autocomplete="new-password"
                            >
                            @if (!empty($settings['mail_password_set']))
                                <div class="form-text">{{ __('A password is already saved. Enter a new one only to replace it.') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_from_address">{{ __('From email') }}</label>
                            <input
                                type="email"
                                name="mail_from_address"
                                id="mail_from_address"
                                class="form-control"
                                value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}"
                            >
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mail_from_name">{{ __('From name') }}</label>
                            <input
                                type="text"
                                name="mail_from_name"
                                id="mail_from_name"
                                class="form-control"
                                value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">{{ __('Save SMTP') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
