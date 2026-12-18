@extends('layouts.admin')

@section('page-title', 'Settings')

@push('styles')
    <style>{!! file_get_contents(resource_path('views/admin/settings/styles.css')) !!}</style>
@endpush

@section('content')
    <section class="admin-page-heading settings-heading" aria-labelledby="settings-title">
        <div>
            <div class="admin-eyebrow">Store management</div>
            <h1 id="settings-title">Settings</h1>
            <p>Configure your store, account, and notification preferences.</p>
        </div>
    </section>

    @if (session('success'))
        <p class="settings-feedback settings-feedback-success" role="status">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div class="settings-feedback settings-feedback-error" role="alert">
            <strong>Please review the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="settings-grid">
        <section class="settings-card" aria-labelledby="store-information-title">
            <header class="settings-card-header">
                <div>
                    <h2 id="store-information-title">Store Information</h2>
                    <p>Store name and contact details.</p>
                </div>
            </header>
            <form method="POST" action="{{ route('settings.store.update') }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="currency" value="{{ old('currency', $storeSettings->currency) }}">
                <input type="hidden" name="timezone" value="{{ old('timezone', $storeSettings->timezone) }}">
                <div class="settings-fields">
                    <label class="settings-field">
                        <span>Store name</span>
                        <input name="store_name" type="text" value="{{ old('store_name', $storeSettings->store_name) }}"
                            maxlength="150" autocomplete="organization" required>
                    </label>
                    <label class="settings-field">
                        <span>Contact email</span>
                        <input name="contact_email" type="email"
                            value="{{ old('contact_email', $storeSettings->contact_email) }}"
                            maxlength="255" autocomplete="email">
                    </label>
                    <label class="settings-field">
                        <span>Contact phone</span>
                        <input name="contact_phone" type="tel"
                            value="{{ old('contact_phone', $storeSettings->contact_phone) }}"
                            maxlength="50" autocomplete="tel">
                    </label>
                    <label class="settings-field">
                        <span>Store address</span>
                        <textarea name="address" rows="3" maxlength="1000"
                            autocomplete="street-address">{{ old('address', $storeSettings->address) }}</textarea>
                    </label>
                </div>
                <button class="settings-submit" type="submit">Save store information</button>
            </form>
        </section>

        <section class="settings-card" aria-labelledby="general-settings-title">
            <header class="settings-card-header">
                <div>
                    <h2 id="general-settings-title">General Settings</h2>
                    <p>Choose the currency and time zone used by your store.</p>
                </div>
            </header>
            <form method="POST" action="{{ route('settings.store.update') }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="store_name" value="{{ old('store_name', $storeSettings->store_name) }}">
                <input type="hidden" name="contact_email" value="{{ old('contact_email', $storeSettings->contact_email) }}">
                <input type="hidden" name="contact_phone" value="{{ old('contact_phone', $storeSettings->contact_phone) }}">
                <input type="hidden" name="address" value="{{ old('address', $storeSettings->address) }}">
                <div class="settings-fields">
                    <label class="settings-field">
                        <span>Currency</span>
                        <select name="currency" required>
                            @foreach ($currencies as $code => $currency)
                                <option value="{{ $code }}" @selected(old('currency', $storeSettings->currency) === $code)>
                                    {{ $code }} — {{ $currency }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label class="settings-field">
                        <span>Time zone</span>
                        <input name="timezone" type="text" list="settings-time-zones"
                            value="{{ old('timezone', $storeSettings->timezone) }}"
                            placeholder="Asia/Phnom_Penh" autocomplete="off" required>
                        <datalist id="settings-time-zones">
                            @foreach ($timeZones as $timeZone)
                                <option value="{{ $timeZone }}">
                            @endforeach
                        </datalist>
                    </label>
                </div>
                <p class="settings-help">Time zone must match an available IANA time zone.</p>
                <button class="settings-submit" type="submit">Save general settings</button>
            </form>
        </section>

        <section class="settings-card" aria-labelledby="notification-settings-title">
            <header class="settings-card-header">
                <div>
                    <h2 id="notification-settings-title">Notification Settings</h2>
                    <p>Choose which email alerts this admin account receives.</p>
                </div>
            </header>
            <form method="POST" action="{{ route('settings.notifications.update') }}">
                @csrf
                @method('PATCH')
                <div class="settings-options">
                    <label class="settings-option">
                        <input type="checkbox" name="order_updates" value="1"
                            @checked(old('order_updates', $notificationPreferences['order_updates']))>
                        <span>
                            <strong>Order updates</strong>
                            <small>Receive email alerts about new orders.</small>
                        </span>
                    </label>
                    <label class="settings-option">
                        <input type="checkbox" name="low_stock_alerts" value="1"
                            @checked(old('low_stock_alerts', $notificationPreferences['low_stock_alerts']))>
                        <span>
                            <strong>Low-stock alerts</strong>
                            <small>Receive email alerts when products reach their minimum stock.</small>
                        </span>
                    </label>
                    <label class="settings-option">
                        <input type="checkbox" name="security_alerts" value="1"
                            @checked(old('security_alerts', $notificationPreferences['security_alerts']))>
                        <span>
                            <strong>Security alerts</strong>
                            <small>Receive email alerts about important account security events.</small>
                        </span>
                    </label>
                </div>
                <button class="settings-submit" type="submit">Save notification settings</button>
            </form>
        </section>

        <section class="settings-card" aria-labelledby="profile-settings-title">
            <header class="settings-card-header">
                <div>
                    <h2 id="profile-settings-title">Profile Settings</h2>
                    <p>Update the name and email address associated with your admin account.</p>
                </div>
            </header>
            <form method="POST" action="{{ route('settings.profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="settings-fields">
                    <label class="settings-field">
                        <span>Full name</span>
                        <input name="name" type="text" value="{{ old('name', auth()->user()->name) }}"
                            maxlength="255" autocomplete="name" required>
                    </label>
                    <label class="settings-field">
                        <span>Email address</span>
                        <input name="email" type="email" value="{{ old('email', auth()->user()->email) }}"
                            maxlength="255" autocomplete="email" required>
                    </label>
                </div>
                <button class="settings-submit" type="submit">Save profile settings</button>
            </form>
        </section>

        <section class="settings-card settings-card-security" aria-labelledby="security-settings-title">
            <header class="settings-card-header">
                <div>
                    <h2 id="security-settings-title">Security Settings</h2>
                    <p>Change your password to keep your account secure.</p>
                </div>
            </header>
            <form method="POST" action="{{ route('settings.security.update') }}">
                @csrf
                @method('PATCH')
                <div class="settings-fields">
                    <label class="settings-field">
                        <span>Current password</span>
                        <input name="current_password" type="password" autocomplete="current-password" required>
                    </label>
                    <label class="settings-field">
                        <span>New password</span>
                        <input name="new_password" type="password" autocomplete="new-password" minlength="8" required>
                    </label>
                    <label class="settings-field">
                        <span>Confirm new password</span>
                        <input name="new_password_confirmation" type="password" autocomplete="new-password"
                            minlength="8" required>
                    </label>
                </div>
                <p class="settings-help">Use at least 8 characters and confirm your current password.</p>
                <button class="settings-submit" type="submit">Save new password</button>
            </form>
        </section>
    </div>
@endsection
