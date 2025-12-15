<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimelineItem;
use Illuminate\Http\Request;

class TimelineItemController extends Controller
{
    public function index()
    {
        $items = TimelineItem::orderBy('sort_order')->orderBy('created_at', 'asc')->get();

        return view('admin.timeline.index', compact('items'));
    }

    public function create()
    {
        return view('admin.timeline.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'period' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        TimelineItem::create($data);

        return redirect()->route('admin.timeline.index');
    }

    public function edit(TimelineItem $timelineItem)
    {
        return view('admin.timeline.edit', ['item' => $timelineItem]);
    }

    public function update(Request $request, TimelineItem $timelineItem)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'period' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $timelineItem->update($data);

        return redirect()->route('admin.timeline.index');
    }

    public function destroy(TimelineItem $timelineItem)
    {
        $timelineItem->delete();

        return redirect()->route('admin.timeline.index');
    }
}


