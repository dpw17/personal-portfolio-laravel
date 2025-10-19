<section id="about" class="relative isolate py-24 bg-black text-white overflow-hidden">
    <!-- Glow halus latar -->
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[28rem] h-[28rem] rounded-full bg-yellow-400/5 blur-[120px]"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 right-0 w-[22rem] h-[22rem] rounded-full bg-indigo-500/10 blur-[120px]"></div>

    <div class="max-w-7xl mx-auto px-6">
        <!-- Heading -->
        <div class="text-center mb-14">
            <span class="reveal fade-down inline-flex items-center gap-2 text-xs tracking-widest uppercase text-gray-300/80" style="transition-delay: 40ms">
                <span class="inline-block h-[1px] w-6 bg-white/20"></span>
                Tentang Saya
                <span class="inline-block h-[1px] w-6 bg-white/20"></span>
            </span>
            <h2 class="reveal fade-up mt-3 text-4xl md:text-5xl font-extrabold tracking-tight" style="transition-delay: 120ms">
                Membangun <span class="text-yellow-400">produk web & mobile</span> yang intuitif
            </h2>
            <p class="reveal fade-up mt-5 max-w-3xl mx-auto text-gray-300" style="transition-delay: 180ms">
                Saya mahasiswa Informatika yang fokus pada pengembangan aplikasi web dan mobile, UI/UX, dan teknologi open source.
                Berpengalaman dengan <span class="font-semibold text-white">Laravel</span>, <span class="font-semibold text-white">React</span>, <span class="font-semibold text-white">React Native</span>, dan <span class="font-semibold text-white">TailwindCSS</span>.
                Saya juga mengerjakan proyek <span class="font-semibold text-white">klasifikasi Machine Learning</span> menggunakan <span class="font-semibold text-white">Google Colab</span>.
            </p>
        </div>

        <!-- Konten utama -->
        <div class="grid md:grid-cols-2 gap-8 lg:gap-12 items-start">
            <!-- Kartu Profil -->
            <div class="reveal fade-right relative rounded-2xl border border-white/10 bg-white/5 backdrop-blur p-6 md:p-8 shadow-2xl" style="transition-delay: 120ms">
                <div class="flex items-center gap-5">
                    <div class="relative w-24 h-24 rounded-xl overflow-hidden border border-white/10 shadow">
                        <img src="{{ asset('images/profil.jpg') }}" alt="Foto Profil Dimas" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="text-2xl font-semibold leading-tight">Dimas</h3>
                        <p class="text-sm text-gray-300">Mahasiswa Informatika • Web & Mobile • UI/UX</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="px-2.5 py-1 text-xs rounded-lg bg-yellow-400/10 text-yellow-300 border border-yellow-400/20">Laravel</span>
                            <span class="px-2.5 py-1 text-xs rounded-lg bg-indigo-400/10 text-indigo-200 border border-indigo-400/20">React</span>
                            <span class="px-2.5 py-1 text-xs rounded-lg bg-emerald-400/10 text-emerald-200 border border-emerald-400/20">React Native</span>
                            <span class="px-2.5 py-1 text-xs rounded-lg bg-sky-400/10 text-sky-200 border border-sky-400/20">TailwindCSS</span>
                            <span class="px-2.5 py-1 text-xs rounded-lg bg-fuchsia-400/10 text-fuchsia-200 border border-fuchsia-400/20">Google Colab</span>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan -->
                <p class="mt-6 text-gray-300 leading-relaxed">
                    Saya menikmati kolaborasi dari riset pengguna hingga implementasi. Fokus pada aksesibilitas, performa, dan desain yang konsisten.
                    Terbiasa membangun antarmuka yang cepat serta mengintegrasikan API dengan praktik yang rapi dan terukur.
                </p>

                <!-- Metrik singkat -->
                <dl class="mt-6 grid grid-cols-3 gap-4 text-center">
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <dt class="text-xs text-gray-400">Proyek</dt>
                        <dd class="mt-1 text-xl font-bold">12+</dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <dt class="text-xs text-gray-400">UI/UX Case</dt>
                        <dd class="mt-1 text-xl font-bold">5</dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <dt class="text-xs text-gray-400">Open Source</dt>
                        <dd class="mt-1 text-xl font-bold">3</dd>
                    </div>
                </dl>

                <!-- CTA -->
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#projects" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-yellow-400 text-gray-900 font-semibold shadow hover:bg-yellow-300 transition">
                        Lihat Proyek
                    </a>
                    <a href="#contact" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-white/15 text-white hover:bg-white/10 transition">
                        Hubungi Saya
                    </a>
                </div>
            </div>

            <!-- Timeline / Highlight -->
            <div class="reveal fade-left space-y-6" style="transition-delay: 180ms">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 md:p-8">
                    <h4 class="text-lg font-semibold">Sorotan & Pengalaman</h4>
                    <ol class="mt-4 space-y-5">
                        <!-- Web Full-stack -->
                        <li class="reveal fade-up relative pl-6" style="transition-delay: 60ms">
                            <span class="absolute left-0 top-1.5 inline-flex h-3 w-3 rounded-full bg-yellow-400 ring-4 ring-yellow-400/20"></span>
                            <p class="text-sm text-gray-300">
                                <span class="font-medium text-white">Full-stack Laravel + React</span> — Membangun dashboard analitik
                                dengan autentikasi, manajemen role, dan REST API; mengupayakan TTFB & LCP optimal.
                            </p>
                        </li>
                        <!-- React Native App -->
                        <li class="reveal fade-up relative pl-6" style="transition-delay: 120ms">
                            <span class="absolute left-0 top-1.5 inline-flex h-3 w-3 rounded-full bg-emerald-400 ring-4 ring-emerald-400/20"></span>
                            <p class="text-sm text-gray-300">
                                <span class="font-medium text-white">Aplikasi Mobile React Native</span> — Membuat aplikasi multiplatform
                                (Android/iOS) dengan navigasi stack/tab, state management (Context/Redux), integrasi REST API, dan build release.
                            </p>
                        </li>
                        <!-- Google Colab Classification -->
                        <li class="reveal fade-up relative pl-6" style="transition-delay: 180ms">
                            <span class="absolute left-0 top-1.5 inline-flex h-3 w-3 rounded-full bg-fuchsia-400 ring-4 ring-fuchsia-400/20"></span>
                            <p class="text-sm text-gray-300">
                                <span class="font-medium text-white">Klasifikasi di Google Colab</span> — Eksperimen Machine Learning
                                untuk klasifikasi (data preprocessing, train/validation split, augmentasi sederhana, evaluasi akurasi/F1).
                                Notebook menggunakan pipeline <span class="whitespace-nowrap">Python + Colab</span>.
                            </p>
                        </li>
                        <!-- Design System -->
                        <li class="reveal fade-up relative pl-6" style="transition-delay: 240ms">
                            <span class="absolute left-0 top-1.5 inline-flex h-3 w-3 rounded-full bg-indigo-400 ring-4 ring-indigo-400/20"></span>
                            <p class="text-sm text-gray-300">
                                <span class="font-medium text-white">Desain Sistem Komponen</span> — Menyusun kit UI berbasis Tailwind
                                (button, form, kartu) agar konsisten & mudah dirawat.
                            </p>
                        </li>
                    </ol>

                    <!-- Tech stack list -->
                    <div class="reveal fade-up mt-6" style="transition-delay: 300ms">
                        <h5 class="text-sm font-semibold text-gray-200">Teknologi utama</h5>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">Laravel</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">React</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">React Native</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">TailwindCSS</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">MySQL</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">Figma</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">REST API</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">Google Colab</span>
                            <span class="px-3 py-1 text-xs rounded-full border border-white/10 bg-white/5">Python</span>
                        </div>
                    </div>
                </div>

                <!-- Mini Quote / Motto -->
                <blockquote class="reveal fade-up rounded-2xl border border-white/10 bg-white/5 p-6 md:p-8" style="transition-delay: 360ms">
                    <p class="text-gray-200 italic leading-relaxed">
                        “Desain yang baik itu jelas, cepat, dan konsisten — biarkan pengguna fokus pada tugas, bukan antarmukanya.”
                    </p>
                </blockquote>
            </div>
        </div>
    </div>

    <!-- Styles animasi -->
    <style>
        /* State awal */
        .reveal {
            opacity: 0;
            transform: translateY(12px) scale(0.98);
            transition: opacity .6s ease, transform .6s ease;
            will-change: opacity, transform;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none;
        }

        /* Varian arah */
        .fade-up {
            transform: translateY(16px);
        }

        .fade-down {
            transform: translateY(-16px);
        }

        .fade-left {
            transform: translateX(24px);
        }

        .fade-right {
            transform: translateX(-24px);
        }

        .fade-up.is-visible,
        .fade-down.is-visible,
        .fade-left.is-visible,
        .fade-right.is-visible {
            transform: none;
        }

        /* Aksesibilitas: matikan animasi jika user prefer reduced motion */
        @media (prefers-reduced-motion: reduce) {

            .reveal,
            .reveal.is-visible {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>

    <!-- Script IntersectionObserver -->
    <script>
        (function() {
            const section = document.getElementById('about');
            if (!section) return;

            const targets = section.querySelectorAll('.reveal');
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        // Unobserve agar performa bagus & tidak toggle berulang
                        io.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                threshold: 0.14, // mulai muncul saat ~14% terlihat
                rootMargin: '0px 0px -40px 0px' // sedikit offset agar terasa responsif
            });

            targets.forEach((el) => io.observe(el));
        })();
    </script>
</section>