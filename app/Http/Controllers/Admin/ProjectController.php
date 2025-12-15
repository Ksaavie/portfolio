<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->orderBy('created_at', 'desc')->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'stack' => ['nullable', 'string'],
            'github_url' => ['nullable', 'url'],
            'live_url' => ['nullable', 'url'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['stack'] = $this->stringToStackArray($data['stack'] ?? '');
        $data['is_published'] = $request->boolean('is_published');

        Project::create($data);

        return redirect()->route('admin.projects.index');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'stack' => ['nullable', 'string'],
            'github_url' => ['nullable', 'url'],
            'live_url' => ['nullable', 'url'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['stack'] = $this->stringToStackArray($data['stack'] ?? '');
        $data['is_published'] = $request->boolean('is_published');

        $project->update($data);

        return redirect()->route('admin.projects.index');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index');
    }

    protected function stringToStackArray(string $stack): array
    {
        return collect(preg_split('/[,;]/', $stack))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}


