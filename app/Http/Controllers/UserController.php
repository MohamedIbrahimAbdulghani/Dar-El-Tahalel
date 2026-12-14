<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages laboratory user accounts and roles.
 */
class UserController extends Controller
{
    /**
     * Inject the user repository.
     */
    public function __construct(
        private readonly UserRepository $users,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of users.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $role = $request->string('role')->toString();
            $status = $request->string('status')->toString();

            $query = $this->users->queryForDataTable(
                role: $role !== '' ? $role : null,
                status: $status !== '' ? $status : null,
            );

            $currentUserId = $request->user()?->id;

            return DataTables::eloquent($query)
                ->filter(function ($query) use ($request): void {
                    $search = trim((string) data_get($request->input('search'), 'value', ''));
                    if ($search === '') {
                        return;
                    }

                    $query->where(function ($subQuery) use ($search): void {
                        $subQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                }, true)
                ->addColumn('role_value', fn (User $user): string => $user->roles->first()?->name ?? UserRole::Staff->value)
                ->addColumn('role_label', function (User $user): string {
                    $roleName = $user->roles->first()?->name ?? UserRole::Staff->value;

                    return __('ui.users.roles.' . $roleName);
                })
                ->editColumn('created_at', fn (User $user): string => $user->created_at?->format('Y-m-d') ?? '—')
                ->addColumn('is_self', fn (User $user): bool => $user->id === $currentUserId)
                ->addColumn('show_url', fn (User $user): string => route('users.show', $user))
                ->addColumn('edit_url', fn (User $user): string => route('users.edit', $user))
                ->addColumn('toggle_url', fn (User $user): string => route('users.toggle-active', $user))
                ->addColumn('destroy_url', fn (User $user): string => route('users.destroy', $user))
                ->toJson();
        }

        return view('dashboard.users.index', [
            'roles' => [UserRole::Accountant, UserRole::Staff],
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('dashboard.users.create', [
            'roles' => [UserRole::Accountant, UserRole::Staff],
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = UserRole::from($validated['role']);
        unset($validated['role']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->users->create($validated, $role);

        return redirect()
            ->route('users.index')
            ->with('success', __('ui.users.created_success'));
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        return view('dashboard.users.show', [
            'user' => $this->users->findById($user->id) ?? $user->load('roles'),
        ]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $roles = $user->hasRole(UserRole::Owner->value)
            ? UserRole::cases()
            : [UserRole::Accountant, UserRole::Staff];

        return view('dashboard.users.edit', [
            'user' => $user->load('roles'),
            'roles' => $roles,
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $role = UserRole::from($validated['role']);
        unset($validated['role']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $isActive = $request->has('is_active') ? $request->boolean('is_active') : $user->is_active;

        if ($user->id === $request->user()?->id && ! $isActive) {
            return back()
                ->withErrors(['is_active' => __('ui.users.cannot_deactivate_self')])
                ->withInput();
        }

        $validated['is_active'] = $isActive;

        $this->users->update($user, $validated, $role);

        return redirect()
            ->route('users.index')
            ->with('success', __('ui.users.updated_success'));
    }

    /**
     * Toggle the active status of a staff account.
     */
    public function toggleActive(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($user->id === $request->user()?->id) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => __('ui.users.cannot_deactivate_self'),
                ], 422);
            }

            return back()->with('error', __('ui.users.cannot_deactivate_self'));
        }

        $updated = $this->users->update($user, [
            'is_active' => ! $user->is_active,
        ]);

        $message = $updated->is_active
            ? __('ui.users.activated_success')
            : __('ui.users.deactivated_success');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => $message,
                'is_active' => $updated->is_active,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Reset the password of a staff account.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => __('ui.users.validation.password_required'),
            'password.min' => __('ui.users.validation.password_min'),
            'password.confirmed' => __('ui.users.validation.password_confirmed'),
        ]);

        $this->users->update($user, [
            'password' => $validated['password'],
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.users.password_reset_success'),
            ]);
        }

        return back()->with('success', __('ui.users.password_reset_success'));
    }

    /**
     * Soft-delete the specified user.
     */
    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($user->id === $request->user()?->id) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => __('ui.users.cannot_delete_self'),
                ], 422);
            }

            return back()->with('error', __('ui.users.cannot_delete_self'));
        }

        $this->users->delete($user);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.users.deleted_success'),
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', __('ui.users.deleted_success'));
    }
}
