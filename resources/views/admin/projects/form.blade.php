@csrf

<div class="space-y-4">
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Titel
        </label>
        <input type="text" name="title"
               value="{{ old('title', $project->title ?? '') }}"
               class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Tagline
        </label>
        <input type="text" name="tagline"
               value="{{ old('tagline', $project->tagline ?? '') }}"
               class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Beschrijving
        </label>
        <textarea name="description" rows="4"
                  class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">{{ old('description', $project->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Stack (komma gescheiden)
        </label>
        <input type="text" name="stack"
               value="{{ old('stack', isset($project) && $project->stack ? implode(', ', $project->stack) : '') }}"
               class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                GitHub URL
            </label>
            <input type="url" name="github_url"
                   value="{{ old('github_url', $project->github_url ?? '') }}"
                   class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
        </div>
        <div>
            <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                Live URL
            </label>
            <input type="url" name="live_url"
                   value="{{ old('live_url', $project->live_url ?? '') }}"
                   class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
        </div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                Sortering
            </label>
            <input type="number" name="sort_order" min="0"
                   value="{{ old('sort_order', $project->sort_order ?? 0) }}"
                   class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
        </div>
        <div class="flex items-end gap-2">
            <label class="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                <input type="checkbox" name="is_published" value="1"
                       {{ old('is_published', $project->is_published ?? true) ? 'checked' : '' }}>
                <span>Gepubliceerd</span>
            </label>
        </div>
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.projects.index') }}"
       class="text-xs text-slate-400 hover:text-slate-200">
        Annuleren
    </a>
    <button type="submit"
            class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-950 hover:bg-sky-400">
        Opslaan
    </button>
</div>


