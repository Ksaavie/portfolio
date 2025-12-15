@extends('admin.layout')

@section('admin-title', 'Overzicht')

@section('admin-content')
    <div class="grid gap-6 md:grid-cols-4">
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Bezoeken totaal</p>
            <p class="mt-3 text-3xl font-semibold text-slate-50">{{ $totalVisits }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Bezoeken vandaag</p>
            <p class="mt-3 text-3xl font-semibold text-slate-50">{{ $visitsToday }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Projecten</p>
            <p class="mt-3 text-3xl font-semibold text-slate-50">{{ $projectsCount }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Timeline items</p>
            <p class="mt-3 text-3xl font-semibold text-slate-50">{{ $timelineCount }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-2xl border border-slate-800 bg-slate-900/70 p-4">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-sm font-semibold tracking-tight text-slate-50">
                Meest bekeken projecten
            </h2>
        </div>

        @if ($topProjects->isEmpty())
            <p class="text-sm text-slate-400">
                Nog geen bezoeken geregistreerd.
            </p>
        @else
            <div class="space-y-2">
                @foreach ($topProjects as $row)
                    <div class="flex items-center justify-between rounded-xl border border-slate-800 bg-slate-900 px-3 py-2 text-sm">
                        <span class="text-slate-200">
                            {{ optional($row->project)->title ?? 'Onbekend project' }}
                        </span>
                        <span class="text-xs text-slate-400">
                            {{ $row->visits_count }} bezoeken
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection


