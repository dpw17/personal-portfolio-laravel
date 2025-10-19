{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio Informatika')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white antialiased selection:bg-yellow-400 selection:text-gray-900">

    <!-- Navbar -->
    <nav class="fixed inset-x-0 top-0 z-50 bg-black/60 backdrop-blur border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="text-2xl font-extrabold tracking-tight">
                <span class="text-white">Portofolio</span><span class="text-yellow-400">Ku</span>
            </a>

            <!-- Menu Desktop -->
            <ul class="hidden md:flex items-center gap-8 text-sm font-medium">
                <li><a href="#about" class="hover:text-yellow-300 transition">Tentang</a></li>
                <li><a href="#skills" class="hover:text-yellow-300 transition">Keahlian</a></li>
                <li><a href="#projects" class="hover:text-yellow-300 transition">Proyek</a></li>
                <li><a href="#contact" class="hover:text-yellow-300 transition">Kontak</a></li>
                <li>
                    <a href="{{ asset('cv/contoh-cv.pdf') }}"
                        download target="_blank" rel="noopener"
                        class="px-4 py-2 rounded-lg bg-yellow-400 text-gray-900 font-semibold shadow-lg hover:bg-yellow-300 transition transform hover:-translate-y-0.5 hover:scale-[1.02]">
                        ⬇️ Download CV
                    </a>
                </li>
            </ul>

            <!-- Tombol Mobile -->
            <button id="mobile-menu-button"
                class="md:hidden inline-flex items-center justify-center p-2 rounded hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-yellow-400/50"
                aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
                <!-- ikon hamburger -->
                <svg id="icon-hamburger" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <!-- ikon close -->
                <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Panel Menu Mobile -->
        <div id="mobile-menu" class="md:hidden hidden border-t border-white/10 bg-black/80 backdrop-blur">
            <div class="px-6 py-4 space-y-2 text-sm font-medium">
                <a href="#about" class="block px-3 py-2 rounded hover:bg-white/10">Tentang</a>
                <a href="#skills" class="block px-3 py-2 rounded hover:bg-white/10">Keahlian</a>
                <a href="#projects" class="block px-3 py-2 rounded hover:bg-white/10">Proyek</a>
                <a href="#contact" class="block px-3 py-2 rounded hover:bg-white/10">Kontak</a>
                <a href="{{ asset('cv/tanda-terima-unas.pdf') }}"
                    download target="_blank" rel="noopener"
                    class="block px-3 py-2 mt-2 rounded-lg bg-yellow-400 text-gray-900 text-center font-semibold hover:bg-yellow-300">
                    ⬇️ Download CV
                </a>
            </div>
        </div>
    </nav>

    <!-- Main -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 border-t border-white/10 bg-black">
        <div class="max-w-7xl mx-auto px-6 py-8 text-center text-sm text-gray-300">
            &copy; {{ date('Y') }} Handcrafted by Dimas with Laravel & TailwindCSS.
        </div>
    </footer>

    <!-- Script kecil untuk toggle menu mobile -->
    <script>
        (function() {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            const iconH = document.getElementById('icon-hamburger');
            const iconX = document.getElementById('icon-close');

            function setExpanded(expanded) {
                btn.setAttribute('aria-expanded', String(expanded));
                menu.classList.toggle('hidden', !expanded);
                iconH.classList.toggle('hidden', expanded);
                iconX.classList.toggle('hidden', !expanded);
            }

            btn.addEventListener('click', () => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                setExpanded(!expanded);
            });

            // Tutup ketika klik link di menu
            menu.addEventListener('click', (e) => {
                if (e.target.tagName === 'A') setExpanded(false);
            });

            // Tutup dengan ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setExpanded(false);
            });
        })();
    </script>
</body>

</html>