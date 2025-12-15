<section id="home" class="relative flex min-h-[80vh] items-center justify-center px-6 py-24 sm:px-10 lg:px-24">
    <div class="max-w-5xl w-full grid gap-12 lg:grid-cols-[1.6fr,1fr] items-center">
        <div class="space-y-6">
            <p class="text-sm tracking-[0.35em] uppercase text-slate-400">Portfolio</p>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tight">
                <span class="block text-slate-200">Hi, ik ben</span>
                <span class="mt-1 inline-block bg-gradient-to-r from-sky-400 via-cyan-300 to-emerald-400 bg-clip-text text-transparent">
                    Xavi
                </span>
            </h1>
            <p class="max-w-xl text-base sm:text-lg text-slate-300/80 leading-relaxed">
                Developer met een focus op slank design, micro-animaties en doordachte UX. Dit is een
                lokaal Laravel-project waar ik experimenteer met Blade, Tailwind, Alpine en admin-functionaliteit.
            </p>

            @include('components.social-links')

            <div class="flex flex-wrap items-center gap-4 pt-4">
                <a href="#projects"
                   class="inline-flex items-center gap-2 rounded-full border border-sky-400/60 bg-sky-400/10 px-5 py-2.5 text-sm font-medium text-sky-100 shadow-[0_0_0_1px_rgba(56,189,248,0.4)] transition hover:-translate-y-0.5 hover:border-sky-300 hover:bg-sky-400/15">
                    Bekijk projecten
                    <span class="text-lg">↗</span>
                </a>
                <a href="#contact"
                   class="text-sm font-medium text-slate-300 underline-offset-4 hover:text-slate-100 hover:underline">
                    Contact opnemen
                </a>
            </div>
        </div>

        <div class="relative mx-auto h-52 w-52 sm:h-64 sm:w-64 lg:h-72 lg:w-72">
            <div
                class="absolute inset-0 animate-pulse rounded-[2.5rem] bg-gradient-to-br from-sky-500/30 via-cyan-400/10 to-emerald-500/25 blur-2xl">
            </div>
            <div
                class="relative h-full w-full rounded-[2.5rem] border border-slate-800/80 bg-gradient-to-b from-slate-900/80 to-slate-950/90 p-[1px] shadow-[0_18px_45px_rgba(15,23,42,0.9)]">
                <div class="flex h-full w-full flex-col justify-between rounded-[2.3rem] bg-slate-950/80 p-6">
                    <div class="flex items-center justify-between text-xs text-slate-400">
                        <span>Local Dev</span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2 py-0.5 text-[10px] text-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            online
                        </span>
                    </div>
                    <div class="space-y-2">
                        <p class="text-[11px] uppercase tracking-[0.18em] text-slate-500">Stack</p>
                        <p class="text-sm text-slate-200">
                            Laravel · Blade · Tailwind · Alpine.js
                        </p>
                    </div>
                    <div class="space-y-3">
                        <p class="text-[11px] uppercase tracking-[0.18em] text-slate-500">Focus</p>
                        <p class="text-[13px] leading-relaxed text-slate-300">
                            Minimalistisch design, soepele animaties en kleine details die het verschil maken.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


