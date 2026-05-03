<div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>

<aside id="sidebar" class="sidebar">
    <div class="sidebar-container">
        <ul class="sidebar-menu">

            {{-- SPI / Admin / User --}}

            {{-- Dashboard --}}
            <li class="menu-section">
                <button class="menu-toggle" onclick="window.location.href='/dashboard'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house-icon lucide-house"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    Dashboard
                </button>
            </li>

            {{-- KHUSUS SPI --}}

            {{-- Monitoring --}}
            @auth
                @if(auth()->user()->role === 'spi')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-activity-icon lucide-activity"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/></svg>
                            Monitoring
                        </button>
                    </li>
                @endif
            @endauth

            {{-- KHUSUS ADMIN DAN USER --}}

            {{-- Kategori Risiko --}}
            @auth
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'user')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folder-kanban-icon lucide-folder-kanban"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/><path d="M8 10v4"/><path d="M12 10v2"/><path d="M16 10v6"/></svg>
                            Kategori Risiko
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Lingkup, Konsep, dan Kriteria --}}
            @auth
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'user')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings-icon lucide-settings"><path d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915"/><circle cx="12" cy="12" r="3"/></svg>
                            Lingkup, Konsep, dan Kriteria
                        </button>
                    </li>
                @endif
            @endauth

            {{-- KHUSUS ADMIN --}}

            {{-- Internal Control Testing --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-check-icon lucide-clipboard-check"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
                            Internal Control Testing
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Evaluasi dan Perlakuan --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wrench-icon lucide-wrench"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.106-3.105c.32-.322.863-.22.983.218a6 6 0 0 1-8.259 7.057l-7.91 7.91a1 1 0 0 1-2.999-3l7.91-7.91a6 6 0 0 1 7.057-8.259c.438.12.54.662.219.984z"/></svg>
                            Evaluasi dan Perlakuan
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Rencana Tindak Pengendalian --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text-icon lucide-file-text"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                            Rencana Tindak Pengendalian
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Kegiatan Pengendalian --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-refresh-cw-icon lucide-refresh-cw"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                            Kegiatan Pengendalian
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Waktu dan Kejadian Pemantauan --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock-icon lucide-clock"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                            Waktu dan Kejadian Pemantauan
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Kegiatan Pemantauan --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye-icon lucide-eye"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                            Kegiatan Pemantauan
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Daftar Pemantauan --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list-icon lucide-clipboard-list"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
                            Daftar Pemantauan
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Reviu Risiko --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                            Reviu Risiko
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Rencana Komunikasi dan Konsultasi --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle-icon lucide-message-circle"><path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/></svg>
                            Rencana Komunikasi dan Konsultasi
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Pengaplikasian Prinsip --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scale-icon lucide-scale"><path d="M12 3v18"/><path d="m19 8 3 8a5 5 0 0 1-6 0zV7"/><path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1"/><path d="m5 8 3 8a5 5 0 0 1-6 0zV7"/><path d="M7 21h10"/></svg>
                            Pengaplikasian Prinsip
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Laporan Risiko --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='/laporan-risiko'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-chart-column-increasing-icon lucide-file-chart-column-increasing"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><path d="M8 18v-2"/><path d="M12 18v-4"/><path d="M16 18v-6"/></svg>
                            Laporan Risiko
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Penilaian Mandiri --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-up-icon lucide-file-up"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><path d="M12 12v6"/><path d="m15 15-3-3-3 3"/></svg>
                            Penilaian Mandiri
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Jabatan Pengguna --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='/jabatan'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-cog-icon lucide-user-cog"><path d="M10 15H6a4 4 0 0 0-4 4v2"/><path d="m14.305 16.53.923-.382"/><path d="m15.228 13.852-.923-.383"/><path d="m16.852 12.228-.383-.923"/><path d="m16.852 17.772-.383.924"/><path d="m19.148 12.228.383-.923"/><path d="m19.53 18.696-.382-.924"/><path d="m20.772 13.852.924-.383"/><path d="m20.772 16.148.924.383"/><circle cx="18" cy="15" r="3"/><circle cx="9" cy="7" r="4"/></svg>
                            Jabatan Pengguna
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Akun Pengguna --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='/pengguna'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Akun Pengguna
                        </button>
                    </li>
                @endif
            @endauth

            {{-- KHUSUS USER --}}

            {{-- Sasaran --}}
            @auth
                @if(auth()->user()->role === 'user')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='/sasaran'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flag-icon lucide-flag"><path d="M4 22V4a1 1 0 0 1 .4-.8A6 6 0 0 1 8 2c3 0 5 2 7.333 2q2 0 3.067-.8A1 1 0 0 1 20 4v10a1 1 0 0 1-.4.8A6 6 0 0 1 16 16c-3 0-5-2-8-2a6 6 0 0 0-4 1.528"/></svg>
                            Sasaran
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Risiko --}}
            @auth
                @if(auth()->user()->role === 'user')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='/risiko'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-triangle-alert-icon lucide-triangle-alert"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                            Risiko
                        </button>
                    </li>
                @endif
            @endauth

            <!-- {{-- Identifikasi Risiko --}}
            @auth
                @if(auth()->user()->role === 'user')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-triangle-alert-icon lucide-triangle-alert"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                            Identifikasi Risiko
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Root Cause Analysis --}}
            @auth
                @if(auth()->user()->role === 'user')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-puzzle-icon lucide-puzzle"><path d="M15.39 4.39a1 1 0 0 0 1.68-.474 2.5 2.5 0 1 1 3.014 3.015 1 1 0 0 0-.474 1.68l1.683 1.682a2.414 2.414 0 0 1 0 3.414L19.61 15.39a1 1 0 0 1-1.68-.474 2.5 2.5 0 1 0-3.014 3.015 1 1 0 0 1 .474 1.68l-1.683 1.682a2.414 2.414 0 0 1-3.414 0L8.61 19.61a1 1 0 0 0-1.68.474 2.5 2.5 0 1 1-3.014-3.015 1 1 0 0 0 .474-1.68l-1.683-1.682a2.414 2.414 0 0 1 0-3.414L4.39 8.61a1 1 0 0 1 1.68.474 2.5 2.5 0 1 0 3.014-3.015 1 1 0 0 1-.474-1.68l1.683-1.682a2.414 2.414 0 0 1 3.414 0z"/></svg>
                            Root Cause Analysis
                        </button>
                    </li>
                @endif
            @endauth

            {{-- Analisis Risiko --}}
            @auth
                @if(auth()->user()->role === 'user')
                    <li class="menu-section">
                        <button class="menu-toggle" onclick="window.location.href='#'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-line-icon lucide-chart-line"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                            Analisis Risiko
                        </button>
                    </li>
                @endif
            @endauth -->
        </ul>
    </div>
</aside>

<script>
    
    document.querySelectorAll('.menu-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const submenu = button.nextElementSibling;
            document.querySelectorAll('.submenu').forEach(s => {
                if (s !== submenu) s.classList.remove('open');
            });

            document.querySelectorAll('.menu-toggle').forEach(b => {
                if (b !== button) b.classList.remove('active');
            });

            submenu.classList.toggle('open');
            button.classList.toggle('active');
        });
    });
    

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
</script>