<section id="contact" class="relative isolate py-24 bg-black text-white overflow-hidden">
    <!-- Glow -->
    <div aria-hidden="true" class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full bg-yellow-400/5 blur-[120px]"></div>
    <div aria-hidden="true" class="pointer-events-none absolute bottom-0 right-0 w-[22rem] h-[22rem] rounded-full bg-indigo-600/10 blur-[140px]"></div>

    <div class="max-w-5xl mx-auto px-6">
        <!-- Heading -->
        <div class="text-center mb-12 reveal" data-delay="0">
            <span class="inline-flex items-center gap-2 text-xs tracking-widest uppercase text-gray-300/80">
                <span class="w-6 h-[1px] bg-white/20"></span>
                Hubungi Saya
                <span class="w-6 h-[1px] bg-white/20"></span>
            </span>
            <h2 class="mt-3 text-4xl md:text-5xl font-extrabold tracking-tight">
                Ayo Terhubung & Kolaborasi
            </h2>
            <p class="mt-4 max-w-2xl mx-auto text-gray-300 text-sm md:text-base">
                Terbuka untuk kolaborasi riset, freelance, internship, atau sekadar diskusi seputar teknologi & desain.
            </p>
        </div>

        <!-- FORM -->
        <div class="reveal mx-auto max-w-2xl rounded-2xl border border-white/10 bg-white/5 backdrop-blur p-8 shadow-2xl" data-delay="120">
            <form method="POST" action="#" class="space-y-5">
                @csrf
                <input type="text" placeholder="Nama Lengkap" class="w-full rounded-lg bg-white/10 border border-white/15 px-4 py-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-yellow-400/60 focus:border-transparent outline-none">
                <input type="email" placeholder="Alamat Email" class="w-full rounded-lg bg-white/10 border border-white/15 px-4 py-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-yellow-400/60 focus:border-transparent outline-none">
                <textarea rows="5" placeholder="Pesan Anda" class="w-full rounded-lg bg-white/10 border border-white/15 px-4 py-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-yellow-400/60 focus:border-transparent outline-none"></textarea>
                <button type="submit" class="w-full rounded-lg bg-yellow-400 text-gray-900 font-semibold py-3 shadow hover:bg-yellow-300 transition transform hover:-translate-y-0.5">
                    Kirim Pesan
                </button>
            </form>
        </div>

        <!-- SOCIAL ICONS (ICON ONLY) -->
        <div class="reveal mt-12 flex justify-center gap-4" data-delay="240">
            @php
            $socials = [
            ['facebook','1877F2','#'],
            ['instagram','E4405F','#'],
            ['x','ffffff','#'],
            ['github','ffffff','#'],
            ['telegram','26A5E4','#'],
            ['tiktok','ffffff','#'],
            ];
            @endphp

            @foreach($socials as [$slug,$color,$link])
            <a href="{{ $link }}" target="_blank"
                class="w-11 h-11 flex items-center justify-center rounded-full bg-white/5 border border-white/10 hover:bg-white/10 backdrop-blur transition group">
                <img src="https://cdn.simpleicons.org/{{ $slug }}/{{ $color }}"
                    class="w-5 h-5 group-hover:scale-110 transition" alt="{{ $slug }}">
            </a>
            @endforeach
        </div>
    </div>

    <!-- ANIMASI REVEAL -->
    <style>
        .reveal {
            opacity: 0;
            transform: translateY(12px) scale(.98);
            transition: opacity .6s ease, transform .6s ease
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none
        }
    </style>
    <script>
        (function() {
            const els = document.querySelectorAll('#contact .reveal');
            const io = new IntersectionObserver(e => {
                e.forEach(x => {
                    if (x.isIntersecting) {
                        x.target.classList.add('is-visible');
                        io.unobserve(x.target);
                    }
                })
            }, {
                threshold: .15
            });
            els.forEach((el, i) => {
                el.style.transitionDelay = (el.dataset.delay || i * 100) + 'ms';
                io.observe(el);
            });
        })();
    </script>
</section>