<div
    x-data="{ open: false }"
    class="fixed inset-x-0 top-0 z-40 px-4 pt-4 sm:px-8"
>
    <div class="mx-auto flex max-w-5xl items-center justify-between rounded-full border border-slate-800/80 bg-slate-950/80 px-4 py-2.5 shadow-[0_18px_60px_rgba(15,23,42,0.9)] backdrop-blur-xl">
        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            <span>Local portfolio</span>
        </div>

        <button
            type="button"
            @click="open = ! open"
            class="relative flex items-center gap-2 rounded-full border border-slate-700/80 bg-slate-900/60 px-3 py-1.5 text-xs font-medium text-slate-200 transition hover:border-sky-400/80 hover:text-sky-100"
        >
            <span>Menu</span>
            <span class="relative flex h-5 w-5 items-center justify-center">
                <span
                    class="absolute h-px w-3.5 bg-slate-300 transition"
                    :class="open ? 'rotate-45' : '-translate-y-1'"
                ></span>
                <span
                    class="absolute h-px w-3.5 bg-slate-300 transition"
                    :class="open ? '-rotate-45' : 'translate-y-1'"
                ></span>
            </span>
        </button>
    </div>

    <div
        x-show="open"
        x-transition.opacity.duration.250ms
        class="fixed inset-0 z-30 bg-slate-950/80 backdrop-blur-2xl"
        @click="open = false"
    ></div>

    <div
        x-show="open"
        x-transition.origin.top.duration.300ms
        class="fixed inset-x-4 top-[4.5rem] z-40 mx-auto max-w-5xl glass-card p-6"
    >
        <div class="mb-4 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                Navigatie
            </p>
            <button
                type="button"
                @click="open = false"
                class="text-xs text-slate-400 hover:text-slate-100"
            >
                Sluiten
            </button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3 text-sm">
            <a href="#home" @click="open = false"
               class="rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3 hover:border-sky-400/80 hover:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Intro</p>
                <p class="mt-1 text-slate-100">Hero & about</p>
            </a>
            <a href="#projects" @click="open = false"
               class="rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3 hover:border-sky-400/80 hover:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Projecten</p>
                <p class="mt-1 text-slate-100">Zoeken & details</p>
            </a>
            <a href="#timeline" @click="open = false"
               class="rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3 hover:border-sky-400/80 hover:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Timeline</p>
                <p class="mt-1 text-slate-100">Overzicht</p>
            </a>
            <a href="#contact" @click="open = false"
               class="rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3 hover:border-sky-400/80 hover:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Contact</p>
                <p class="mt-1 text-slate-100">Stuur een bericht</p>
            </a>
            <a href="{{ route('login') }}"
               class="rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3 hover:border-sky-400/80 hover:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <p class="mt-1 text-slate-100">Inloggen</p>
            </a>
        </div>
    </div>
</div>


