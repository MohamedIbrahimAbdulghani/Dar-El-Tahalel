<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Repositories\CampaignRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages bulk customer message campaigns.
 */
class CampaignController extends Controller
{
    /**
     * Inject the campaign repository.
     */
    public function __construct(
        private readonly CampaignRepository $campaigns,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of campaigns.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $status = $request->string('status')->toString();

            $query = Campaign::query()
                ->with('creator')
                ->when($status !== '', fn ($q) => $q->where('status', $status))
                ->latest();

            return DataTables::eloquent($query)
                ->addColumn('status_value', fn (Campaign $c): string => $c->status?->value ?? 'draft')
                ->addColumn('status_label', fn (Campaign $c): string => __('ui.campaigns.statuses.' . ($c->status?->value ?? 'draft')))
                ->addColumn('creator_name', fn (Campaign $c): string => $c->creator?->name ?? '—')
                ->editColumn('created_at', fn (Campaign $c): string => $c->created_at?->format('Y-m-d') ?? '—')
                ->addColumn('show_url', fn (Campaign $c): string => route('campaigns.show', $c))
                ->addColumn('edit_url', fn (Campaign $c): string => route('campaigns.edit', $c))
                ->addColumn('destroy_url', fn (Campaign $c): string => route('campaigns.destroy', $c))
                ->toJson();
        }

        return view('dashboard.campaigns.index', [
            'statuses' => CampaignStatus::cases(),
        ]);
    }

    /**
     * Show the form for creating a new campaign.
     */
    public function create(): View
    {
        return view('dashboard.campaigns.create', [
            'statuses' => CampaignStatus::cases(),
        ]);
    }

    /**
     * Store a newly created campaign.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'audience_type' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::enum(CampaignStatus::class)],
            'recipients_count' => ['nullable', 'integer', 'min:0'],
            'sent_count' => ['nullable', 'integer', 'min:0'],
            'failed_count' => ['nullable', 'integer', 'min:0'],
            'sent_at' => ['nullable', 'date'],
        ]);

        $validated['created_by'] = (string) Auth::id();
        $validated['recipients_count'] = $validated['recipients_count'] ?? 0;
        $validated['sent_count'] = $validated['sent_count'] ?? 0;
        $validated['failed_count'] = $validated['failed_count'] ?? 0;

        $this->campaigns->create($validated);

        return redirect()->route('campaigns.index')->with('success', __('ui.campaigns.created_success'));
    }

    /**
     * Display the specified campaign.
     */
    public function show(Campaign $campaign): View
    {
        return view('dashboard.campaigns.show', [
            'campaign' => $this->campaigns->findById($campaign->id) ?? $campaign->load('creator'),
        ]);
    }

    /**
     * Show the form for editing the specified campaign.
     */
    public function edit(Campaign $campaign): View
    {
        return view('dashboard.campaigns.edit', [
            'campaign' => $campaign,
            'statuses' => CampaignStatus::cases(),
        ]);
    }

    /**
     * Update the specified campaign.
     */
    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'audience_type' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::enum(CampaignStatus::class)],
            'recipients_count' => ['nullable', 'integer', 'min:0'],
            'sent_count' => ['nullable', 'integer', 'min:0'],
            'failed_count' => ['nullable', 'integer', 'min:0'],
            'sent_at' => ['nullable', 'date'],
        ]);

        $this->campaigns->update($campaign, $validated);

        return redirect()->route('campaigns.index')->with('success', __('ui.campaigns.updated_success'));
    }

    /**
     * Delete the specified campaign.
     */
    public function destroy(Request $request, Campaign $campaign): RedirectResponse|JsonResponse
    {
        $this->campaigns->delete($campaign);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.campaigns.deleted_success'),
            ]);
        }

        return redirect()->route('campaigns.index')->with('success', __('ui.campaigns.deleted_success'));
    }
}
