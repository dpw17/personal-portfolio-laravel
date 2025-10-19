<section id="projects" class="relative isolate py-24 bg-black text-white overflow-hidden">
    <!-- Glow halus -->
    <div aria-hidden="true" class="pointer-events-none absolute -top-20 left-1/2 -translate-x-1/2 w-[28rem] h-[28rem] rounded-full bg-yellow-400/5 blur-[120px]"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 right-0 w-[22rem] h-[22rem] rounded-full bg-indigo-500/10 blur-[120px]"></div>

    <div class="max-w-7xl mx-auto px-6">
        <!-- Heading -->
        <div class="text-center mb-14">
            <span class="inline-flex items-center gap-2 text-xs tracking-widest uppercase text-gray-300/80">
                <span class="inline-block h-[1px] w-6 bg-white/20"></span>
                Proyek Saya
                <span class="inline-block h-[1px] w-6 bg-white/20"></span>
            </span>
            <h2 class="mt-3 text-4xl md:text-5xl font-extrabold tracking-tight">
                Karya Terpilih & Studi Kasus
            </h2>
            <p class="mt-4 max-w-2xl mx-auto text-gray-300 text-sm md:text-base">
                Beberapa proyek web & mobile yang menonjol—berfokus pada performa, aksesibilitas, dan desain yang konsisten.
            </p>
        </div>

        @php
        // Data proyek (contoh). Ganti dengan data asli kamu.
        // 'tech' berisi kelas Devicon untuk menampilkan ikon teknologi.
        $projects = [
        [
        'title' => 'Dashboard Analitik UMKM',
        'desc' => 'Aplikasi full-stack untuk memantau metrik penjualan & inventory, dengan role-based access.',
        'img' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?q=80&w=1200&auto=format&fit=crop',
        'tech' => ['devicon-laravel-plain colored','devicon-mysql-plain colored','devicon-react-original colored','devicon-tailwindcss-plain colored'],
        'links' => ['demo' => '#', 'code' => '#']
        ],
        [
        'title' => 'Aplikasi Mobile Catatan Harian',
        'desc' => 'React Native app dengan sinkronisasi cloud, biometric login, dan editor rich text.',
        'img' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?q=80&w=1200&auto=format&fit=crop',
        'tech' => ['devicon-react-original colored','devicon-github-original','devicon-tailwindcss-plain colored'],
        'links' => ['demo' => '#', 'code' => '#']
        ],
        [
        'title' => 'Landing Page Produk SaaS',
        'desc' => 'Halaman pemasaran dengan A/B testing, optimasi LCP/CLS, dan integrasi formulir ke CRM.',
        'img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1200&auto=format&fit=crop',
        'tech' => ['devicon-javascript-plain colored','devicon-react-original colored','devicon-tailwindcss-plain colored'],
        'links' => ['demo' => '#', 'code' => '#']
        ],
        ];
        @endphp

        <!-- Grid Proyek -->
        <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($projects as $i => $p)
            @php $delay = ($i % 6) * 90; @endphp
            <article
                class="group reveal relative rounded-2xl border border-white/10 bg-white/5 backdrop-blur shadow-2xl overflow-hidden transition
                 hover:border-yellow-400/30 hover:bg-white/10"
                data-delay="{{ $delay }}">
                <!-- Gambar -->
                <div class="relative aspect-[16/10] overflow-hidden">
                    <img
                        src="{{ $p['img'] }}"
                        alt="Preview {{ $p['title'] }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        loading="lazy" decoding="async"
                        onerror="this.style.display='none'; this.parentElement.classList.add('bg-gradient-to-br','from-zinc-800','to-zinc-900');">
                    <!-- Overlay gradient halus -->
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                </div>

                <!-- Konten -->
                <div class="p-6">
                    <h3 class="text-xl font-semibold tracking-tight">
                        {{ $p['title'] }}
                    </h3>
                    <p class="mt-2 text-gray-300 text-sm leading-relaxed">
                        {{ $p['desc'] }}
                    </p>

                    <!-- Tech badges (ikon) -->
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($p['tech'] as $icon)
                        <span class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-gray-200">
                            <i class="{{ $icon }} text-lg" aria-hidden="true"></i>
                        </span>
                        @endforeach
                    </div>

                    <!-- Aksi -->
                    <div class="mt-5 flex items-center gap-3">
                        <a href="{{ $p['links']['demo'] }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-yellow-400 text-gray-900 font-semibold px-3 py-2 transition hover:bg-yellow-300">
                            <span>Live Demo</span>
                        </a>
                        <a href="{{ $p['links']['code'] }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-white/15 px-3 py-2 text-white transition hover:bg-white/10">
                            <i class="devicon-github-original text-xl" aria-hidden="true"></i>
                            <span>Kode</span>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <!-- CTA ke semua proyek -->
        <div class="mt-12 text-center">
            <a href="#projects" class="inline-flex items-center gap-2 rounded-lg border border-white/15 px-4 py-2 text-white hover:bg-white/10 transition">
                Lihat semua proyek →
            </a>
        </div>
    </div>

    <!-- Animasi masuk (reveal) -->
    <style>
        .reveal {
            opacity: 0;
            transform: translateY(14px) scale(.98);
            transition: opacity .6s ease, transform .6s ease
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none
        }

        @media (prefers-reduced-motion: reduce) {

            .reveal,
            .reveal.is-visible {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important
            }
        }
    </style>
    <script>
        (function() {
            const cards = document.querySelectorAll('#projects .reveal');
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        io.unobserve(e.target);
                    }
                });
            }, {
                threshold: .18
            });
            cards.forEach((el, idx) => {
                const d = Number(el.dataset.delay ?? ((idx % 6) * 90));
                el.style.transitionDelay = d + 'ms';
                io.observe(el);
            });
        })();
    </script>
</section>