<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Repositories\CampaignRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
     * Display a paginated list of campaigns.
     */
    public function index(): View
    {
        return view('dashboard.campaigns.index', [
            'campaigns' => $this->campaigns->paginate(),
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

        return redirect()->route('campaigns.index')->with('success', 'Campaign created successfully.');
    }

    /**
     * Display the specified campaign.
     */
    public function show(Campaign $campaign): View
    {
        return view('dashboard.campaigns.show', [
            'campaign' => $this->campaigns->findById($campaign->id) ?? $campaign,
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

        return redirect()->route('campaigns.index')->with('success', 'Campaign updated successfully.');
    }

    /**
     * Delete the specified campaign.
     */
    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->campaigns->delete($campaign);

        return redirect()->route('campaigns.index')->with('success', 'Campaign deleted successfully.');
    }
}
