<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TimelineItem;

class HomeController extends Controller
{
    public function __invoke()
    {
        $projects = Project::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        $timelineItems = TimelineItem::orderBy('sort_order')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('home', [
            'projects' => $projects,
            'timelineItems' => $timelineItems,
        ]);
    }
}


