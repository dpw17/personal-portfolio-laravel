<section id="hero" class="min-h-screen flex flex-col md:flex-row items-center justify-center bg-black text-white px-8 py-20 relative overflow-hidden">

    <!-- Efek Glow Halus -->
    <div class="absolute top-0 left-0 w-[22rem] h-[22rem] bg-indigo-600/10 rounded-full blur-[90px] animate-pulse-slow"></div>
    <div class="absolute bottom-0 right-0 w-[22rem] h-[22rem] bg-purple-700/15 rounded-full blur-[100px] animate-pulse-slow delay-1000"></div>

    <!-- Konten Kiri -->
    <div class="md:w-1/2 text-center md:text-left space-y-8 z-10">
        <h1 class="text-5xl md:text-6xl font-extrabold leading-tight tracking-tight">
            Halo 👋, Saya <span class="text-yellow-400">Dimas Putra Winanto</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-300 max-w-lg mx-auto md:mx-0 leading-relaxed">
            Mahasiswa <span class="font-semibold text-white">Informatika</span> yang berfokus pada
            <span class="text-yellow-400">pengembangan web</span>,
            <span class="text-yellow-400">desain antarmuka (UI/UX)</span>, dan
            <span class="text-yellow-400">teknologi modern</span>.
        </p>

        <div class="flex justify-center md:justify-start gap-4 pt-4">
            <a href="#projects" class="px-6 py-3 bg-yellow-400 text-gray-900 rounded-lg font-semibold shadow-lg hover:bg-yellow-300 transition transform hover:-translate-y-1 hover:scale-105">
                🚀 Lihat Proyek Saya
            </a>
            <a href="#contact" class="px-6 py-3 border border-yellow-300 rounded-lg font-semibold hover:bg-yellow-300 hover:text-gray-900 transition transform hover:-translate-y-1 hover:scale-105">
                ✉️ Hubungi Saya
            </a>
        </div>
    </div>

    <!-- Konten Kanan (Foto Profil dengan Glow) -->
    <!-- Badge Lanyard -->
    <div class="md:w-1/2 flex justify-center mt-12 md:mt-0 relative z-10">

        <!-- BADGE / KARTU -->
        <div class="relative w-64 md:w-80 rounded-2xl overflow-hidden bg-neutral-900/80 border border-white/10 shadow-2xl backdrop-blur animate-float">

            <!-- area klip -->
            <div class="absolute -top-8 left-1/2 -translate-x-1/2">
                <!-- ring metal -->
                <div class="mx-auto w-9 h-9 rounded-full bg-neutral-200 border-4 border-neutral-900 shadow-inner"></div>
                <!-- klip -->
                <div class="mx-auto mt-[-6px] w-14 h-6 rounded-b-md bg-neutral-300/90 border border-white/20 shadow"></div>
            </div>

            <!-- konten kartu -->
            <div class="p-5 pt-10">
                <div class="aspect-[3/4] w-full overflow-hidden rounded-xl border border-white/10 bg-neutral-800">
                    <img src="{{ asset('images/profil.jpg') }}" alt="Foto Profil Dimas" class="w-full h-full object-cover">
                </div>

                <div class="mt-4 text-center">
                    <h3 class="text-xl font-semibold tracking-tight">Dimas</h3>
                    <p class="text-sm text-gray-300">Mahasiswa Informatika • Web & UI/UX</p>
                </div>
            </div>
        </div>

        <!-- Glow belakang (halus) -->
        <div class="absolute -z-10 w-[24rem] h-[24rem] bg-yellow-400/10 rounded-full blur-[90px] animate-pulse-slow"></div>
    </div>


    <!-- Animasi Custom -->
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes pulse-slow {

            0%,
            100% {
                opacity: 0.5;
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.04);
            }
        }

        .animate-pulse-slow {
            animation: pulse-slow 8s ease-in-out infinite;
        }
    </style>
</section>