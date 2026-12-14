<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
     * Display a paginated list of users.
     */
    public function index(): View
    {
        return view('dashboard.users.index', [
            'users' => $this->users->paginate(),
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('dashboard.users.create', [
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $role = UserRole::from($validated['role']);
        unset($validated['role']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->users->create($validated, $role);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        return view('dashboard.users.show', [
            'user' => $this->users->findById($user->id) ?? $user,
        ]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        return view('dashboard.users.edit', [
            'user' => $user->load('roles'),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30', Rule::unique('users', 'phone')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $role = UserRole::from($validated['role']);
        unset($validated['role']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $this->users->update($user, $validated, $role);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Soft-delete the specified user.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->users->delete($user);

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
