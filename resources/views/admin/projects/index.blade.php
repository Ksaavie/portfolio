@extends('admin.layout')

@section('admin-title', 'Projecten')

@section('admin-content')
    <div class="mb-5 flex items-center justify-between gap-3">
        <h2 class="text-sm font-semibold tracking-tight text-slate-50">
            Projecten
        </h2>
        <a href="{{ route('admin.projects.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-950 hover:bg-sky-400">
            Nieuw project
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/70">
        <table class="min-w-full text-sm text-slate-200">
            <thead class="bg-slate-900/80 text-xs uppercase tracking-[0.16em] text-slate-400">
                <tr>
                    <th class="px-4 py-3 text-left">Titel</th>
                    <th class="px-4 py-3 text-left">Tagline</th>
                    <th class="px-4 py-3 text-left">Sort</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Acties</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr class="border-t border-slate-800/80">
                        <td class="px-4 py-3">{{ $project->title }}</td>
                        <td class="px-4 py-3 text-slate-400">{{ $project->tagline }}</td>
                        <td class="px-4 py-3 text-slate-400">{{ $project->sort_order }}</td>
                        <td class="px-4 py-3 text-slate-400">
                            {{ $project->is_published ? 'Gepubliceerd' : 'Verborgen' }}
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.projects.edit', $project) }}"
                               class="text-xs text-sky-300 hover:text-sky-100">
                                Bewerken
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-xs text-rose-300 hover:text-rose-100"
                                        onclick="return confirm('Project verwijderen?')">
                                    Verwijderen
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-400">
                            Nog geen projecten toegevoegd.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection


