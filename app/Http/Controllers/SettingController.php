<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Repositories\SettingRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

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
     * Display a Yajra DataTable or AJAX dataset of laboratory settings.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Setting::query()->orderBy('key');

            return DataTables::eloquent($query)
                ->editColumn('value', fn (Setting $s): string => $s->value ?? '—')
                ->editColumn('updated_at', fn (Setting $s): string => $s->updated_at?->format('Y-m-d H:i') ?? '—')
                ->addColumn('show_url', fn (Setting $s): string => route('settings.show', $s))
                ->addColumn('edit_url', fn (Setting $s): string => route('settings.edit', $s))
                ->addColumn('destroy_url', fn (Setting $s): string => route('settings.destroy', $s))
                ->toJson();
        }

        return view('dashboard.settings.index');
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

        return redirect()->route('settings.index')->with('success', __('ui.settings.created_success'));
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

        return redirect()->route('settings.index')->with('success', __('ui.settings.updated_success'));
    }

    /**
     * Delete the specified setting.
     */
    public function destroy(Request $request, Setting $setting): RedirectResponse|JsonResponse
    {
        $this->settings->delete($setting);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.settings.deleted_success'),
            ]);
        }

        return redirect()->route('settings.index')->with('success', __('ui.settings.deleted_success'));
    }
}
