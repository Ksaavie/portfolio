@extends('layouts.app')

@section('content')
    <div class="portfolio-shell relative pb-20">
        <x-navbar />

        {{-- Admin login popup (blijft op dezelfde pagina) --}}
        @if (session('admin_logged_in'))
            <div id="admin-popup" class="admin-popup-backdrop">
                <div class="admin-popup">
                    <h2 class="admin-popup-title">
                        Welkom terug, admin!
                    </h2>
                    <p class="admin-popup-body">
                        Je bent nu ingelogd als admin. Vanaf deze hoofdpagina kun je alles bekijken; via de knop hieronder
                        ga je direct naar het beheergedeelte om je portfolio aan te passen.
                    </p>
                    <div class="admin-popup-actions">
                        <button type="button" class="btn-outline" id="admin-popup-close">
                            Later
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                            Naar admin dashboard
                        </a>
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    const popup = document.getElementById('admin-popup');
                    const closeBtn = document.getElementById('admin-popup-close');

                    if (!popup || !closeBtn) return;

                    closeBtn.addEventListener('click', function () {
                        popup.style.display = 'none';
                    });

                    // Sluiten als je op de achtergrond klikt
                    popup.addEventListener('click', function (event) {
                        if (event.target === popup) {
                            popup.style.display = 'none';
                        }
                    });
                })();
            </script>
        @endif

        {{-- Hero --}}
        @include('sections.hero')

        {{-- About --}}
        @include('sections.about')

        {{-- Projects --}}
        @include('sections.projects')

        {{-- Timeline --}}
        @include('sections.timeline')

        {{-- Contact --}}
        @include('sections.contact')
    </div>
@endsection

