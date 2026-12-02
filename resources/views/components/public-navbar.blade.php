<header class="w-full bg-[#FAF5E8]/95 backdrop-blur-md border-b border-[#EBE1CF] sticky top-0 z-50 px-4 sm:px-8 py-3.5">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
            <div class="w-11 h-11 rounded-xl overflow-hidden border border-[#571724]/20 shadow-xs shrink-0 bg-[#350711] flex items-center justify-center">
                <img src="{{ asset('images/aegora-logo.jpg') }}" alt="Aegora Assist Logo" class="w-full h-full object-cover">
            </div>
            <div>
                <h1 class="font-serif font-bold text-lg text-[#3A111C] tracking-tight group-hover:text-[#571724] transition">Aegora Assist</h1>
                <p class="text-[10px] text-stone-500 uppercase tracking-widest font-semibold">Luxury AI Hospitality</p>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-1.5 text-xs font-semibold">
            <a href="#fitur" data-nav-section="fitur" class="public-nav-link px-3.5 py-2 rounded-xl transition text-stone-700 hover:text-[#571724] hover:bg-[#F3EAD7]">
                Fitur Unggulan
            </a>
            <a href="#kamar" data-nav-section="kamar" class="public-nav-link px-3.5 py-2 rounded-xl transition text-stone-700 hover:text-[#571724] hover:bg-[#F3EAD7]">
                Koleksi Kamar
            </a>
            <a href="#fasilitas" data-nav-section="fasilitas" class="public-nav-link px-3.5 py-2 rounded-xl transition text-stone-700 hover:text-[#571724] hover:bg-[#F3EAD7]">
                Fasilitas &amp; Dining
            </a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-2.5">
            @auth
                <a href="{{ route('profile') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#571724] bg-[#F7EFE2] border border-[#DFCFA8] hover:bg-[#EFE3CF] transition">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                </a>
                @if (Auth::user()->isStaff())
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#571724] border border-[#DFCFA8] hover:bg-[#F3EAD7] transition">
                        Dashboard Staf
                    </a>
                @endif
                <a href="{{ route('chat') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-[#571724] text-white hover:bg-[#46111C] shadow-md hover:shadow-lg transition active:scale-95">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Concierge Chat</span>
                </a>
            @else
                <a href="{{ route('register') }}" class="hidden sm:inline-block px-3.5 py-2 rounded-xl text-xs font-semibold text-[#571724] border border-[#DFCFA8] hover:bg-[#F3EAD7] transition">
                    Daftar Tamu
                </a>
                <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-[#571724] border border-[#DFCFA8] hover:bg-[#F3EAD7] transition">
                    Masuk
                </a>
                <a href="{{ route('chat') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-[#571724] text-white hover:bg-[#46111C] shadow-md hover:shadow-lg transition active:scale-95">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Coba Concierge Live</span>
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navLinks = document.querySelectorAll('.public-nav-link[data-nav-section]');
        const setActiveSection = (sectionId) => {
            navLinks.forEach((link) => {
                if (link.getAttribute('data-nav-section') === sectionId) {
                    link.classList.add('bg-[#571724]', 'text-amber-100', 'shadow-xs');
                    link.classList.remove('text-stone-700', 'hover:bg-[#F3EAD7]');
                } else {
                    link.classList.remove('bg-[#571724]', 'text-amber-100', 'shadow-xs');
                    link.classList.add('text-stone-700', 'hover:bg-[#F3EAD7]');
                }
            });
        };

        navLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                const sectionId = link.getAttribute('data-nav-section');
                const targetEl = document.getElementById(sectionId);
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    history.replaceState(null, '', '#' + sectionId);
                    setActiveSection(sectionId);
                }
            });
        });

        const hash = window.location.hash.replace('#', '');
        if (hash === 'fitur' || hash === 'kamar' || hash === 'fasilitas') {
            setActiveSection(hash);
        }
    });
</script>
