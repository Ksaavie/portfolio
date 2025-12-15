<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\TimelineItem;
use App\Models\Visit;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVisits = Visit::count();
        $visitsToday = Visit::whereDate('visited_at', now()->toDateString())->count();
        $projectsCount = Project::count();
        $timelineCount = TimelineItem::count();

        $topProjects = Visit::selectRaw('project_id, count(*) as visits_count')
            ->whereNotNull('project_id')
            ->groupBy('project_id')
            ->with('project')
            ->orderByDesc('visits_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalVisits',
            'visitsToday',
            'projectsCount',
            'timelineCount',
            'topProjects',
        ));
    }
}


