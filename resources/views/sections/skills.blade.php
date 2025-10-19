<section id="skills" class="relative isolate py-24 bg-black text-white overflow-hidden">
    <!-- Glow -->
    <div aria-hidden="true" class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full bg-indigo-500/10 blur-[120px]"></div>

    <div class="max-w-7xl mx-auto px-6">
        <!-- Heading -->
        <div class="text-center mb-14">
            <span class="inline-flex items-center gap-2 text-xs tracking-widest uppercase text-gray-300/80">
                <span class="w-6 h-[1px] bg-white/20"></span>
                Keahlian Utama
                <span class="w-6 h-[1px] bg-white/20"></span>
            </span>
            <h2 class="mt-3 text-4xl md:text-5xl font-extrabold tracking-tight">Tools & Teknologi yang Saya Kuasai</h2>
            <p class="mt-4 max-w-2xl mx-auto text-gray-300 text-sm md:text-base">
                Kombinasi teknologi web, mobile, UI, dan machine learning—ditambah ekosistem Microsoft.
            </p>
        </div>

        @php
        // Map skill => icon
        // - Devicon pakai 'dev:' => render <i class="..."></i>
        // - Simple Icons pakai 'si:' => render <img src="https://cdn.simpleicons.org/{slug}/{color}">
        $skills = [
        ['label'=>'HTML', 'icon'=>'dev:devicon-html5-plain colored'],
        ['label'=>'CSS', 'icon'=>'dev:devicon-css3-plain colored'],
        ['label'=>'JavaScript', 'icon'=>'dev:devicon-javascript-plain colored'],
        ['label'=>'PHP', 'icon'=>'dev:devicon-php-plain colored'],
        ['label'=>'Laravel', 'icon'=>'dev:devicon-laravel-plain colored'],
        ['label'=>'TailwindCSS', 'icon'=>'dev:devicon-tailwindcss-plain colored'],
        ['label'=>'React', 'icon'=>'dev:devicon-react-original colored'],
        ['label'=>'React Native', 'icon'=>'dev:devicon-react-original colored'],
        ['label'=>'MySQL', 'icon'=>'dev:devicon-mysql-plain colored'],

        // REST API: Devicon tidak punya 'api'; gunakan Postman (Devicon) atau OpenAPI (Simple Icons)
        ['label'=>'REST API (Postman)', 'icon'=>'dev:devicon-postman-plain colored'],
        // Atau kalau mau OpenAPI:
        // ['label'=>'REST API (OpenAPI)', 'icon'=>'si:openapiinitiative'],

        ['label'=>'Git/GitHub', 'icon'=>'dev:devicon-github-original'],
        // Google Colab: pakai Simple Icons (slug: googlecolab)
        ['label'=>'Google Colab', 'icon'=>'si:googlecolab'],

        // Microsoft generic: Devicon microsoft/win8; Office apps via Simple Icons
        ['label'=>'Microsoft (Windows)', 'icon'=>'dev:devicon-windows8-original'],
        ['label'=>'Microsoft Word', 'icon'=>'si:microsoftword'],
        ['label'=>'Microsoft Excel', 'icon'=>'si:microsoftexcel'],
        ['label'=>'Microsoft PowerPoint', 'icon'=>'si:microsoftpowerpoint'],
        // Microsoft Azure (kalau perlu)
        // ['label'=>'Microsoft Azure', 'icon'=>'dev:devicon-azure-plain colored'],
        ];
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($skills as $i => $s)
            @php
            $delay = ($i % 8) * 60;
            [$prefix, $value] = explode(':', $s['icon'], 2);
            @endphp

            <div class="group reveal relative rounded-xl border border-white/10 bg-white/5 p-5 text-center backdrop-blur shadow
                    transition hover:border-yellow-400/30 hover:bg-white/10"
                data-delay="{{ $delay }}">
                {{-- Icon --}}
                @if($prefix === 'dev')
                <i class="{{ $value }} text-4xl mb-4 block"></i>
                @else
                {{-- Simple Icons SVG via CDN; warna putih (#ffffff). Ganti hex jika mau --}}
                <img
                    src="https://cdn.simpleicons.org/{{ $value }}/ffffff"
                    alt="{{ $s['label'] }} icon"
                    class="w-10 h-10 mx-auto mb-4 opacity-90"
                    loading="lazy"
                    onerror="
                this.onerror=null;
                this.src='https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/{{ $value }}.svg';
                this.style.filter='invert(1)';   // jadikan putih 
                
                ">

                @endif

                <p class="font-medium text-gray-200 group-hover:text-white tracking-wide">
                    {{ $s['label'] }}
                </p>
            </div>
            @endforeach
        </div>

        <div class="mt-10 text-center text-sm text-gray-400">
            Fokus pada <span class="text-white font-medium">performansi & pengalaman pengguna</span>.
        </div>
    </div>

    <!-- Reveal CSS -->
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

    <!-- IntersectionObserver -->
    <script>
        (function() {
            const cards = document.querySelectorAll('#skills .reveal');
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                })
            }, {
                threshold: .15
            });
            cards.forEach((card, idx) => {
                card.style.transitionDelay = (card.dataset.delay || 0) + 'ms';
                io.observe(card);
            });
        })();
    </script>
</section>