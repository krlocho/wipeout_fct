<!DOCTYPE html> {{-- HTML5 standard doctype --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"> {{-- Language and smooth scrolling root --}}
<head> {{-- Head metadata --}}
    <meta charset="utf-8"> {{-- Character encoding --}}
    <meta name="viewport" content="width=device-width, initial-scale=1"> {{-- Viewport settings for mobile responsiveness --}}
    <title>Wipeout — Software para Talleres de Surf y Shapers</title> {{-- Authentic page title --}}
    <meta name="description" content="Gestión operativa de toques y tablas de surf. Recepción rápida, orden física con código QR y seguimiento online para clientes."> {{-- Meta description --}}
    <link rel="preconnect" href="https://fonts.googleapis.com"> {{-- Preconnect Google Fonts --}}
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> {{-- Preconnect Google Fonts static --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"> {{-- Pacific Heritage typography bundle --}}
    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Vite asset pipeline loader --}}
    <style> {{-- Custom design tokens and Vulcano scoop card geometry --}}
        .font-heritage { font-family: 'Oswald', 'Impact', sans-serif; letter-spacing: 0.03em; } {{-- Display condensed font --}}
        .font-mono-tech { font-family: 'Space Mono', monospace; } {{-- Technical mono font --}}
        .font-sans-modern { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; } {{-- Clean sans body font --}}
        .scoop-corner-right { position: relative; background: #EDE8DE; border-top-left-radius: 2.5rem; border-top-right-radius: 0; border-bottom-right-radius: 0; } {{-- Flush right cutout card --}}
        .scoop-corner-right::after { content: ''; position: absolute; bottom: 0; left: -2.5rem; width: 2.5rem; height: 2.5rem; background: transparent; border-bottom-right-radius: 2.5rem; box-shadow: 1.25rem 1.25rem 0 1.25rem #EDE8DE; pointer-events: none; } {{-- Concave bottom-left transition curve --}}
    </style> {{-- Close style block --}}
</head> {{-- Close head --}}
<body class="bg-[#EDE8DE] text-[#1B1D1F] font-sans-modern antialiased selection:bg-[#1B1D1F] selection:text-[#EDE8DE]"> {{-- Kraft paper canvas background --}}
    <div class="max-w-6xl mx-auto p-2 sm:p-5 space-y-14"> {{-- Main centered page container --}}

        <section class="relative rounded-3xl overflow-hidden shadow-2xl border-2 border-[#1B1D1F] min-h-[640px] flex flex-col justify-between bg-[#1B1D1F]"> {{-- Hero section Vulcano x Pacific Heritage --}}
            <div class="absolute inset-0 overflow-hidden"> {{-- Background media wrapper --}}
                <video autoplay muted loop playsinline class="w-full h-full object-cover" poster="https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=2000&q=80"> {{-- Looping ocean video with poster fallback --}}
                    <source src="https://assets.mixkit.co/videos/preview/mixkit-slow-motion-of-crystal-clear-ocean-waves-42878-large.mp4" type="video/mp4"> {{-- Video source --}}
                </video> {{-- Close video --}}
                <div class="absolute inset-0 bg-gradient-to-t from-[#1B1D1F]/90 via-[#1B1D1F]/40 to-[#1B1D1F]/65 pointer-events-none"></div> {{-- Charcoal vertical gradient overlay --}}
                <div class="absolute inset-0 bg-gradient-to-r from-[#1B1D1F]/85 via-[#1B1D1F]/35 to-transparent pointer-events-none"></div> {{-- Charcoal horizontal gradient overlay --}}
            </div> {{-- Close background media wrapper --}}

            <header class="relative z-20 pt-5 px-4 sm:px-8"> {{-- Floating pill navbar --}}
                <div class="flex items-center justify-between gap-4"> {{-- Navbar flex row --}}
                    <a href="{{ route('welcome') }}" class="flex items-center gap-2.5 group"> {{-- Brand logo link --}}
                        <div class="w-9 h-9 rounded-lg bg-[#D48B28] text-[#1B1D1F] flex items-center justify-center font-heritage font-extrabold text-base shadow-lg border border-[#1B1D1F] group-hover:bg-[#B8432F] group-hover:text-[#EDE8DE] transition">W</div> {{-- Square brand mark --}}
                        <div> {{-- Brand text stack --}}
                            <span class="text-xl sm:text-2xl font-black font-heritage tracking-wider text-[#EDE8DE] uppercase block leading-none">WIPEOUT</span> {{-- Wordmark --}}
                            <span class="text-[9px] font-mono-tech tracking-widest text-[#D48B28] uppercase font-bold">CRAFT GARAGE // DING REPAIR</span> {{-- Descriptor --}}
                        </div> {{-- Close text stack --}}
                    </a> {{-- Close brand link --}}

                    <nav class="hidden md:flex items-center bg-[#EDE8DE]/95 backdrop-blur-md px-2 py-1.5 rounded-full shadow-lg border border-[#D5CEBF] text-xs font-semibold text-[#1B1D1F]"> {{-- Frosted pill menu --}}
                        <a href="#producto" class="px-4 py-1.5 rounded-full bg-[#1B1D1F] text-[#EDE8DE] shadow-sm font-bold transition">Producto</a> {{-- Product link --}}
                        <a href="#flujo" class="px-3.5 py-1.5 rounded-full hover:bg-[#D5CEBF]/50 transition">Cómo funciona</a> {{-- Workflow link --}}
                        <a href="#precios" class="px-3.5 py-1.5 rounded-full hover:bg-[#D5CEBF]/50 transition">Precios</a> {{-- Pricing link --}}
                        <a href="#talleres" class="px-3.5 py-1.5 rounded-full hover:bg-[#D5CEBF]/50 transition">Talleres</a> {{-- Workshops link --}}
                    </nav> {{-- Close pill menu --}}

                    <div class="flex items-center gap-2"> {{-- Auth action pills --}}
                        @auth {{-- Authenticated user actions --}}
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-full bg-[#2C4A3E] hover:bg-[#D48B28] hover:text-[#1B1D1F] text-[#EDE8DE] text-xs font-bold transition shadow-md border border-[#EDE8DE]/20">Mi Taller →</a> {{-- Dashboard button --}}
                        @else {{-- Guest actions --}}
                            <a href="{{ route('login') }}" class="hidden sm:inline-block px-4 py-2 rounded-full bg-[#EDE8DE]/90 hover:bg-[#EDE8DE] text-[#1B1D1F] text-xs font-bold transition shadow">Entrar</a> {{-- Login button --}}
                            @if (Route::has('register')) {{-- Register route check --}}
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-[#2C4A3E] hover:bg-[#D48B28] hover:text-[#1B1D1F] text-[#EDE8DE] text-xs font-bold transition shadow-md border border-[#EDE8DE]/20">Empezar Gratis</a> {{-- Register button --}}
                            @endif {{-- Close register check --}}
                        @endauth {{-- Close auth check --}}
                    </div> {{-- Close auth actions --}}
                </div> {{-- Close navbar flex row --}}
            </header> {{-- Close floating pill navbar --}}

            <div class="relative z-20 px-4 sm:px-8 pt-10 sm:pt-14 grid lg:grid-cols-12 gap-8 items-end"> {{-- Hero grid --}}
                <div class="lg:col-span-7 pb-10 sm:pb-12 space-y-5"> {{-- Left SaaS value proposition column --}}
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#1B1D1F]/80 backdrop-blur-md border border-[#D48B28]/50 text-[#D48B28] text-xs font-mono-tech font-bold uppercase tracking-wider"> {{-- Category pill --}}
                        <span class="w-2 h-2 rounded-full bg-[#B8432F]"></span> {{-- Beacon red dot --}}
                        SAAS DE GESTIÓN PARA DING REPAIR & SHAPING BAYS {{-- Badge text --}}
                    </div> {{-- Close category pill --}}

                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black font-heritage uppercase tracking-tight text-[#EDE8DE] leading-[1.05] drop-shadow-lg"> {{-- Main headline --}}
                        ORGANIZA TU TALLER.<br> {{-- Line 1 --}}
                        <span class="text-[#D48B28]">MENOS TELÉFONO</span>, MÁS RESINA. {{-- Line 2 --}}
                    </h1> {{-- Close headline --}}

                    <p class="text-sm sm:text-base text-[#EDE8DE]/90 max-w-xl leading-relaxed"> {{-- Value proposition copy --}}
                        La plataforma todo-en-uno para talleres de reparación de tablas. Da de alta toques en 30 segundos, imprime resguardos con código QR, controla tus potros en Kanban y avisa por WhatsApp con un clic. {{-- Copy text --}}
                    </p> {{-- Close copy --}}

                    <div class="flex flex-wrap items-center gap-3 pt-1"> {{-- CTA buttons row --}}
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-full bg-[#D48B28] hover:bg-[#B8432F] hover:text-[#EDE8DE] text-[#1B1D1F] font-heritage uppercase font-black text-sm tracking-wider shadow-xl transition flex items-center gap-2"> {{-- Primary CTA --}}
                            <span>Crear Cuenta Gratis (5 tablas/mes)</span> {{-- CTA text --}}
                            <span>→</span> {{-- Arrow --}}
                        </a> {{-- Close primary CTA --}}
                        <a href="#producto" class="px-5 py-3 rounded-full bg-[#2C4A3E]/90 hover:bg-[#2C4A3E] text-[#EDE8DE] backdrop-blur-md border border-[#EDE8DE]/25 font-bold text-xs transition">Ver Panel de Taller</a> {{-- Secondary CTA --}}
                    </div> {{-- Close CTA row --}}

                    <div class="pt-2 flex flex-wrap items-center gap-4 text-[11px] font-mono-tech text-[#D5CEBF]"> {{-- Trust micro-checks --}}
                        <span>✓ Sin tarjeta de crédito</span> {{-- Check 1 --}}
                        <span>✓ Etiquetas QR listas para imprimir</span> {{-- Check 2 --}}
                        <span>✓ Fotos de daño desde el móvil</span> {{-- Check 3 --}}
                    </div> {{-- Close trust checks --}}
                </div> {{-- Close left column --}}

                <div id="rastreo" class="lg:col-span-5 flex justify-end -mr-4 sm:-mr-8"> {{-- Flush right Vulcano-style card --}}
                    <div class="scoop-corner-right w-full max-w-md p-6 sm:p-7 pr-6 sm:pr-9 shadow-2xl space-y-4 text-[#1B1D1F]"> {{-- Cutout card inner --}}
                        <div class="flex items-center justify-between border-b border-[#1B1D1F]/20 pb-2.5"> {{-- Card header --}}
                            <span class="text-[10px] font-mono-tech font-bold tracking-widest text-[#B8432F] uppercase">// PORTAL PÚBLICO DEL SURFISTA</span> {{-- Tag --}}
                            <span class="text-[10px] font-mono-tech text-[#2C4A3E] font-bold uppercase">CERO LLAMADAS</span> {{-- Right tag --}}
                        </div> {{-- Close card header --}}

                        <p class="text-xs sm:text-sm text-[#1B1D1F] leading-relaxed font-medium"> {{-- Narrative copy --}}
                            Tus clientes dejan de escribirte <em>"¿cómo va mi tabla?"</em> en mitad de una laminada. Escanean su resguardo y ven el estado real al instante. {{-- Copy text --}}
                        </p> {{-- Close narrative --}}

                        <div class="bg-[#F7F4EC] p-3.5 rounded-2xl border border-[#1B1D1F] shadow-sm space-y-2"> {{-- Tracking search box --}}
                            <div class="flex items-center justify-between"> {{-- Box label row --}}
                                <span class="text-[10px] font-mono-tech font-bold uppercase text-[#1B1D1F]/70">Comprobar estado de orden</span> {{-- Label --}}
                                <span class="text-[9px] font-mono-tech font-bold px-1.5 py-0.5 rounded bg-[#2C4A3E] text-[#EDE8DE]">LIVE QR</span> {{-- Live badge --}}
                            </div> {{-- Close label row --}}
                            <form method="GET" action="{{ route('reparaciones.track') }}" class="flex gap-2"> {{-- Tracking search form --}}
                                <input type="text" name="code" placeholder="Ej. WP-DEMO01" required class="flex-1 font-mono-tech text-xs px-3 py-1.5 rounded-lg bg-[#EDE8DE] border border-[#D5CEBF] text-[#1B1D1F] uppercase font-bold tracking-wider focus:border-[#1B1D1F] focus:ring-0" /> {{-- Tracking code input --}}
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#1B1D1F] hover:bg-[#D48B28] hover:text-[#1B1D1F] text-[#EDE8DE] text-xs font-bold uppercase tracking-wider transition shrink-0">Rastrear</button> {{-- Submit button --}}
                            </form> {{-- Close form --}}
                            <div class="text-[10px] text-[#1B1D1F]/80 flex justify-between pt-0.5 font-mono-tech"> {{-- Demo shortcut row --}}
                                <a href="{{ route('reparaciones.track', ['code' => 'WP-DEMO01']) }}" class="underline hover:text-[#B8432F]">Probar con WP-DEMO01 →</a> {{-- Demo link --}}
                                <span class="font-bold text-[#D48B28]">CURANDO EPOXY</span> {{-- Status sample --}}
                            </div> {{-- Close demo row --}}
                        </div> {{-- Close search box --}}

                        <a href="#producto" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1B1D1F] hover:text-[#B8432F] transition border-b-2 border-[#1B1D1F] pb-0.5 font-heritage uppercase tracking-wider"> {{-- Anchor link --}}
                            <span>Explorar todas las herramientas</span> {{-- Text --}}
                            <span>↓</span> {{-- Down arrow --}}
                        </a> {{-- Close anchor link --}}
                    </div> {{-- Close cutout card --}}
                </div> {{-- Close right column --}}
            </div> {{-- Close hero grid --}}
        </section> {{-- Close hero section --}}

        <section class="py-3 border-y border-[#D5CEBF] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs"> {{-- Coastal workshops social proof bar --}}
            <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#1B1D1F]/70 font-bold">Diseñado junto a talleres y shapers reales de la costa:</span> {{-- Label --}}
            <div class="flex flex-wrap items-center justify-center gap-5 font-heritage uppercase tracking-wider text-sm text-[#1B1D1F]/75"> {{-- Names list --}}
                <span>ZARAUTZ DING LAB</span> {{-- Workshop 1 --}}
                <span>·</span> {{-- Dot --}}
                <span>SOPELANA SURF CRAFT</span> {{-- Workshop 2 --}}
                <span>·</span> {{-- Dot --}}
                <span>MUNDAKA RESIN BAY</span> {{-- Workshop 3 --}}
                <span>·</span> {{-- Dot --}}
                <span>SOMO BOARD HOSPITAL</span> {{-- Workshop 4 --}}
            </div> {{-- Close names list --}}
        </section> {{-- Close social proof bar --}}

        <section id="producto" class="space-y-6"> {{-- SaaS product showcase section --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4"> {{-- Section header --}}
                <div> {{-- Title col --}}
                    <span class="text-[11px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// EL PANEL DEL TALLER</span> {{-- Section tag --}}
                    <h2 class="text-2xl sm:text-4xl font-black font-heritage uppercase text-[#1B1D1F] mt-1">Controla cada tabla desde el potro hasta el agua</h2> {{-- Title --}}
                </div> {{-- Close title col --}}
                <p class="text-xs sm:text-sm text-[#1B1D1F]/80 max-w-md">Adiós a los post-its pegados en la pared y libretas manchadas de catalizador. Visualiza en una pantalla qué tablas entran, cuáles secan y cuáles están listas para cobrar.</p> {{-- Subtitle --}}
            </div> {{-- Close section header --}}

            <div class="bg-[#1B1D1F] text-[#EDE8DE] rounded-3xl border-2 border-[#1B1D1F] shadow-2xl overflow-hidden"> {{-- App window showcase --}}
                <div class="bg-[#141618] px-5 py-3 border-b border-[#EDE8DE]/10 flex flex-wrap items-center justify-between gap-3"> {{-- Window top bar --}}
                    <div class="flex items-center gap-2"> {{-- Traffic light dots --}}
                        <span class="w-3 h-3 rounded-full bg-[#B8432F]"></span> {{-- Red dot --}}
                        <span class="w-3 h-3 rounded-full bg-[#D48B28]"></span> {{-- Amber dot --}}
                        <span class="w-3 h-3 rounded-full bg-[#2C4A3E]"></span> {{-- Green dot --}}
                        <span class="ml-3 text-[11px] font-mono-tech text-[#D5CEBF]">wipeout.surf/reparaciones/tablero</span> {{-- URL bar --}}
                    </div> {{-- Close dots --}}
                    <span class="px-2.5 py-1 rounded bg-[#2C4A3E] text-[#EDE8DE] font-mono-tech text-[11px] font-bold">+ Nueva Recepción (30s)</span> {{-- Action pill --}}
                </div> {{-- Close window top bar --}}

                <div class="p-5 sm:p-7 space-y-6"> {{-- Window inner content --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3"> {{-- KPI strip --}}
                        <div class="bg-[#141618] p-3.5 rounded-2xl border border-[#EDE8DE]/10"> {{-- KPI 1 --}}
                            <span class="text-[10px] font-mono-tech text-[#D5CEBF] uppercase">En Potros Hoy</span> {{-- Label --}}
                            <strong class="block text-2xl font-heritage text-[#EDE8DE] mt-0.5">14 Tablas</strong> {{-- Value --}}
                        </div> {{-- Close KPI 1 --}}
                        <div class="bg-[#141618] p-3.5 rounded-2xl border border-[#D48B28]/40"> {{-- KPI 2 --}}
                            <span class="text-[10px] font-mono-tech text-[#D48B28] uppercase">Curando Resina</span> {{-- Label --}}
                            <strong class="block text-2xl font-heritage text-[#D48B28] mt-0.5">5 Tablas</strong> {{-- Value --}}
                        </div> {{-- Close KPI 2 --}}
                        <div class="bg-[#141618] p-3.5 rounded-2xl border border-[#2C4A3E]"> {{-- KPI 3 --}}
                            <span class="text-[10px] font-mono-tech text-[#EDE8DE] uppercase">Listas / Avisadas</span> {{-- Label --}}
                            <strong class="block text-2xl font-heritage text-[#EDE8DE] mt-0.5">6 Tablas</strong> {{-- Value --}}
                        </div> {{-- Close KPI 3 --}}
                        <div class="bg-[#141618] p-3.5 rounded-2xl border border-[#EDE8DE]/10"> {{-- KPI 4 --}}
                            <span class="text-[10px] font-mono-tech text-[#D5CEBF] uppercase">Facturación Mes</span> {{-- Label --}}
                            <strong class="block text-2xl font-heritage text-[#EDE8DE] mt-0.5">2.840 €</strong> {{-- Value --}}
                        </div> {{-- Close KPI 4 --}}
                    </div> {{-- Close KPI strip --}}

                    <div class="grid md:grid-cols-3 gap-4"> {{-- Kanban 3 columns preview --}}
                        <div class="bg-[#141618] rounded-2xl p-4 border border-[#B8432F]/50 space-y-3"> {{-- Col 1 --}}
                            <div class="flex items-center justify-between text-xs font-bold text-[#B8432F] uppercase font-mono-tech pb-2 border-b border-[#EDE8DE]/10"> {{-- Col 1 header --}}
                                <span>1. Diagnóstico</span> {{-- Title --}}
                                <span class="bg-[#B8432F] text-[#EDE8DE] px-2 py-0.5 rounded text-[10px]">4</span> {{-- Count --}}
                            </div> {{-- Close header --}}
                            <div class="bg-[#1B1D1F] p-3 rounded-xl border border-[#B8432F]/40 text-xs space-y-1.5"> {{-- Card 1 --}}
                                <div class="flex justify-between font-mono-tech text-[10px] text-[#B8432F]"><span>#WP-0912</span><span>URGENTE SWELL</span></div> {{-- Top meta --}}
                                <strong class="block text-[#EDE8DE] text-sm">Lost Sub Driver · 5'10"</strong> {{-- Board --}}
                                <p class="text-[11px] text-[#D5CEBF]">Golpe seco en el canto derecho con entrada de agua.</p> {{-- Description --}}
                                <div class="pt-2 border-t border-[#EDE8DE]/10 flex justify-between items-center text-[11px]"><span class="text-[#D5CEBF]">Mikel E.</span><span class="font-bold text-[#D48B28]">Pasar a Fibra →</span></div> {{-- Footer --}}
                            </div> {{-- Close card 1 --}}
                        </div> {{-- Close Col 1 --}}

                        <div class="bg-[#141618] rounded-2xl p-4 border border-[#D48B28]/50 space-y-3"> {{-- Col 2 --}}
                            <div class="flex items-center justify-between text-xs font-bold text-[#D48B28] uppercase font-mono-tech pb-2 border-b border-[#EDE8DE]/10"> {{-- Col 2 header --}}
                                <span>2. Fibra & Curado</span> {{-- Title --}}
                                <span class="bg-[#D48B28] text-[#1B1D1F] px-2 py-0.5 rounded text-[10px]">5</span> {{-- Count --}}
                            </div> {{-- Close header --}}
                            <div class="bg-[#1B1D1F] p-3 rounded-xl border border-[#D48B28]/40 text-xs space-y-1.5"> {{-- Card 2 --}}
                                <div class="flex justify-between font-mono-tech text-[10px] text-[#D48B28]"><span>#WP-7821</span><span>EPOXY 4OZ</span></div> {{-- Top meta --}}
                                <strong class="block text-[#EDE8DE] text-sm">Pukas Tasty Treat · 5'11"</strong> {{-- Board --}}
                                <p class="text-[11px] text-[#D5CEBF]">Cajetín FCS II reconstruido. Secando en lámpara.</p> {{-- Description --}}
                                <div class="pt-2 border-t border-[#EDE8DE]/10 flex justify-between items-center text-[11px]"><span class="text-[#D5CEBF]">Aitor M.</span><span class="font-bold text-[#D48B28]">Marcar Lijada ✓</span></div> {{-- Footer --}}
                            </div> {{-- Close card 2 --}}
                        </div> {{-- Close Col 2 --}}

                        <div class="bg-[#141618] rounded-2xl p-4 border border-[#2C4A3E] space-y-3"> {{-- Col 3 --}}
                            <div class="flex items-center justify-between text-xs font-bold text-[#EDE8DE] uppercase font-mono-tech pb-2 border-b border-[#EDE8DE]/10"> {{-- Col 3 header --}}
                                <span>3. Lista para el Agua</span> {{-- Title --}}
                                <span class="bg-[#2C4A3E] text-[#EDE8DE] px-2 py-0.5 rounded text-[10px]">6</span> {{-- Count --}}
                            </div> {{-- Close header --}}
                            <div class="bg-[#1B1D1F] p-3 rounded-xl border border-[#2C4A3E] text-xs space-y-1.5"> {{-- Card 3 --}}
                                <div class="flex justify-between font-mono-tech text-[10px]"><span class="bg-[#2C4A3E] text-[#EDE8DE] px-1.5 py-0.5 rounded">TERMINADA</span><span class="text-[#D5CEBF]">55,00 €</span></div> {{-- Top meta --}}
                                <strong class="block text-[#EDE8DE] text-sm">Channel Islands CI Pro</strong> {{-- Board --}}
                                <p class="text-[11px] text-[#D5CEBF]">Pulido mate y limpieza de parafina lista.</p> {{-- Description --}}
                                <div class="pt-2 border-t border-[#EDE8DE]/10 flex justify-between items-center text-[11px]"><span class="text-[#D5CEBF]">Lucía G.</span><span class="px-2.5 py-1 rounded bg-[#2C4A3E] text-[#EDE8DE] font-bold text-[10px]">Avisar WhatsApp ✓</span></div> {{-- Footer --}}
                            </div> {{-- Close card 3 --}}
                        </div> {{-- Close Col 3 --}}
                    </div> {{-- Close Kanban preview --}}
                </div> {{-- Close window inner --}}
            </div> {{-- Close app window --}}
        </section> {{-- Close product section --}}

        <section id="flujo" class="grid lg:grid-cols-12 gap-8 items-center"> {{-- 3-step workflow + physical ticket --}}
            <div class="lg:col-span-7 space-y-5"> {{-- Steps col --}}
                <span class="text-[11px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// FLUJO SIN FRICCIÓN</span> {{-- Tag --}}
                <h2 class="text-2xl sm:text-4xl font-black font-heritage uppercase text-[#1B1D1F]">Pensado para usarse con guantes y polvo de fibra</h2> {{-- Title --}}

                <div class="space-y-4 pt-2"> {{-- Steps stack --}}
                    <div class="bg-[#F7F4EC] p-4 rounded-2xl border border-[#D5CEBF] flex gap-4 items-start"> {{-- Step 1 --}}
                        <div class="w-8 h-8 rounded-lg bg-[#1B1D1F] text-[#D48B28] font-heritage font-bold flex items-center justify-center shrink-0">01</div> {{-- Step badge --}}
                        <div><h3 class="font-bold text-sm text-[#1B1D1F]">Recepción exprés en 30 segundos</h3><p class="text-xs text-[#1B1D1F]/75 mt-1">Anota el modelo, marca la zona del toque en el mapa de la tabla, elige tarifa rápida y saca una foto con el móvil.</p></div> {{-- Step copy --}}
                    </div> {{-- Close Step 1 --}}

                    <div class="bg-[#F7F4EC] p-4 rounded-2xl border border-[#D5CEBF] flex gap-4 items-start"> {{-- Step 2 --}}
                        <div class="w-8 h-8 rounded-lg bg-[#D48B28] text-[#1B1D1F] font-heritage font-bold flex items-center justify-center shrink-0">02</div> {{-- Step badge --}}
                        <div><h3 class="font-bold text-sm text-[#1B1D1F]">Resguardo físico con QR + Pegatina de potro</h3><p class="text-xs text-[#1B1D1F]/75 mt-1">Imprime la orden en un clic: la mitad superior va pegada a la tabla o funda y la inferior se la lleva el cliente.</p></div> {{-- Step copy --}}
                    </div> {{-- Close Step 2 --}}

                    <div class="bg-[#F7F4EC] p-4 rounded-2xl border border-[#D5CEBF] flex gap-4 items-start"> {{-- Step 3 --}}
                        <div class="w-8 h-8 rounded-lg bg-[#2C4A3E] text-[#EDE8DE] font-heritage font-bold flex items-center justify-center shrink-0">03</div> {{-- Step badge --}}
                        <div><h3 class="font-bold text-sm text-[#1B1D1F]">Aviso automático por WhatsApp al terminar</h3><p class="text-xs text-[#1B1D1F]/75 mt-1">Al mover la tabla a "Terminado", envías un WhatsApp pre-redactado con el enlace de seguimiento e importe.</p></div> {{-- Step copy --}}
                    </div> {{-- Close Step 3 --}}
                </div> {{-- Close steps stack --}}
            </div> {{-- Close steps col --}}

            <div class="lg:col-span-5 bg-[#F7F4EC] text-[#1B1D1F] rounded-3xl p-6 border-2 border-[#1B1D1F] shadow-xl space-y-4"> {{-- Physical ticket preview --}}
                <div class="flex items-start justify-between border-b-2 border-[#1B1D1F] pb-3"> {{-- Ticket header --}}
                    <div><span class="text-[9px] font-mono-tech font-bold uppercase px-2 py-0.5 bg-[#1B1D1F] text-[#EDE8DE] rounded">RESGUARDO FÍSICO</span><h3 class="font-heritage text-lg font-bold uppercase mt-1">Zarautz Surf Craft Co.</h3><p class="text-[10px] font-mono-tech text-[#1B1D1F]/70">Potro #02 · Resina Epoxy</p></div> {{-- Left info --}}
                    <div class="text-right"><span class="text-[9px] uppercase font-mono-tech text-[#1B1D1F]/60">Orden:</span><div class="font-mono-tech text-lg font-black text-[#D48B28]">#WP-DEMO01</div></div> {{-- Order code --}}
                </div> {{-- Close ticket header --}}
                <div class="space-y-2 text-xs font-mono-tech"> {{-- Ticket specs --}}
                    <div class="flex justify-between py-1 border-b border-[#D5CEBF]"><span class="text-[#1B1D1F]/65">Rider:</span><strong class="font-sans-modern font-bold">Aitor Mendizabal</strong></div> {{-- Rider --}}
                    <div class="flex justify-between py-1 border-b border-[#D5CEBF]"><span class="text-[#1B1D1F]/65">Tabla:</span><span class="font-sans-modern font-semibold">Lost Driver 3.0 (Epoxy)</span></div> {{-- Board --}}
                    <div class="flex justify-between py-1 border-b border-[#D5CEBF]"><span class="text-[#1B1D1F]/65">Medidas:</span><span class="font-bold">6'0" x 19 1/8" x 2 7/16" · 29.2L</span></div> {{-- Dims --}}
                </div> {{-- Close ticket specs --}}
                <div class="py-1 text-center font-mono-tech text-[9px] text-[#1B1D1F]/60 uppercase tracking-widest border-y border-dashed border-[#1B1D1F]/40">✂ CORTE PUNTEADO PARA EL SURFISTA ✂</div> {{-- Cut line --}}
                <div class="flex items-center justify-between text-xs pt-1"> {{-- Ticket footer --}}
                    <div class="flex items-center gap-2.5"><div class="w-10 h-10 bg-[#EDE8DE] rounded border border-[#1B1D1F] flex items-center justify-center font-mono-tech text-[8px] font-bold">[ QR ]</div><div class="text-[10px] text-[#1B1D1F]/70"><span>Seguimiento en vivo</span><br><strong class="text-[#1B1D1F]">Cero llamadas</strong></div></div> {{-- QR note --}}
                    <div class="text-right"><span class="text-[9px] text-[#1B1D1F]/60 uppercase font-mono-tech block">Presupuesto</span><span class="text-base font-black font-mono-tech text-[#2C4A3E]">45,00 €</span></div> {{-- Price --}}
                </div> {{-- Close ticket footer --}}
            </div> {{-- Close ticket preview --}}
        </section> {{-- Close workflow section --}}

        <section id="precios" class="space-y-8 pt-2"> {{-- SaaS Pricing section --}}
            <div class="text-center max-w-2xl mx-auto space-y-2"> {{-- Pricing header --}}
                <span class="text-[11px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// TARIFAS CLARAS PARA TALLERES</span> {{-- Tag --}}
                <h2 class="text-2xl sm:text-4xl font-black font-heritage uppercase text-[#1B1D1F]">Empieza gratis hoy. Crece cuando el taller llene los potros.</h2> {{-- Title --}}
                <p class="text-xs sm:text-sm text-[#1B1D1F]/75">Sin permanencias ni comisiones por reparación. Cancela o cambia de plan cuando termine la temporada.</p> {{-- Subtitle --}}
            </div> {{-- Close pricing header --}}

            <div class="grid md:grid-cols-3 gap-6 items-stretch"> {{-- Plans grid --}}
                <div class="bg-[#F7F4EC] rounded-3xl p-6 border-2 border-[#D5CEBF] flex flex-col justify-between space-y-6"> {{-- Free plan --}}
                    <div class="space-y-3"> {{-- Plan info --}}
                        <span class="text-[10px] font-mono-tech font-bold uppercase px-2.5 py-1 rounded bg-[#EDE8DE] text-[#1B1D1F] border border-[#D5CEBF]">PLAN GARAGE</span> {{-- Badge --}}
                        <div class="flex items-baseline gap-1 pt-2"><span class="text-4xl font-black font-heritage text-[#1B1D1F]">0 €</span><span class="text-xs font-mono-tech text-[#1B1D1F]/60">/mes</span></div> {{-- Price --}}
                        <p class="text-xs text-[#1B1D1F]/75">Para shapers independientes o talleres que están empezando.</p> {{-- Description --}}
                        <ul class="space-y-2 text-xs pt-3 border-t border-[#D5CEBF]"> {{-- Features --}}
                            <li>✓ Hasta 5 reparaciones activas/mes</li> {{-- Item 1 --}}
                            <li>✓ Resguardos imprimibles con QR</li> {{-- Item 2 --}}
                            <li>✓ Portal público de seguimiento</li> {{-- Item 3 --}}
                            <li>✓ Historial básico de clientes</li> {{-- Item 4 --}}
                        </ul> {{-- Close features --}}
                    </div> {{-- Close plan info --}}
                    <a href="{{ route('register') }}" class="block text-center w-full py-2.5 rounded-full border-2 border-[#1B1D1F] text-[#1B1D1F] hover:bg-[#1B1D1F] hover:text-[#EDE8DE] font-bold text-xs uppercase tracking-wider transition">Empezar Gratis</a> {{-- CTA --}}
                </div> {{-- Close free plan --}}

                <div class="bg-[#1B1D1F] text-[#EDE8DE] rounded-3xl p-6 border-2 border-[#D48B28] shadow-2xl flex flex-col justify-between space-y-6"> {{-- Pro plan --}}
                    <div class="space-y-3"> {{-- Plan info --}}
                        <div class="flex items-center justify-between"><span class="text-[10px] font-mono-tech font-bold uppercase px-2.5 py-1 rounded bg-[#D48B28] text-[#1B1D1F]">SHAPER PRO</span><span class="text-[10px] font-mono-tech font-bold text-[#D48B28]">MÁS ELEGIDO</span></div> {{-- Top badges --}}
                        <div class="flex items-baseline gap-1 pt-2"><span class="text-4xl font-black font-heritage text-[#EDE8DE]">29 €</span><span class="text-xs font-mono-tech text-[#D5CEBF]">/mes</span></div> {{-- Price --}}
                        <p class="text-xs text-[#D5CEBF]">Todo el control operativo para talleres con flujo diario de tablas.</p> {{-- Description --}}
                        <ul class="space-y-2 text-xs pt-3 border-t border-[#EDE8DE]/15"> {{-- Features --}}
                            <li>✓ <strong>Tablas y reparaciones ilimitadas</strong></li> {{-- Item 1 --}}
                            <li>✓ Subida de fotos del antes y después</li> {{-- Item 2 --}}
                            <li>✓ Avisos en 1 clic por WhatsApp</li> {{-- Item 3 --}}
                            <li>✓ Etiquetas térmicas personalizadas</li> {{-- Item 4 --}}
                            <li>✓ Panel financiero y métricas mensuales</li> {{-- Item 5 --}}
                        </ul> {{-- Close features --}}
                    </div> {{-- Close plan info --}}
                    <a href="{{ route('register') }}" class="block text-center w-full py-3 rounded-full bg-[#D48B28] hover:bg-[#B8432F] hover:text-[#EDE8DE] text-[#1B1D1F] font-heritage font-black text-sm uppercase tracking-wider transition shadow-lg">Probar Shaper Pro →</a> {{-- CTA --}}
                </div> {{-- Close pro plan --}}

                <div class="bg-[#F7F4EC] rounded-3xl p-6 border-2 border-[#D5CEBF] flex flex-col justify-between space-y-6"> {{-- Factory plan --}}
                    <div class="space-y-3"> {{-- Plan info --}}
                        <span class="text-[10px] font-mono-tech font-bold uppercase px-2.5 py-1 rounded bg-[#2C4A3E] text-[#EDE8DE]">FACTORY / TIENDAS</span> {{-- Badge --}}
                        <div class="flex items-baseline gap-1 pt-2"><span class="text-4xl font-black font-heritage text-[#1B1D1F]">59 €</span><span class="text-xs font-mono-tech text-[#1B1D1F]/60">/mes</span></div> {{-- Price --}}
                        <p class="text-xs text-[#1B1D1F]/75">Para factorías que recogen tablas de varias surf shops o escuelas.</p> {{-- Description --}}
                        <ul class="space-y-2 text-xs pt-3 border-t border-[#D5CEBF]"> {{-- Features --}}
                            <li>✓ Todo lo incluido en Taller Pro</li> {{-- Item 1 --}}
                            <li>✓ Múltiples operarios y bahías</li> {{-- Item 2 --}}
                            <li>✓ Control de flota de escuela</li> {{-- Item 3 --}}
                            <li>✓ Exportación contable mensual</li> {{-- Item 4 --}}
                        </ul> {{-- Close features --}}
                    </div> {{-- Close plan info --}}
                    <a href="{{ route('register') }}" class="block text-center w-full py-2.5 rounded-full bg-[#2C4A3E] hover:bg-[#1B1D1F] text-[#EDE8DE] font-bold text-xs uppercase tracking-wider transition">Empezar Factory</a> {{-- CTA --}}
                </div> {{-- Close factory plan --}}
            </div> {{-- Close plans grid --}}
        </section> {{-- Close pricing section --}}

        <section id="talleres" class="space-y-4"> {{-- Coastal workshops map section --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2"> {{-- Heading --}}
                <div><span class="text-[11px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// RED DE TALLERES</span><h2 class="text-2xl sm:text-3xl font-black font-heritage uppercase text-[#1B1D1F] mt-1">Talleres y shapers asociados</h2></div> {{-- Left title --}}
                <p class="text-xs text-[#1B1D1F]/75">Localiza talleres de confianza con sistema Wipeout en tu zona.</p> {{-- Subtitle --}}
            </div> {{-- Close heading --}}
            <div class="rounded-3xl overflow-hidden border-2 border-[#1B1D1F] shadow-xl bg-[#F7F4EC]"> {{-- Map wrapper --}}
                <x-map-card :users="$users" /> {{-- Existing workshop map component --}}
            </div> {{-- Close map wrapper --}}
        </section> {{-- Close map section --}}

        <section class="bg-[#F7F4EC] rounded-3xl p-6 sm:p-8 border-2 border-[#D5CEBF] space-y-4" x-data="{ open_faq: 1 }"> {{-- Real workshop FAQ section --}}
            <span class="text-[11px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// PREGUNTAS DE TALLER</span> {{-- FAQ tag --}}
            <h2 class="text-2xl font-black font-heritage uppercase text-[#1B1D1F]">Dudas frecuentes antes de empezar</h2> {{-- FAQ title --}}
            <div class="divide-y divide-[#D5CEBF]"> {{-- FAQ list --}}
                <div class="py-3"> {{-- FAQ item 1 --}}
                    <button type="button" @click="open_faq = open_faq === 1 ? 0 : 1" class="w-full flex justify-between items-center text-left text-sm font-bold text-[#1B1D1F]"><span>¿Necesito comprar una impresora térmica especial?</span><span class="font-mono-tech text-[#D48B28]" x-text="open_faq === 1 ? '−' : '+'"></span></button> {{-- Question 1 --}}
                    <p x-show="open_faq === 1" class="text-xs text-[#1B1D1F]/80 mt-2 leading-relaxed">No. Puedes imprimir las órdenes en cualquier impresora normal A4 (salen 2 tickets por folio con línea de corte) o usar una impresora térmica de etiquetas si ya tienes una en mostrador.</p> {{-- Answer 1 --}}
                </div> {{-- Close FAQ 1 --}}
                <div class="py-3"> {{-- FAQ item 2 --}}
                    <button type="button" @click="open_faq = open_faq === 2 ? 0 : 2" class="w-full flex justify-between items-center text-left text-sm font-bold text-[#1B1D1F]"><span>¿Funciona bien desde el móvil dentro de la zona de lijado?</span><span class="font-mono-tech text-[#D48B28]" x-text="open_faq === 2 ? '−' : '+'"></span></button> {{-- Question 2 --}}
                    <p x-show="open_faq === 2" class="text-xs text-[#1B1D1F]/80 mt-2 leading-relaxed">Sí. Los botones del Kanban, la subida de fotos y el alta rápida están pensados para pantallas táctiles y uso rápido a pie de potro.</p> {{-- Answer 2 --}}
                </div> {{-- Close FAQ 2 --}}
                <div class="py-3"> {{-- FAQ item 3 --}}
                    <button type="button" @click="open_faq = open_faq === 3 ? 0 : 3" class="w-full flex justify-between items-center text-left text-sm font-bold text-[#1B1D1F]"><span>¿El surfista tiene que descargarse alguna app para ver su tabla?</span><span class="font-mono-tech text-[#D48B28]" x-text="open_faq === 3 ? '−' : '+'"></span></button> {{-- Question 3 --}}
                    <p x-show="open_faq === 3" class="text-xs text-[#1B1D1F]/80 mt-2 leading-relaxed">Para nada. Escanea el QR de su resguardo con la cámara y se abre una web limpia con el estado actual, las fotos del proceso y el presupuesto.</p> {{-- Answer 3 --}}
                </div> {{-- Close FAQ 3 --}}
            </div> {{-- Close FAQ list --}}
        </section> {{-- Close FAQ section --}}

        <footer class="bg-[#1B1D1F] text-[#EDE8DE] rounded-3xl p-6 sm:p-10 border-2 border-[#1B1D1F] shadow-xl space-y-8"> {{-- Final CTA & Footer --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border-b border-[#EDE8DE]/15 pb-8"> {{-- CTA banner row --}}
                <div class="space-y-2 max-w-xl"> {{-- Left copy --}}
                    <span class="text-[10px] font-mono-tech font-bold text-[#D48B28] uppercase tracking-widest">// LISTO PARA EL PRÓXIMO SWELL</span> {{-- Tag --}}
                    <h3 class="text-2xl sm:text-3xl font-black font-heritage uppercase">Digitaliza tu taller en menos de 2 minutos.</h3> {{-- Title --}}
                    <p class="text-xs text-[#D5CEBF]">Empieza con el plan gratuito y gestiona tus primeras 5 tablas sin compromiso.</p> {{-- Subtext --}}
                </div> {{-- Close left copy --}}
                <a href="{{ route('register') }}" class="px-6 py-3.5 rounded-full bg-[#D48B28] hover:bg-[#B8432F] hover:text-[#EDE8DE] text-[#1B1D1F] font-heritage font-black text-sm uppercase tracking-wider shadow-lg transition shrink-0">Dar de alta mi taller →</a> {{-- CTA button --}}
            </div> {{-- Close CTA row --}}

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] font-mono-tech text-[#D5CEBF]"> {{-- Footer bottom bar --}}
                <span>© {{ date('Y') }} WIPEOUT CRAFT GARAGE · HECHO PARA SHAPERS & DING REPAIR</span> {{-- Copyright --}}
                <div class="flex gap-5 uppercase"> {{-- Footer links --}}
                    <a href="#producto" class="hover:text-[#D48B28] transition">Producto</a> {{-- Link 1 --}}
                    <a href="#precios" class="hover:text-[#D48B28] transition">Precios</a> {{-- Link 2 --}}
                    <a href="{{ route('reparaciones.track') }}" class="hover:text-[#D48B28] transition">Rastrear Tabla</a> {{-- Link 3 --}}
                    <a href="{{ route('login') }}" class="hover:text-[#D48B28] transition">Acceso Taller</a> {{-- Link 4 --}}
                </div> {{-- Close footer links --}}
            </div> {{-- Close footer bottom bar --}}
        </footer> {{-- Close footer --}}

    </div> {{-- Close main page container --}}
</body> {{-- Close body --}}
</html> {{-- Close html --}}
