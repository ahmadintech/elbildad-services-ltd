<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 dark:bg-[#0b1120]/95 backdrop-blur-md transition-all duration-300 shadow-sm border-b border-slate-100 dark:border-slate-800" id="elbildad-header">
    <div style="width:100%;padding:0 1.5rem;display:flex;align-items:center;justify-content:space-between;height:72px;max-width:1400px;margin:0 auto;">
        {{-- Logo --}}
        <a href="{{ url('/') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
            <img src="/images/logo/elbildad-logo.png" alt="Elbildad Services Logo" style="height:42px;width:auto;object-fit:contain;">
            <div style="display:flex;flex-direction:column;line-height:1;">
                <span class="text-midnight_text dark:text-white" style="font-size:22px;font-weight:800;letter-spacing:-0.3px;">Elbildad</span>
                <span style="font-size:10px;font-weight:600;color:#2563eb;text-transform:uppercase;letter-spacing:3px;">Services</span>
            </div>
        </a>

        {{-- Desktop Navigation with Outline Action Buttons in one unified place --}}
        <nav style="display:none;gap:1.5rem;align-items:center;" class="rfq-desktop-nav">
            <a href="{{ url('/') }}" class="text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Home</a>
            <a href="{{ url('/#services') }}" class="text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Services</a>
            <a href="{{ url('/contact') }}" class="text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Contact</a>

            {{-- Outline Action Buttons --}}
            <div style="display:flex;align-items:center;gap:10px;margin-left:0.5rem;">
                <a href="{{ route('scholarship.details') }}" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg border border-emerald-600 text-emerald-700 dark:border-emerald-500 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 transition-all text-center inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-graduation-cap"></i> China Scholarships
                </a>
                <a href="{{ url('/visa-application') }}" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg border border-purple-600 text-purple-700 dark:border-purple-500 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-950/40 transition-all text-center inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-plane-departure"></i> Visa Application
                </a>
                <a href="{{ url('/rfq') }}" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg border border-blue-600 text-blue-700 dark:border-blue-500 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 transition-all text-center inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-file-invoice"></i> Request Quote
                </a>
            </div>
        </nav>

        {{-- Right Controls (Theme Toggle & Sign In) --}}
        <div style="display:flex;align-items:center;gap:8px;">
            {{-- Theme Toggle (Visible on Desktop and Mobile) --}}
            <button id="theme-toggle" type="button" aria-label="Toggle Dark Mode" class="p-2 rounded-full text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none flex items-center justify-center">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="theme-icon-moon" style="display:block"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="theme-icon-sun" style="display:none"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
            </button>
            
            <a href="{{ route('login') }}" style="display:none;font-size:14px;font-weight:600;padding:7px 14px;border-radius:8px;text-decoration:none;transition:all 0.2s;" class="rfq-desktop-nav text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400">
                Sign In
            </a>
            
            {{-- Mobile hamburger --}}
            <button id="rfq-menu-btn" style="background:none;border:none;cursor:pointer;padding:8px;border-radius:8px;" class="rfq-mobile-only text-slate-800 dark:text-slate-200" aria-label="Open menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div id="rfq-mobile-drawer" class="bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200" style="display:none;position:fixed;top:0;right:0;width:300px;height:100vh;z-index:9999;box-shadow:-4px 0 32px rgba(0,0,0,0.18);padding:24px 20px;flex-direction:column;gap:8px;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #e2e8f0;" class="border-slate-200 dark:border-slate-800">
            <span style="font-size:17px;font-weight:700;">Menu</span>
            <div style="display:flex;align-items:center;gap:8px;">
                <button id="theme-toggle-drawer" type="button" aria-label="Toggle Dark Mode" class="p-2 rounded-full text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none flex items-center justify-center">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="theme-icon-moon" style="display:block"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="theme-icon-sun" style="display:none"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                </button>
                <button id="rfq-menu-close" style="background:none;border:none;cursor:pointer;color:inherit;padding:4px;" aria-label="Close menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="6" y1="18" x2="18" y2="6"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>
        <a href="{{ url('/') }}" class="text-sm font-semibold py-2.5 border-b border-slate-100 dark:border-slate-800/80">Home</a>
        <a href="{{ url('/#services') }}" class="text-sm font-semibold py-2.5 border-b border-slate-100 dark:border-slate-800/80">Services</a>
        <a href="{{ url('/contact') }}" class="text-sm font-semibold py-2.5 border-b border-slate-100 dark:border-slate-800/80">Contact</a>
        
        <div style="margin-top:16px;display:flex;flex-direction:column;gap:12px;">
            <a href="{{ route('scholarship.details') }}" class="text-center py-2.5 px-4 text-xs font-bold rounded-xl border border-emerald-600 text-emerald-700 dark:border-emerald-500 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-graduation-cap text-sm"></i>
                <span>China Scholarships</span>
            </a>
            <a href="{{ url('/visa-application') }}" class="text-center py-2.5 px-4 text-xs font-bold rounded-xl border border-purple-600 text-purple-700 dark:border-purple-500 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-950/40 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-plane-departure text-sm"></i>
                <span>Visa Application</span>
            </a>
            <a href="{{ url('/rfq') }}" class="text-center py-2.5 px-4 text-xs font-bold rounded-xl border border-blue-600 text-blue-700 dark:border-blue-500 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-file-invoice text-sm"></i>
                <span>Request Quote</span>
            </a>
            <a href="{{ route('login') }}" class="text-center py-2.5 px-4 text-xs font-bold rounded-xl bg-slate-900 text-white dark:bg-white dark:text-slate-900 transition-all mt-2">
                Sign In
            </a>
        </div>
    </div>
</header>
<style>
    @media (min-width: 860px) { .rfq-desktop-nav { display: flex !important; } .rfq-mobile-only { display: none !important; } }
    @media (max-width: 859px) { .rfq-mobile-only { display: flex !important; } }
</style>
<script>
    (function() {
        var btn = document.getElementById('rfq-menu-btn');
        var close = document.getElementById('rfq-menu-close');
        var drawer = document.getElementById('rfq-mobile-drawer');
        if (btn) btn.addEventListener('click', function() { drawer.style.display = 'flex'; });
        if (close) close.addEventListener('click', function() { drawer.style.display = 'none'; });

        function updateThemeIcons() {
            var isDark = document.documentElement.classList.contains('dark');
            var moons = document.querySelectorAll('.theme-icon-moon');
            var suns = document.querySelectorAll('.theme-icon-sun');
            moons.forEach(function(el) { el.style.display = isDark ? 'none' : 'block'; });
            suns.forEach(function(el) { el.style.display = isDark ? 'block' : 'none'; });
        }

        function toggleDarkMode() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            updateThemeIcons();
        }

        updateThemeIcons();

        var themeToggle = document.getElementById('theme-toggle');
        var themeToggleDrawer = document.getElementById('theme-toggle-drawer');
        if (themeToggle) themeToggle.addEventListener('click', toggleDarkMode);
        if (themeToggleDrawer) themeToggleDrawer.addEventListener('click', toggleDarkMode);
    })();
</script>
