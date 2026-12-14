<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Repositories\DashboardRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Renders the authenticated dashboard home page.
 */
class DashboardController extends Controller
{
    /**
     * Inject the dashboard repository.
     */
    public function __construct(
        private readonly DashboardRepository $dashboard,
    ) {}

    /**
     * Display the dashboard home page.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $data = [];

        if ($user !== null && $user->hasRole(UserRole::Owner->value)) {
            $data['ownerStats'] = $this->dashboard->getOwnerOverview();
        }

        return view('dashboard.index', $data);
    }
}
