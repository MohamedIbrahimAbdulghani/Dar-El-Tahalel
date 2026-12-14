<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Repositories\SettingRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manages laboratory key-value settings.
 */
class SettingController extends Controller
{
    /**
     * Inject the setting repository.
     */
    public function __construct(
        private readonly SettingRepository $settings,
    ) {}

    /**
     * Display all laboratory settings.
     */
    public function index(): View
    {
        return view('dashboard.settings.index', [
            'settings' => $this->settings->paginate(),
        ]);
    }

    /**
     * Show the form for creating a new setting.
     */
    public function create(): View
    {
        return view('dashboard.settings.create');
    }

    /**
     * Store a newly created setting.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', 'unique:settings,key'],
            'value' => ['nullable', 'string'],
        ]);

        $this->settings->create($validated);

        return redirect()->route('settings.index')->with('success', 'Setting created successfully.');
    }

    /**
     * Display the specified setting.
     */
    public function show(Setting $setting): View
    {
        return view('dashboard.settings.show', [
            'setting' => $setting,
        ]);
    }

    /**
     * Show the form for editing the specified setting.
     */
    public function edit(Setting $setting): View
    {
        return view('dashboard.settings.edit', [
            'setting' => $setting,
        ]);
    }

    /**
     * Update the specified setting.
     */
    public function update(Request $request, Setting $setting): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', Rule::unique('settings', 'key')->ignore($setting->id)],
            'value' => ['nullable', 'string'],
        ]);

        $this->settings->update($setting, $validated);

        return redirect()->route('settings.index')->with('success', 'Setting updated successfully.');
    }

    /**
     * Delete the specified setting.
     */
    public function destroy(Setting $setting): RedirectResponse
    {
        $this->settings->delete($setting);

        return redirect()->route('settings.index')->with('success', 'Setting deleted successfully.');
    }
}
