<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use DateTimeZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const CURRENCIES = [
        'USD' => 'US Dollar',
        'KHR' => 'Cambodian Riel',
        'THB' => 'Thai Baht',
        'SGD' => 'Singapore Dollar',
        'JPY' => 'Japanese Yen',
        'EUR' => 'Euro',
        'GBP' => 'Pound Sterling',
        'AUD' => 'Australian Dollar',
        'CAD' => 'Canadian Dollar',
        'INR' => 'Indian Rupee',
    ];

    private const DEFAULT_NOTIFICATION_PREFERENCES = [
        'order_updates' => true,
        'low_stock_alerts' => true,
        'security_alerts' => true,
    ];

    public function index(Request $request): View
    {
        return view('admin.settings.index', [
            'storeSettings' => StoreSetting::query()->firstOrCreate(
                ['id' => 1],
                [
                    'store_name' => 'E-Store',
                    'currency' => 'USD',
                    'timezone' => 'Asia/Phnom_Penh',
                ]
            ),
            'notificationPreferences' => array_replace(
                self::DEFAULT_NOTIFICATION_PREFERENCES,
                $request->user()->notification_preferences ?? []
            ),
            'currencies' => self::CURRENCIES,
            'timeZones' => DateTimeZone::listIdentifiers(),
        ]);
    }

    public function updateStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'currency' => ['required', Rule::in(array_keys(self::CURRENCIES))],
            'timezone' => ['required', Rule::in(DateTimeZone::listIdentifiers())],
        ]);

        $settings = StoreSetting::query()->firstOrCreate(['id' => 1]);
        $settings->fill($validated)->save();

        return redirect()->route('settings.index')->with('success', 'Store settings saved successfully.');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $request->validate([
            'order_updates' => ['sometimes', 'boolean'],
            'low_stock_alerts' => ['sometimes', 'boolean'],
            'security_alerts' => ['sometimes', 'boolean'],
        ]);

        $request->user()->notification_preferences = [
            'order_updates' => $request->boolean('order_updates'),
            'low_stock_alerts' => $request->boolean('low_stock_alerts'),
            'security_alerts' => $request->boolean('security_alerts'),
        ];
        $request->user()->save();

        return redirect()->route('settings.index')->with('success', 'Notification settings saved successfully.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
        ]);

        $user->fill($validated)->save();

        return redirect()->route('settings.index')->with('success', 'Profile settings saved successfully.');
    }

    public function updateSecurity(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', Password::min(8), 'confirmed', 'different:current_password'],
        ]);

        $request->user()->forceFill([
            'password' => $validated['new_password'],
            'remember_token' => Str::random(60),
        ])->save();
        $request->session()->regenerate();

        return redirect()->route('settings.index')->with('success', 'Password updated successfully.');
    }
}
