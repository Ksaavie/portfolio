<section id="projects" class="border-t border-slate-800/80 bg-slate-950 px-6 py-20 sm:px-10 lg:px-24">
    <div
        x-data="{
            query: '',
            selectedId: {{ $projects->first()?->id ?? 'null' }},
            all: {{ $projects->map(fn ($p) => [
                'id' => $p->id,
                'title' => $p->title,
                'tagline' => $p->tagline,
                'description' => $p->description,
                'stack' => $p->stack ?? [],
                'github' => $p->github_url,
                'live' => $p->live_url,
            ])->values()->toJson() }},
            get filtered() {
                if (!this.query) return this.all;
                return this.all.filter(p =>
                    p.title.toLowerCase().includes(this.query.toLowerCase())
                );
            }
        }"
        class="mx-auto max-w-5xl"
    >
        <div
            class="relative grid gap-6 rounded-3xl border border-slate-800/80 bg-slate-950/80 p-5 shadow-[0_30px_120px_rgba(15,23,42,0.8)] backdrop-blur-xl sm:p-7 lg:grid-cols-2"
        >
            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold tracking-[0.3em] text-slate-500 uppercase">Projecten</p>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-50">
                        Kies een project of zoek op naam.
                    </h2>
                    <p class="mt-3 text-sm text-slate-400">
                        Links zoek je op naam, rechts zie je direct alle info. In de admin kun je projecten en beschrijvingen
                        altijd aanpassen.
                    </p>
                </div>

                <div class="relative mt-3">
                    <input
                        x-model="query"
                        type="text"
                        placeholder="Zoek op projectnaam..."
                        class="w-full rounded-2xl border border-slate-800 bg-slate-900/80 px-4 py-2.5 pl-10 text-sm text-slate-100 placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-500/40"
                    >
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500">
                        🔍
                    </span>
                </div>

                <div class="mt-4 space-y-2 max-h-64 overflow-y-auto pr-1">
                    <template x-if="filtered.length === 0">
                        <p class="text-sm text-slate-500">
                            Geen projecten gevonden. Voeg er een toe in het adminpanel.
                        </p>
                    </template>

                    <template x-for="project in filtered" :key="project.id">
                        <button
                            type="button"
                            @click="selectedId = project.id"
                            class="group flex w-full items-center justify-between rounded-xl border px-4 py-3 text-left text-sm transition
                                border-slate-800 bg-slate-900/60 hover:border-sky-400/70 hover:bg-slate-900
                                focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400/70"
                            :class="selectedId === project.id
                                ? 'border-sky-400/80 bg-slate-900 shadow-[0_0_0_1px_rgba(56,189,248,0.4)]'
                                : ''"
                        >
                            <div>
                                <p class="font-medium text-slate-100 group-hover:text-sky-100" x-text="project.title"></p>
                                <p class="mt-0.5 text-xs text-slate-400" x-text="project.tagline"></p>
                            </div>
                            <span
                                class="ml-3 inline-flex h-6 w-6 items-center justify-center rounded-full border border-slate-700/60 text-[10px] text-slate-400 transition
                                    group-hover:border-sky-400/80 group-hover:text-sky-200"
                                :class="selectedId === project.id
                                    ? 'border-sky-400/80 text-sky-200 bg-sky-500/10'
                                    : ''"
                            >
                                ↗
                            </span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="relative rounded-2xl border border-slate-800 bg-slate-900/80 p-5 sm:p-6 lg:p-7">
                <template x-if="!selectedId">
                    <p class="text-sm text-slate-500">
                        Kies of zoek een project om de details te zien.
                    </p>
                </template>

                <template x-for="project in all" :key="project.id">
                    <div
                        x-show="selectedId === project.id"
                        x-transition.opacity.scale.origin.right
                        class="space-y-5"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-xl font-semibold tracking-tight text-slate-50" x-text="project.title"></h3>
                                <p class="mt-1 text-sm text-slate-400" x-text="project.tagline"></p>
                            </div>
                            <span class="rounded-full border border-emerald-500/40 bg-emerald-500/10 px-3 py-1 text-[11px] font-medium uppercase tracking-[0.16em] text-emerald-200">
                                Project
                            </span>
                        </div>

                        <p class="text-sm leading-relaxed text-slate-300" x-text="project.description"></p>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                                Stack
                            </span>
                            <template x-for="tech in project.stack" :key="tech">
                                <span
                                    class="rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-100"
                                    x-text="tech"
                                ></span>
                            </template>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-1 text-sm">
                            <template x-if="project.github">
                                <a
                                    :href="project.github"
                                    target="_blank"
                                    class="inline-flex items-center gap-1.5 text-slate-300 hover:text-sky-200"
                                >
                                    <span>GitHub</span>
                                    <span class="text-xs">↗</span>
                                </a>
                            </template>
                            <template x-if="project.live">
                                <a
                                    :href="project.live"
                                    target="_blank"
                                    class="inline-flex items-center gap-1.5 text-slate-300 hover:text-emerald-200"
                                >
                                    <span>Live</span>
                                    <span class="text-xs">●</span>
                                </a>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

