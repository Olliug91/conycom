@props([
    'sectionNumber' => '03',
    'background' => 'bg-white',
])

@php
    $satellites = config('corporate.satellites', []);
@endphp

<section {{ $attributes->merge(['class' => "py-24 {$background} border-b border-brand-dark/5"]) }} id="ecosistema-satelite">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-6 border-b border-brand-dark/10 pb-12">
            <div class="space-y-4">
                <span class="text-[10px] font-mono uppercase tracking-[0.4em] text-[#706f6c]">
                    {{ $sectionNumber }} // Ecosistema Satélite
                </span>
                <h2 class="text-4xl md:text-6xl font-bold tracking-tighter leading-none uppercase text-brand-dark">
                    PLATAFORMAS <br>
                    <span class="text-[#706f6c]">&amp; VERTICALES.</span>
                </h2>
            </div>
            <p class="text-brand-dark/60 font-sans text-sm max-w-md md:text-right leading-relaxed">
                Además de nuestra consultoría e ingeniería a medida, operamos un ecosistema de servicios satélite y productos SaaS especializados con identidad propia, respaldados por la infraestructura de Conycom.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-px bg-brand-dark/10 border border-brand-dark/10">
            @foreach($satellites as $satellite)
                @php
                    $href = $satellite['external']
                        ? $satellite['url']
                        : route($satellite['route']);
                @endphp

                <a
                    href="{{ $href }}"
                    @if($satellite['external']) target="_blank" rel="noopener noreferrer" @endif
                    class="bg-white p-8 lg:p-10 group hover:bg-brand-dark transition-all duration-500 flex flex-col justify-between min-h-[340px]"
                >
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-8">
                            <span class="text-[9px] font-mono px-2 py-1 border border-brand-dark/15 text-[#706f6c] group-hover:text-white/60 group-hover:border-white/20 transition-colors uppercase tracking-widest">
                                {{ $satellite['code'] }} · {{ $satellite['badge'] }}
                            </span>
                            <span class="text-brand-dark/40 group-hover:text-white transition-colors shrink-0">
                                @if($satellite['external'])
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                @endif
                            </span>
                        </div>

                        <p class="text-[10px] font-mono uppercase tracking-[0.2em] text-[#706f6c] group-hover:text-white/50 transition-colors mb-2">
                            {{ $satellite['tagline'] }}
                        </p>

                        <h3 class="text-2xl font-black tracking-tighter uppercase text-brand-dark group-hover:text-white transition-colors mb-4">
                            {{ $satellite['name'] }}
                        </h3>

                        <p class="text-sm text-brand-dark/70 group-hover:text-white/75 transition-colors leading-relaxed font-sans mb-8">
                            {{ $satellite['description'] }}
                        </p>
                    </div>

                    <div class="pt-6 border-t border-brand-dark/10 group-hover:border-white/10 transition-colors space-y-4">
                        <div class="flex flex-wrap gap-3">
                            @foreach($satellite['tags'] as $tag)
                                <span class="text-[9px] font-mono uppercase tracking-widest text-[#706f6c] group-hover:text-white/50 transition-colors">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between text-[10px] font-mono uppercase tracking-widest text-brand-dark group-hover:text-white transition-colors">
                            <span>{{ $satellite['display_url'] }}</span>
                            <span>{{ $satellite['external'] ? '↗' : '→' }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
