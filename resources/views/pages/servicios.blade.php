@extends('layouts.app')

@section('title', 'Servicios IT, Consultoría IA y Automatización Enterprise')

@push('meta')
    <meta property="og:description" content="Consultoría e implementación de IA y automatización para empresas, desarrollo Laravel a medida, Middleware B2B y plataformas SaaS. Ingeniería de precisión desde 1996.">
    <meta name="twitter:description" content="Consultoría e implementación de IA y automatización para empresas, desarrollo Laravel a medida y sistemas críticos de negocio.">
@endpush

@section('content')
    <!-- Header Page B/N -->
    <header class="bg-black pt-40 pb-20 relative overflow-hidden text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <h1 class="text-6xl font-black text-white tracking-tighter uppercase mb-4">SOLUCIONES</h1>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto font-light italic">Tres décadas transformando infraestructuras críticas e impulsando la automatización con IA.</p>
        </div>
    </header>

    <!-- Services Section B/N -->
    <section class="py-24 lg:py-32 bg-white border-b border-brand-dark/5">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-12">
            <!-- Featured Service: Consultoría IA & Automatización Empresarial (Spec-022) -->
            <div class="bg-brand-dark text-white border border-brand-dark p-8 lg:p-14 relative overflow-hidden">
                <div class="absolute inset-0 opacity-[0.06] pointer-events-none" style="background-image: radial-gradient(#fff 0.5px, transparent 0.5px); background-size: 20px 20px;"></div>

                <div class="relative z-10 space-y-10">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 border-b border-white/10 pb-10">
                        <div class="space-y-4 max-w-2xl">
                            <div class="flex items-center gap-4">
                                <span class="text-[10px] font-mono uppercase tracking-[0.3em] text-white/50">01 // Línea Estratégica · Destacado</span>
                                <div class="h-px w-12 bg-white/20"></div>
                            </div>
                            <h2 class="text-3xl md:text-5xl font-black tracking-tighter uppercase leading-[0.95]">
                                CONSULTORÍA IA &amp; <br>
                                <span class="text-white/50">AUTOMATIZACIÓN EMPRESARIAL</span>
                            </h2>
                            <p class="text-white/75 text-base leading-relaxed font-sans">
                                Implementamos inteligencia artificial práctica, segura y orientada a retorno real en empresas y pymes. Eliminamos tareas manuales repetitivas y conectamos sus procesos sin exponer sus datos corporativos.
                            </p>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('contacto') }}" class="inline-block px-8 py-4 bg-white text-brand-dark text-[10px] font-mono font-bold uppercase tracking-[0.25em] hover:bg-white/90 transition-all">
                                Evaluar Proyecto IA →
                            </a>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="border border-white/10 bg-white/5 p-6 lg:p-8 space-y-4">
                            <span class="text-[10px] font-mono uppercase tracking-[0.25em] text-white/50">01.A // Privacidad &amp; Cumplimiento</span>
                            <h3 class="text-xl font-bold tracking-tight uppercase">IA Segura &amp; Cerebro Corporativo</h3>
                            <p class="text-sm text-white/70 leading-relaxed font-sans">
                                Despliegue de entornos de IA privados (corporativos o 100% locales) adaptados al RGPD para consultar documentación interna, generar informes y asistir a su equipo sin fuga de información sensible.
                            </p>
                        </div>

                        <div class="border border-white/10 bg-white/5 p-6 lg:p-8 space-y-4">
                            <span class="text-[10px] font-mono uppercase tracking-[0.25em] text-white/50">01.B // Retorno Rápido Pymes</span>
                            <h3 class="text-xl font-bold tracking-tight uppercase">Automatización Pragmática para Pymes</h3>
                            <p class="text-sm text-white/70 leading-relaxed font-sans">
                                Pequeños desarrollos ágiles y competitivos en coste: agentes inteligentes, procesamiento automático de documentos y flujos conectados a su correo, CRM o ERP que ahorran horas desde la primera semana.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-8 gap-y-3 pt-4 border-t border-white/10 text-[10px] font-mono uppercase tracking-[0.2em] text-white/50">
                        <span class="text-white">IA Privada RGPD</span>
                        <span>Agentes &amp; Flujos</span>
                        <span>Integración ERP / CRM</span>
                        <span>Despliegue Ágil Pymes</span>
                    </div>
                </div>
            </div>

            <!-- Core Engineering Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8">
                <!-- Service 1: Laravel & APIs -->
                <div class="group p-8 border border-brand-dark/5 hover:border-brand-dark transition-all duration-500">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center mb-8">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-6 tracking-tighter uppercase">ERPs A MEDIDA (LARAVEL)</h3>
                    <p class="text-brand-dark/60 text-sm mb-8 leading-relaxed font-sans">Desarrollamos el cerebro de su negocio. Transformamos complejas normativas (ej. distribución farmacéutica) en software limpio y escalable con el framework Laravel.</p>
                    <ul class="space-y-3 text-[9px] font-mono uppercase tracking-[0.2em] text-[#706f6c]">
                        <li class="flex items-center gap-2 underline underline-offset-4 decoration-brand-dark/10 text-brand-dark">Arquitectura TALL</li>
                        <li class="flex items-center gap-2">Lógica de Negocio</li>
                        <li class="flex items-center gap-2">Trazabilidad Total</li>
                    </ul>
                </div>

                <!-- Service 2: Middleware B2B -->
                <div class="group p-8 border border-brand-dark/5 hover:border-brand-dark transition-all duration-500">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center mb-8">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-6 tracking-tighter uppercase">MIDDLEWARE B2B</h3>
                    <p class="text-brand-dark/60 text-sm mb-8 leading-relaxed font-sans">El puente de sincronización que le falta. Conectamos e-commerces (Magento) con su ERP (Microsoft Dynamics) eliminando los trabajos manuales.</p>
                    <ul class="space-y-3 text-[9px] font-mono uppercase tracking-[0.2em] text-[#706f6c]">
                        <li class="flex items-center gap-2 text-brand-dark font-bold">API Syncing</li>
                        <li class="flex items-center gap-2">Manejo de Colas masivas</li>
                        <li class="flex items-center gap-2">Integración de Sistemas</li>
                    </ul>
                </div>

                <!-- Service 3: SaaS Productization -->
                <div class="group p-8 border border-brand-dark/5 hover:border-brand-dark transition-all duration-500">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center mb-8">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a2 2 0 01-2-2V5a2 2 0 012-2h4z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-6 tracking-tighter uppercase">PRODUCTIZACIÓN SAAS</h3>
                    <p class="text-brand-dark/60 text-sm mb-8 leading-relaxed font-sans">Convertimos sus herramientas internas en plataformas marca blanca o SaaS comercializables, abriendo nuevas líneas de ingresos para su empresa.</p>
                    <ul class="space-y-3 text-[9px] font-mono uppercase tracking-[0.2em] text-[#706f6c]">
                        <li class="flex items-center gap-2 text-brand-dark font-bold underline underline-offset-4 decoration-brand-dark/10">Multi-tenant Architecture</li>
                        <li class="flex items-center gap-2">Cloud Deployment</li>
                        <li class="flex items-center gap-2">Alta Disponibilidad</li>
                    </ul>
                </div>

                <!-- Service 4: Rescate de Software -->
                <div class="group p-8 border border-brand-dark/5 hover:border-brand-dark transition-all duration-500">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center mb-8">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-6 tracking-tighter uppercase">RESCATE & SDD</h3>
                    <p class="text-brand-dark/60 text-sm mb-8 leading-relaxed font-sans">Modernizamos infraestructura legacy crítica. Usamos la rigurosa metodología Spec-Driven Development (SDD) para llevar su software obsoleto a ecosistemas seguros.</p>
                    <ul class="space-y-3 text-[9px] font-mono uppercase tracking-[0.2em] text-[#706f6c]">
                        <li class="flex items-center gap-2 text-brand-dark font-bold underline underline-offset-4 decoration-brand-dark/10">Legacy to Laravel</li>
                        <li class="flex items-center gap-2">Metodología SDD</li>
                        <li class="flex items-center gap-2">Refactorización</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Ecosistema de Servicios Satélite (Spec-022) -->
    <x-satellite-ecosystem section-number="02" background="bg-corporate-light" />

    <!-- CTA Final B/N -->
    <section class="py-32 bg-white border-t border-black/5">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-5xl font-black tracking-tighter mb-8 italic">¿NECESTA UN ANÁLISIS?</h2>
            <div class="mt-12">
                <a href="{{ route('contacto') }}" class="inline-block px-12 py-5 bg-black text-white text-sm font-black uppercase tracking-widest hover:bg-gray-900 transition-all">
                    Solicitar Consultoría Gratuita
                </a>
            </div>
        </div>
    </section>
@endsection
