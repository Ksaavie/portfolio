<section id="contact" class="border-t border-slate-800/80 bg-slate-950 px-6 py-20 sm:px-10 lg:px-24">
    <div class="mx-auto max-w-3xl">
        <div class="mb-8 space-y-3">
            <p class="text-xs font-semibold tracking-[0.3em] text-slate-500 uppercase">Contact</p>
            <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-50">
                Contact opnemen (lokaal).
            </h2>
            <p class="max-w-xl text-sm text-slate-400">
                Dit formulier stuurt lokaal een request naar Laravel. In productie kun je hier mail of andere acties
                aan koppelen. Voor nu is het vooral bedoeld om de flow te testen.
            </p>
        </div>

        <form method="POST" action="#" class="space-y-5">
            @csrf

            {{-- Honeypot veld voor simpele anti-spam --}}
            <div class="sr-only">
                <label>
                    Laat dit veld leeg
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </label>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                        Naam
                    </label>
                    <input
                        type="text"
                        name="name"
                        class="mt-2 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-sky-400/80 focus:outline-none focus:ring-2 focus:ring-sky-500/40"
                        placeholder="Hoe kan ik je noemen?"
                    >
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                        E-mail
                    </label>
                    <input
                        type="email"
                        name="email"
                        class="mt-2 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-sky-400/80 focus:outline-none focus:ring-2 focus:ring-sky-500/40"
                        placeholder="jij@example.com"
                    >
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">
                    Bericht
                </label>
                <textarea
                    name="message"
                    rows="4"
                    class="mt-2 w-full rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-sky-400/80 focus:outline-none focus:ring-2 focus:ring-sky-500/40"
                    placeholder="Waar kan ik je mee helpen?"
                ></textarea>
            </div>

            <div class="flex items-center justify-between gap-4 pt-2">
                <p class="text-xs text-slate-500">
                    Deze demo werkt lokaal, zonder externe services.
                </p>
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-950 shadow-md shadow-sky-500/30 transition hover:bg-sky-400"
                >
                    Verstuur
                    <span class="text-sm">↗</span>
                </button>
            </div>
        </form>
    </div>
</section>


