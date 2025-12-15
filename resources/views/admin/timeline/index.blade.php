@extends('admin.layout')

@section('admin-title', 'Timeline')

@section('admin-content')
    <div class="mb-5 flex items-center justify-between gap-3">
        <h2 class="text-sm font-semibold tracking-tight text-slate-50">
            Timeline items
        </h2>
        <a href="{{ route('admin.timeline.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-950 hover:bg-sky-400">
            Nieuw item
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/70">
        <table class="min-w-full text-sm text-slate-200">
            <thead class="bg-slate-900/80 text-xs uppercase tracking-[0.16em] text-slate-400">
                <tr>
                    <th class="px-4 py-3 text-left">Label</th>
                    <th class="px-4 py-3 text-left">Titel</th>
                    <th class="px-4 py-3 text-left">Periode</th>
                    <th class="px-4 py-3 text-left">Sort</th>
                    <th class="px-4 py-3 text-right">Acties</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="border-t border-slate-800/80">
                        <td class="px-4 py-3">{{ $item->label }}</td>
                        <td class="px-4 py-3 text-slate-200">{{ $item->title }}</td>
                        <td class="px-4 py-3 text-slate-400">{{ $item->period }}</td>
                        <td class="px-4 py-3 text-slate-400">{{ $item->sort_order }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.timeline.edit', $item) }}"
                               class="text-xs text-sky-300 hover:text-sky-100">
                                Bewerken
                            </a>
                            <form action="{{ route('admin.timeline.destroy', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-xs text-rose-300 hover:text-rose-100"
                                        onclick="return confirm('Item verwijderen?')">
                                    Verwijderen
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-400">
                            Nog geen timeline items toegevoegd.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection


