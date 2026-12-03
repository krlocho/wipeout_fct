<x-app-layout> {{-- Main application layout wrapper --}}
    <x-slot name="header"> {{-- Header slot --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"> {{-- Header flex container --}}
            <div> {{-- Title stack --}}
                <span class="text-[10px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// FICHA DE REPARACIÓN</span> {{-- Tag --}}
                <h2 class="text-2xl font-black font-heritage uppercase leading-tight text-[#1B1D1F]">{{ __('Detalles de la Reparación') }} <span class="font-mono-tech text-sm font-bold text-[#D48B28]">({{ $reparacion->tracking_code }})</span></h2> {{-- Title with code --}}
            </div> {{-- Close stack --}}
            <div class="flex flex-wrap items-center gap-2"> {{-- Action links flex --}}
                <a href="{{ route('reparaciones.ticket', $reparacion->id) }}" target="_blank" class="px-3 py-1.5 text-xs font-bold text-[#1B1D1F] bg-[#EDE8DE] hover:bg-[#D5CEBF] border border-[#1B1D1F]/30 rounded-xl flex items-center gap-1.5 transition">Imprimir Ticket & QR</a> {{-- Ticket button --}}
                @if (!empty($reparacion->clientes?->Telefono)) {{-- WhatsApp button conditional --}}
                    @php // Calculate clean phone and text
                        $clean_phone = preg_replace('/[^0-9]/', '', $reparacion->clientes->Telefono); // Strip non-numeric chars
                        $wa_msg = urlencode("¡Hola {$reparacion->clientes->Nombre}! Tu tabla {$reparacion->tablas?->Modelo} está en estado '{$reparacion->Estado}' en el taller. Consulta los detalles y fotos aquí: " . route('reparaciones.track', ['code' => $reparacion->tracking_code])); // Encode message
                    @endphp {{-- End PHP computation block --}}
                    <a href="https://wa.me/{{ $clean_phone }}?text={{ $wa_msg }}" target="_blank" class="px-3 py-1.5 text-xs font-bold text-[#EDE8DE] bg-[#2C4A3E] hover:bg-[#1B1D1F] rounded-xl flex items-center gap-1.5 transition">Avisar por WhatsApp</a> {{-- WhatsApp button --}}
                @endif {{-- Close WhatsApp conditional --}}
                <a href="{{ route('reparaciones.track', $reparacion->tracking_code) }}" target="_blank" class="px-3 py-1.5 text-xs font-bold text-[#B8432F] bg-[#EDE8DE] border border-[#B8432F]/40 rounded-xl hover:bg-[#B8432F] hover:text-[#EDE8DE] transition">Portal Cliente ↗</a> {{-- External tracker --}}
                <a href="{{ route('reparaciones.edit', $reparacion->id) }}" class="px-3 py-1.5 text-xs font-bold text-[#1B1D1F] bg-[#D48B28] rounded-xl hover:bg-[#1B1D1F] hover:text-[#EDE8DE] transition">Editar</a> {{-- Edit button --}}
            </div> {{-- Close action links --}}
        </div> {{-- Close header flex --}}
    </x-slot> {{-- Close header slot --}}

    <div class="py-10"> {{-- Content spacing container --}}
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8"> {{-- Width constraint wrapper --}}
            <div class="overflow-hidden bg-[#F7F4EC] border-2 border-[#1B1D1F] shadow-xl rounded-3xl p-6 sm:p-8 space-y-6"> {{-- Card container --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 border-b-2 border-[#D5CEBF] pb-6"> {{-- Three-column summary grid --}}
                    <div> {{-- Left column --}}
                        <span class="text-[10px] font-mono-tech font-bold text-[#1B1D1F]/60 uppercase tracking-wider">Código de Seguimiento</span> {{-- Label --}}
                        <p class="text-2xl font-black font-mono-tech text-[#B8432F] mt-1">{{ $reparacion->tracking_code }}</p> {{-- Tracking code text --}}
                    </div> {{-- Close left column --}}
                    <div> {{-- Middle column --}}
                        <span class="text-[10px] font-mono-tech font-bold text-[#1B1D1F]/60 uppercase tracking-wider">Estado Actual</span> {{-- Label --}}
                        <p class="text-lg font-bold text-[#1B1D1F] mt-1">{{ $reparacion->Estado }}</p> {{-- Status string --}}
                    </div> {{-- Close middle column --}}
                    <div> {{-- Right column --}}
                        <span class="text-[10px] font-mono-tech font-bold text-[#1B1D1F]/60 uppercase tracking-wider">Presupuesto / Precio</span> {{-- Label --}}
                        <p class="text-xl font-black font-mono-tech text-[#2C4A3E] mt-1">{{ $reparacion->Precio ? number_format($reparacion->Precio, 2) . ' €' : 'Pendiente' }}</p> {{-- Price string --}}
                    </div> {{-- Close right column --}}
                </div> {{-- Close summary grid --}}

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6"> {{-- Details two-column grid --}}
                    <div> {{-- Board card column --}}
                        <h3 class="text-xs font-mono-tech font-bold uppercase text-[#B8432F] mb-2">// Tabla Asociada</h3> {{-- Subtitle --}}
                        <div class="bg-[#EDE8DE] border border-[#D5CEBF] p-4 rounded-2xl text-sm space-y-1"> {{-- Inner box --}}
                            <p><strong>Modelo:</strong> {{ $reparacion->tablas?->Modelo ?? 'No asignado' }}</p> {{-- Board model --}}
                            <p><strong>Marca:</strong> {{ $reparacion->tablas?->Marca ?? '-' }}</p> {{-- Board brand --}}
                            <p><strong>Color:</strong> {{ $reparacion->tablas?->Color ?? '-' }}</p> {{-- Board color --}}
                        </div> {{-- Close inner box --}}
                    </div> {{-- Close board column --}}
                    <div> {{-- Client card column --}}
                        <h3 class="text-xs font-mono-tech font-bold uppercase text-[#B8432F] mb-2">// Rider / Cliente</h3> {{-- Subtitle --}}
                        <div class="bg-[#EDE8DE] border border-[#D5CEBF] p-4 rounded-2xl text-sm space-y-1"> {{-- Inner box --}}
                            <p><strong>Nombre:</strong> {{ $reparacion->clientes ? ($reparacion->clientes->Nombre . ' ' . $reparacion->clientes->Apellido) : 'No asignado' }}</p> {{-- Client name --}}
                            <p><strong>Teléfono:</strong> {{ $reparacion->clientes?->Telefono ?? '-' }}</p> {{-- Client phone --}}
                            <p><strong>Email:</strong> {{ $reparacion->clientes?->Email ?? '-' }}</p> {{-- Client email --}}
                        </div> {{-- Close inner box --}}
                    </div> {{-- Close client column --}}
                </div> {{-- Close details grid --}}

                <div class="pt-4 border-t-2 border-[#D5CEBF] space-y-3"> {{-- Damage and price section --}}
                    <h3 class="text-xs font-mono-tech font-bold uppercase text-[#B8432F]">// Trabajo a Realizar</h3> {{-- Subtitle --}}
                    <p class="text-sm font-semibold text-[#1B1D1F]">{{ $reparacion->Reparacion }}</p> {{-- Damage description --}}
                    @if (!empty($reparacion->foto_url)) {{-- Damage photo check --}}
                        <div class="mt-3"> {{-- Image container --}}
                            <span class="text-xs font-mono-tech text-[#1B1D1F]/60 block mb-1">Fotografía del daño:</span> {{-- Label --}}
                            <img src="{{ asset('storage/' . $reparacion->foto_url) }}" alt="Fotografía del daño" class="max-h-64 rounded-2xl border-2 border-[#1B1D1F] object-cover shadow-sm" /> {{-- Render ding photo --}}
                        </div> {{-- Close image container --}}
                    @endif {{-- Close photo check --}}
                    @if ($reparacion->Observaciones) {{-- Check observations --}}
                        <p class="text-xs font-mono-tech text-[#1B1D1F]/80 bg-[#EDE8DE] border border-[#D5CEBF] p-3 rounded-xl">{{ $reparacion->Observaciones }}</p> {{-- Observations note --}}
                    @endif {{-- Close observations check --}}
                </div> {{-- Close section --}}
            </div> {{-- Close card --}}
        </div> {{-- Close container --}}
    </div> {{-- Close spacing --}}
</x-app-layout> {{-- Close layout --}}
