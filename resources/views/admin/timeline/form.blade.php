@csrf

<div class="space-y-4">
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Label (bijv. Start, UI & UX, Nu)
        </label>
        <input type="text" name="label"
               value="{{ old('label', $item->label ?? '') }}"
               class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Titel
        </label>
        <input type="text" name="title"
               value="{{ old('title', $item->title ?? '') }}"
               class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Periode
        </label>
        <input type="text" name="period"
               value="{{ old('period', $item->period ?? '') }}"
               class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Beschrijving
        </label>
        <textarea name="description" rows="4"
                  class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">{{ old('description', $item->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
            Sortering
        </label>
        <input type="number" name="sort_order" min="0"
               value="{{ old('sort_order', $item->sort_order ?? 0) }}"
               class="mt-1 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100">
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.timeline.index') }}"
       class="text-xs text-slate-400 hover:text-slate-200">
        Annuleren
    </a>
    <button type="submit"
            class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-950 hover:bg-sky-400">
        Opslaan
    </button>
</div>


