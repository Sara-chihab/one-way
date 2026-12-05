<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Station\Services\NetworkStatsService;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    /** Page Admin/Overview : vue nationale (CA, KPIs, flux entre villes). */
    public function index(NetworkStatsService $stats): Response
    {
        return Inertia::render('Admin/Overview', $stats->overview());
    }
}
