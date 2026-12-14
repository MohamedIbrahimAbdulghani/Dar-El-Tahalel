<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Repositories\ContactMessageRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages contact messages submitted from the website.
 */
class ContactMessageController extends Controller
{
    /**
     * Inject the contact message repository.
     */
    public function __construct(
        private readonly ContactMessageRepository $contactMessages,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of contact messages.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = ContactMessage::query()
                ->select(['id', 'name', 'phone', 'email', 'message', 'is_read', 'created_at'])
                ->latest();

            return DataTables::eloquent($query)
                ->editColumn('email', fn (ContactMessage $message): string => $message->email ?? '—')
                ->editColumn('created_at', fn (ContactMessage $message): string => $message->created_at?->format('Y-m-d H:i') ?? '—')
                ->addColumn('show_url', fn (ContactMessage $message): string => route('contact-messages.show', $message))
                ->addColumn('update_url', fn (ContactMessage $message): string => route('contact-messages.update', $message))
                ->addColumn('destroy_url', fn (ContactMessage $message): string => route('contact-messages.destroy', $message))
                ->toJson();
        }

        return view('dashboard.contact-messages.index');
    }

    /**
     * Store a newly submitted contact message from the website.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $this->contactMessages->create($validated);

        return back()->with('success', 'Message sent successfully.');
    }

    /**
     * Display the specified contact message.
     */
    public function show(ContactMessage $contactMessage): View
    {
        if (! $contactMessage->is_read) {
            $this->contactMessages->update($contactMessage, ['is_read' => true]);
        }

        return view('dashboard.contact-messages.show', [
            'contactMessage' => $contactMessage,
        ]);
    }

    /**
     * Update the read status of a contact message.
     */
    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'is_read' => ['required', 'boolean'],
        ]);

        $this->contactMessages->update($contactMessage, $validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.contact_messages.updated_success'),
                'is_read' => $contactMessage->is_read,
            ]);
        }

        return redirect()->route('contact-messages.index')->with('success', __('ui.contact_messages.updated_success'));
    }

    /**
     * Delete the specified contact message.
     */
    public function destroy(Request $request, ContactMessage $contactMessage): RedirectResponse|JsonResponse
    {
        $this->contactMessages->delete($contactMessage);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.contact_messages.deleted_success'),
            ]);
        }

        return redirect()->route('contact-messages.index')->with('success', __('ui.contact_messages.deleted_success'));
    }
}
