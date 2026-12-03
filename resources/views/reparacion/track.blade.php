<!DOCTYPE html> {{-- HTML5 document declaration --}}
<html lang="es"> {{-- Spanish language document root --}}
<head> {{-- Document metadata header --}}
    <meta charset="utf-8"> {{-- Character encoding UTF-8 --}}
    <meta name="viewport" content="width=device-width, initial-scale=1"> {{-- Viewport settings --}}
    <title>Seguimiento de Reparación | Wipeout</title> {{-- Page title --}}
    <link rel="preconnect" href="https://fonts.googleapis.com"> {{-- Preconnect Google Fonts --}}
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> {{-- Preconnect static fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"> {{-- Pacific Heritage font stack --}}
    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Vite compiled stylesheets and scripts --}}
    <style> {{-- Typography utility classes --}}
        .font-heritage { font-family: 'Oswald', 'Impact', sans-serif; letter-spacing: 0.03em; } {{-- Display font --}}
        .font-mono-tech { font-family: 'Space Mono', monospace; } {{-- Monospace font --}}
        .font-sans-modern { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; } {{-- Body font --}}
    </style> {{-- Close style --}}
</head> {{-- Close head --}}
<body class="font-sans-modern antialiased bg-[#EDE8DE] text-[#1B1D1F] min-h-screen"> {{-- Kraft canvas body wrapper --}}
    <div class="max-w-3xl mx-auto px-4 py-8 sm:py-12"> {{-- Main container wrapper --}}
        <div class="flex items-center justify-between mb-8 pb-4 border-b-2 border-[#D5CEBF]"> {{-- Header bar --}}
            <a href="{{ route('welcome') }}" class="flex items-center gap-2.5"> {{-- Back to home link --}}
                <div class="w-9 h-9 rounded-lg bg-[#D48B28] text-[#1B1D1F] flex items-center justify-center font-heritage font-extrabold text-base border border-[#1B1D1F]">W</div> {{-- Square W mark --}}
                <div> {{-- Wordmark stack --}}
                    <span class="text-xl font-black font-heritage tracking-wider text-[#1B1D1F] uppercase block leading-none">WIPEOUT</span> {{-- Brand wordmark --}}
                    <span class="text-[9px] font-mono-tech tracking-widest text-[#1B1D1F]/60 uppercase font-bold">PORTAL DE SEGUIMIENTO</span> {{-- Subtitle --}}
                </div> {{-- Close stack --}}
            </a> {{-- Close brand link --}}
            <a href="{{ route('welcome') }}" class="text-xs font-mono-tech font-bold uppercase text-[#1B1D1F]/70 hover:text-[#B8432F] transition">← Volver al inicio</a> {{-- Home navigation button --}}
        </div> {{-- Close header bar --}}

        @if ($reparacion) {{-- Condition if repair record is found --}}
            @php // PHP block to compute progress state
                $status_normalized = $reparacion->Estado ?? 'Sin Empezar'; // Normalize status string
                $stage_index = 1; // Stage 1 default for unstarted
                if ($status_normalized === 'En Proceso') { // If in progress
                    $stage_index = 2; // Advance to stage 2
                } elseif ($status_normalized === 'Terminado') { // If finished
                    $stage_index = 3; // Advance to stage 3
                } // End status normalization
                $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode(route('reparaciones.track', ['code' => $reparacion->tracking_code])); // Generate QR code URL
            @endphp {{-- End PHP computation block --}}
            <div class="bg-[#F7F4EC] rounded-3xl shadow-xl border-2 border-[#1B1D1F] overflow-hidden mb-6"> {{-- Card container --}}
                <div class="p-6 sm:p-8 bg-[#1B1D1F] text-[#EDE8DE] border-b-2 border-[#D48B28]"> {{-- Card top banner --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"> {{-- Flex row header --}}
                        <div> {{-- Left info col --}}
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-mono-tech font-bold bg-[#D48B28] text-[#1B1D1F] uppercase tracking-wider mb-2">ORDEN DE TALLER</span> {{-- Order tag --}}
                            <h1 class="text-3xl font-black tracking-tight font-mono-tech text-[#EDE8DE]">{{ $reparacion->tracking_code }}</h1> {{-- Tracking code title --}}
                            <p class="text-xs font-mono-tech text-[#D5CEBF] mt-1">Registrado el {{ $reparacion->Fecha_llegada }}</p> {{-- Arrival timestamp --}}
                        </div> {{-- Close left info --}}
                        <div class="flex items-center gap-3"> {{-- Right QR code badge --}}
                            <img src="{{ $qr_url }}" alt="Código QR de seguimiento" class="w-16 h-16 rounded-xl bg-[#EDE8DE] p-1 border border-[#D48B28]" /> {{-- Render QR image --}}
                        </div> {{-- Close QR container --}}
                    </div> {{-- Close flex row header --}}
                </div> {{-- Close banner --}}

                <div class="p-6 sm:p-8 border-b border-[#D5CEBF]"> {{-- Progress timeline container --}}
                    <h2 class="text-[11px] font-mono-tech uppercase tracking-wider font-bold text-[#1B1D1F]/60 mb-6">Estado actual del trabajo</h2> {{-- Section heading --}}
                    <div class="relative flex items-center justify-between"> {{-- Progress bar rail --}}
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1.5 bg-[#D5CEBF] w-full z-0 rounded-full"></div> {{-- Background rail --}}
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1.5 z-0 rounded-full transition-all duration-500 {{ $stage_index === 3 ? 'bg-[#2C4A3E]' : 'bg-[#D48B28]' }}" style="width: {{ $stage_index === 1 ? '10%' : ($stage_index === 2 ? '50%' : '100%') }};"></div> {{-- Active fill rail --}}
                        <div class="relative z-10 flex flex-col items-center"> {{-- Step 1 --}}
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-mono-tech font-bold text-xs border-2 border-[#1B1D1F] {{ $stage_index >= 1 ? 'bg-[#B8432F] text-[#EDE8DE]' : 'bg-[#EDE8DE] text-[#1B1D1F]/50' }}">1</div> {{-- Node 1 badge --}}
                            <span class="text-xs font-bold mt-2 text-center {{ $stage_index >= 1 ? 'text-[#1B1D1F]' : 'text-[#1B1D1F]/40' }}">Diagnóstico</span> {{-- Step 1 label --}}
                        </div> {{-- Close step 1 --}}
                        <div class="relative z-10 flex flex-col items-center"> {{-- Step 2 --}}
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-mono-tech font-bold text-xs border-2 border-[#1B1D1F] {{ $stage_index >= 2 ? 'bg-[#D48B28] text-[#1B1D1F]' : 'bg-[#EDE8DE] text-[#1B1D1F]/50' }}">2</div> {{-- Node 2 badge --}}
                            <span class="text-xs font-bold mt-2 text-center {{ $stage_index >= 2 ? 'text-[#1B1D1F]' : 'text-[#1B1D1F]/40' }}">Fibra & Curado</span> {{-- Step 2 label --}}
                        </div> {{-- Close step 2 --}}
                        <div class="relative z-10 flex flex-col items-center"> {{-- Step 3 --}}
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-mono-tech font-bold text-xs border-2 border-[#1B1D1F] {{ $stage_index >= 3 ? 'bg-[#2C4A3E] text-[#EDE8DE]' : 'bg-[#EDE8DE] text-[#1B1D1F]/50' }}">3</div> {{-- Node 3 badge --}}
                            <span class="text-xs font-bold mt-2 text-center {{ $stage_index >= 3 ? 'text-[#2C4A3E]' : 'text-[#1B1D1F]/40' }}">Lista para el Agua</span> {{-- Step 3 label --}}
                        </div> {{-- Close step 3 --}}
                    </div> {{-- Close progress rail --}}
                </div> {{-- Close timeline container --}}

                <div class="p-6 sm:p-8 grid sm:grid-cols-2 gap-6"> {{-- Details grid --}}
                    <div> {{-- Surfboard details col --}}
                        <h3 class="text-[11px] font-mono-tech uppercase tracking-wider font-bold text-[#B8432F] mb-3">// Detalles de la Tabla</h3> {{-- Heading --}}
                        <dl class="space-y-2 text-sm"> {{-- Definition list --}}
                            <div class="flex justify-between py-1.5 border-b border-[#D5CEBF]"> {{-- Definition row --}}
                                <dt class="text-[#1B1D1F]/65">Modelo:</dt> {{-- Term --}}
                                <dd class="font-bold text-[#1B1D1F]">{{ $reparacion->tablas?->Modelo ?? 'No especificado' }}</dd> {{-- Definition --}}
                            </div> {{-- Close row --}}
                            <div class="flex justify-between py-1.5 border-b border-[#D5CEBF]"> {{-- Definition row --}}
                                <dt class="text-[#1B1D1F]/65">Marca / Shaper:</dt> {{-- Term --}}
                                <dd class="font-bold text-[#1B1D1F]">{{ $reparacion->tablas?->Marca ?? 'No especificada' }}</dd> {{-- Definition --}}
                            </div> {{-- Close row --}}
                            <div class="flex justify-between py-1.5 border-b border-[#D5CEBF]"> {{-- Definition row --}}
                                <dt class="text-[#1B1D1F]/65">Color:</dt> {{-- Term --}}
                                <dd class="font-bold text-[#1B1D1F]">{{ $reparacion->tablas?->Color ?? '-' }}</dd> {{-- Definition --}}
                            </div> {{-- Close row --}}
                            @if ($reparacion->Precio) {{-- Price row check --}}
                                <div class="flex justify-between py-1.5 border-b border-[#D5CEBF]"> {{-- Price row --}}
                                    <dt class="text-[#1B1D1F]/65">Presupuesto:</dt> {{-- Term --}}
                                    <dd class="font-mono-tech font-black text-[#2C4A3E]">{{ number_format($reparacion->Precio, 2) }} €</dd> {{-- Price --}}
                                </div> {{-- Close row --}}
                            @endif {{-- Close price check --}}
                        </dl> {{-- Close list --}}
                    </div> {{-- Close surfboard col --}}

                    <div> {{-- Damage details col --}}
                        <h3 class="text-[11px] font-mono-tech uppercase tracking-wider font-bold text-[#B8432F] mb-3">// Trabajo Solicitado</h3> {{-- Heading --}}
                        <p class="text-sm font-bold text-[#1B1D1F] mb-3">{{ $reparacion->Reparacion }}</p> {{-- Damage string --}}
                        @if (!empty($reparacion->foto_url)) {{-- Check if damage photo exists --}}
                            <div class="mb-3"> {{-- Image container wrapper --}}
                                <img src="{{ asset('storage/' . $reparacion->foto_url) }}" alt="Fotografía del daño" class="w-full max-h-48 object-cover rounded-2xl border-2 border-[#1B1D1F] shadow-sm" /> {{-- Render ding photo --}}
                            </div> {{-- Close image container --}}
                        @endif {{-- Close photo check --}}
                        @if (!empty($reparacion->Observaciones)) {{-- Check observations --}}
                            <p class="text-xs font-mono-tech text-[#1B1D1F]/80 bg-[#EDE8DE] p-3 rounded-xl border border-[#D5CEBF]">{{ $reparacion->Observaciones }}</p> {{-- Observations text --}}
                        @endif {{-- Close observations check --}}
                        @if ($reparacion->Fecha_salida) {{-- Check completion date --}}
                            <div class="mt-4 p-3 bg-[#2C4A3E] text-[#EDE8DE] text-xs font-mono-tech font-bold rounded-xl">✓ Finalizada el: {{ $reparacion->Fecha_salida }}</div> {{-- Completion alert --}}
                        @endif {{-- Close completion check --}}
                    </div> {{-- Close damage col --}}
                </div> {{-- Close grid --}}
            </div> {{-- Close card container --}}
        @else {{-- If no repair is found or initial visit --}}
            <div class="bg-[#F7F4EC] rounded-3xl shadow-xl border-2 border-[#1B1D1F] p-8 text-center max-w-lg mx-auto"> {{-- Search prompt card --}}
                <div class="w-14 h-14 bg-[#1B1D1F] text-[#D48B28] rounded-2xl flex items-center justify-center mx-auto mb-4"> {{-- Icon square --}}
                    <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"> {{-- Search SVG --}}
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /> {{-- SVG path --}}
                    </svg> {{-- Close SVG --}}
                </div> {{-- Close icon wrapper --}}
                <h1 class="text-2xl font-black font-heritage uppercase text-[#1B1D1F] mb-2">Rastrear tu tabla de surf</h1> {{-- Card title --}}
                <p class="text-xs sm:text-sm text-[#1B1D1F]/75 mb-6">Introduce el código único de seguimiento entregado por tu taller para consultar el avance del trabajo.</p> {{-- Subtitle --}}
                <form method="GET" action="{{ route('reparaciones.track') }}" class="space-y-3"> {{-- Search lookup form --}}
                    <input type="text" name="code" value="{{ $search_code }}" placeholder="Ejemplo: WP-DEMO01" required autofocus class="w-full uppercase font-mono-tech tracking-widest text-center text-lg p-3 rounded-xl border-2 border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] focus:border-[#1B1D1F] focus:ring-0 focus:outline-none" /> {{-- Input box --}}
                    <button type="submit" class="w-full py-3 px-4 bg-[#D48B28] hover:bg-[#1B1D1F] hover:text-[#EDE8DE] text-[#1B1D1F] font-heritage font-black uppercase tracking-wider rounded-xl border-2 border-[#1B1D1F] transition duration-200">Consultar Estado →</button> {{-- Action button --}}
                </form> {{-- Close form --}}
                @if (!empty($search_code)) {{-- Display not found error message --}}
                    <div class="mt-4 p-3 text-xs font-mono-tech text-[#EDE8DE] bg-[#B8432F] rounded-xl">No hemos encontrado ninguna reparación asociada al código <strong>{{ $search_code }}</strong>. Por favor, revísalo o contacta con tu taller.</div> {{-- Not found error notification --}}
                @endif {{-- Close not found error --}}
            </div> {{-- Close search card --}}
        @endif {{-- Close repair condition --}}
    </div> {{-- Close container --}}
</body> {{-- Close body --}}
</html> {{-- Close html --}}
