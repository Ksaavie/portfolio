@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-slate-950 text-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold tracking-[0.3em] text-slate-500 uppercase">Admin</p>
                    <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-50">
                        @yield('admin-title', 'Dashboard')
                    </h1>
                </div>
                <nav class="flex flex-wrap items-center gap-3 text-xs font-medium uppercase tracking-[0.16em]">
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded-full border px-3 py-1.5 {{ request()->routeIs('admin.dashboard') ? 'border-sky-400/80 bg-sky-500/10 text-sky-100' : 'border-slate-700 text-slate-300 hover:border-slate-500' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.projects.index') }}"
                       class="rounded-full border px-3 py-1.5 {{ request()->routeIs('admin.projects.*') ? 'border-sky-400/80 bg-sky-500/10 text-sky-100' : 'border-slate-700 text-slate-300 hover:border-slate-500' }}">
                        Projecten
                    </a>
                    <a href="{{ route('admin.timeline.index') }}"
                       class="rounded-full border px-3 py-1.5 {{ request()->routeIs('admin.timeline.*') ? 'border-sky-400/80 bg-sky-500/10 text-sky-100' : 'border-slate-700 text-slate-300 hover:border-slate-500' }}">
                        Timeline
                    </a>
                    <a href="{{ url('/') }}"
                       class="rounded-full border border-slate-700 px-3 py-1.5 text-slate-300 hover:border-slate-500">
                        ← Terug naar site
                    </a>
                </nav>
            </header>

            <section>
                @yield('admin-content')
            </section>
        </div>
    </div>
@endsection


