<nav class="navbar">

    <div class="navbar-logo">
        <button class="menu-button" onclick="toggleSidebar()">☰</button>
        <!-- 💧 PDAM App -->
         <img src="{{ asset('images/logo.png') }}" alt="Logo" class="navbar-logo-img">
        <div class="navbar-title">
            <span class="main-title">SMART</span>
            <span class="sub-title">Sistem Manajemen Risiko Terintegrasi</span>
        </div>
    </div>

    <div class="navbar-user">
        <button class="user-btn" onclick="toggleDropdown()">
            <div class="user-info">
                <div class="avatar">
                    <!-- {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }} -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                </div>

                <span class="username">
                    {{ Auth::user()->name ?? 'User' }}
                </span>
            </div>

            <span class="chevron">
                <svg viewBox="0 0 20 20">
                    <path d="M6 8l4 4 4-4" stroke="currentColor" stroke-width="2" fill="none"/>
                </svg>
            </span>
        </button>

        <div id="dropdownMenu" class="dropdown-menu-user">
            <!-- <a href="#">Profil</a> -->

            <form method="POST" action="/logout">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

</nav>
