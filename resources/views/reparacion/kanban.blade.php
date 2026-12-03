<x-app-layout> {{-- Main authenticated application layout component --}}
    <x-slot name="header"> {{-- Layout header slot --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"> {{-- Header flex container --}}
            <div> {{-- Title wrapper --}}
                <span class="text-[10px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// CONTROL DE POTROS EN VIVO</span> {{-- Craft tag --}}
                <h2 class="text-2xl font-black font-heritage uppercase leading-tight text-[#1B1D1F]">{{ __('Tablero de Taller (Kanban)') }}</h2> {{-- Section heading --}}
                <p class="text-xs text-[#1B1D1F]/70 mt-0.5">Flujo visual de recepción, curado de resina y tablas listas para el baño.</p> {{-- Subtitle --}}
            </div> {{-- Close title wrapper --}}
            <div class="flex items-center gap-3"> {{-- Header action buttons --}}
                <a href="{{ route('reparaciones.index') }}" class="px-3.5 py-2 text-xs font-bold uppercase tracking-wider text-[#1B1D1F] bg-[#EDE8DE] hover:bg-[#D5CEBF] border border-[#1B1D1F]/30 rounded-xl transition">Ver Lista</a> {{-- Switch view link --}}
                <a href="{{ route('reparaciones.create') }}" class="px-4 py-2 text-xs font-heritage font-black uppercase tracking-wider text-[#1B1D1F] bg-[#D48B28] hover:bg-[#B8432F] hover:text-[#EDE8DE] rounded-xl border border-[#1B1D1F] shadow-sm transition">+ Nueva Recepción (30s)</a> {{-- Quick intake button --}}
            </div> {{-- Close action buttons --}}
        </div> {{-- Close flex container --}}
    </x-slot> {{-- Close header slot --}}

    <div class="py-8"> {{-- Content padding container --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"> {{-- Width constraint wrapper --}}
            @if (session('success')) {{-- Check for success flash notification --}}
                <div class="mb-6 p-4 text-xs font-mono-tech font-bold text-[#EDE8DE] bg-[#2C4A3E] border-2 border-[#1B1D1F] rounded-2xl shadow-sm">{{ session('success') }}</div> {{-- Alert message --}}
            @endif {{-- Close flash conditional --}}

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start"> {{-- Kanban 3 columns responsive grid --}}
                <div class="bg-[#1B1D1F] rounded-3xl p-4 border-2 border-[#1B1D1F] shadow-xl"> {{-- Column 1: Diagnóstico / Sin Empezar --}}
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#EDE8DE]/15"> {{-- Column header --}}
                        <div class="flex items-center gap-2"> {{-- Badge and title --}}
                            <span class="w-2.5 h-2.5 rounded-full bg-[#B8432F]"></span> {{-- Beacon red status dot --}}
                            <h3 class="font-mono-tech font-bold text-xs text-[#B8432F] uppercase tracking-wider">1. Diagnóstico (Sin Empezar)</h3> {{-- Title --}}
                        </div> {{-- Close badge and title --}}
                        <span class="text-xs font-bold font-mono-tech px-2 py-0.5 rounded bg-[#B8432F] text-[#EDE8DE]">{{ $sin_empezar->count() }}</span> {{-- Count pill --}}
                    </div> {{-- Close column header --}}
                    <div class="space-y-4"> {{-- Cards stack --}}
                        @forelse ($sin_empezar as $item) {{-- Loop over unstarted repairs --}}
                            <div class="bg-[#F7F4EC] text-[#1B1D1F] p-4 rounded-2xl border-2 border-[#B8432F]/60 shadow-sm hover:shadow-md transition"> {{-- Repair Card --}}
                                <div class="flex items-center justify-between mb-2"> {{-- Card top row --}}
                                    <div class="flex items-center gap-1.5"> {{-- Left tokens group --}}
                                        <span class="font-mono-tech text-xs font-bold text-[#EDE8DE] bg-[#B8432F] px-2 py-0.5 rounded">{{ $item->tracking_code }}</span> {{-- Tracking token --}}
                                        <a href="{{ route('reparaciones.ticket', $item->id) }}" target="_blank" title="Imprimir Ticket y Etiqueta" class="px-1.5 py-0.5 text-[10px] font-mono-tech font-bold bg-[#EDE8DE] border border-[#D5CEBF] rounded hover:bg-[#D48B28] transition">QR</a> {{-- Print shortcut --}}
                                    </div> {{-- Close left tokens group --}}
                                    <span class="text-[11px] font-mono-tech text-[#1B1D1F]/60">{{ $item->Fecha_llegada }}</span> {{-- Arrival date --}}
                                </div> {{-- Close card top row --}}
                                @if (!empty($item->foto_url)) {{-- Check if damage inspection photo exists --}}
                                    <div class="mb-3 rounded-xl overflow-hidden border border-[#D5CEBF] max-h-32"> {{-- Photo wrapper --}}
                                        <img src="{{ asset('storage/' . $item->foto_url) }}" alt="Foto del daño" class="w-full h-32 object-cover" /> {{-- Render ding photo --}}
                                    </div> {{-- Close photo wrapper --}}
                                @endif {{-- Close photo check --}}
                                <h4 class="font-bold text-sm text-[#1B1D1F] leading-snug">{{ $item->tablas?->Modelo ?? 'Tabla' }} <span class="text-xs font-normal text-[#1B1D1F]/65">({{ $item->tablas?->Marca ?? '-' }})</span></h4> {{-- Board info --}}
                                <p class="text-xs text-[#1B1D1F]/80 mt-1 line-clamp-2">{{ $item->Reparacion }}</p> {{-- Damage text --}}
                                <div class="flex items-center justify-between text-xs text-[#1B1D1F]/70 mt-3 pt-2.5 border-t border-[#D5CEBF]"> {{-- Card footer metadata --}}
                                    <span class="font-medium">{{ $item->clientes?->Nombre ?? 'Cliente' }}</span> {{-- Client name --}}
                                    <span class="font-mono-tech font-bold text-[#1B1D1F]">{{ $item->Precio ? ($item->Precio . '€') : 'Pendiente' }}</span> {{-- Price --}}
                                </div> {{-- Close footer metadata --}}
                                <div class="flex items-center justify-between gap-2 mt-3 pt-1"> {{-- Quick move action bar --}}
                                    <a href="{{ route('reparaciones.show', $item->id) }}" class="text-xs font-semibold text-[#1B1D1F]/70 hover:text-[#B8432F] underline">Ficha</a> {{-- Details link --}}
                                    <form action="{{ route('reparaciones.update_estado', $item->id) }}" method="POST"> {{-- Fast move form --}}
                                        @csrf {{-- CSRF token --}}
                                        @method('PATCH') {{-- PATCH method --}}
                                        <input type="hidden" name="estado" value="En Proceso" /> {{-- Target status --}}
                                        <button type="submit" class="px-3 py-1 bg-[#D48B28] hover:bg-[#1B1D1F] hover:text-[#EDE8DE] text-[#1B1D1F] rounded-lg text-xs font-bold uppercase tracking-wider transition">A Potro →</button> {{-- Move button --}}
                                    </form> {{-- Close move form --}}
                                </div> {{-- Close action bar --}}
                            </div> {{-- Close Card --}}
                        @empty {{-- Empty state block --}}
                            <p class="text-center text-xs font-mono-tech text-[#D5CEBF]/60 py-8">Sin tablas pendientes de diagnóstico.</p> {{-- Empty message --}}
                        @endforelse {{-- Close loop --}}
                    </div> {{-- Close cards stack --}}
                </div> {{-- Close Column 1 --}}

                <div class="bg-[#1B1D1F] rounded-3xl p-4 border-2 border-[#1B1D1F] shadow-xl"> {{-- Column 2: Fibra & Curado / En Proceso --}}
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#EDE8DE]/15"> {{-- Column header --}}
                        <div class="flex items-center gap-2"> {{-- Badge and title --}}
                            <span class="w-2.5 h-2.5 rounded-full bg-[#D48B28]"></span> {{-- Amber status dot --}}
                            <h3 class="font-mono-tech font-bold text-xs text-[#D48B28] uppercase tracking-wider">2. Fibra & Curado (En Proceso)</h3> {{-- Title --}}
                        </div> {{-- Close badge and title --}}
                        <span class="text-xs font-bold font-mono-tech px-2 py-0.5 rounded bg-[#D48B28] text-[#1B1D1F]">{{ $en_proceso->count() }}</span> {{-- Count pill --}}
                    </div> {{-- Close column header --}}
                    <div class="space-y-4"> {{-- Cards stack --}}
                        @forelse ($en_proceso as $item) {{-- Loop over in-progress repairs --}}
                            @php // Compute days in workshop curing timer
                                $days_in_bay = $item->Fecha_llegada ? \Carbon\Carbon::parse($item->Fecha_llegada)->diffInDays(now()) : 0; // Elapsed days
                            @endphp {{-- End PHP block --}}
                            <div class="bg-[#F7F4EC] text-[#1B1D1F] p-4 rounded-2xl border-2 border-[#D48B28] shadow-sm hover:shadow-md transition"> {{-- Repair Card --}}
                                <div class="flex items-center justify-between mb-2"> {{-- Card top row --}}
                                    <div class="flex items-center gap-1.5"> {{-- Left tokens group --}}
                                        <span class="font-mono-tech text-xs font-bold text-[#1B1D1F] bg-[#D48B28] px-2 py-0.5 rounded">{{ $item->tracking_code }}</span> {{-- Tracking token --}}
                                        <a href="{{ route('reparaciones.ticket', $item->id) }}" target="_blank" title="Imprimir Ticket y Etiqueta" class="px-1.5 py-0.5 text-[10px] font-mono-tech font-bold bg-[#EDE8DE] border border-[#D5CEBF] rounded hover:bg-[#D48B28] transition">QR</a> {{-- Print shortcut --}}
                                    </div> {{-- Close left tokens group --}}
                                    <span class="text-[10px] font-mono-tech font-bold px-2 py-0.5 rounded bg-[#EDE8DE] text-[#1B1D1F]">{{ $days_in_bay }}d en taller</span> {{-- Curing elapsed badge --}}
                                </div> {{-- Close card top row --}}
                                @if (!empty($item->foto_url)) {{-- Check if damage inspection photo exists --}}
                                    <div class="mb-3 rounded-xl overflow-hidden border border-[#D5CEBF] max-h-32"> {{-- Photo wrapper --}}
                                        <img src="{{ asset('storage/' . $item->foto_url) }}" alt="Foto del daño" class="w-full h-32 object-cover" /> {{-- Render ding photo --}}
                                    </div> {{-- Close photo wrapper --}}
                                @endif {{-- Close photo check --}}
                                <h4 class="font-bold text-sm text-[#1B1D1F] leading-snug">{{ $item->tablas?->Modelo ?? 'Tabla' }} <span class="text-xs font-normal text-[#1B1D1F]/65">({{ $item->tablas?->Marca ?? '-' }})</span></h4> {{-- Board info --}}
                                <p class="text-xs text-[#1B1D1F]/80 mt-1 line-clamp-2">{{ $item->Reparacion }}</p> {{-- Damage text --}}
                                <div class="flex items-center justify-between text-xs text-[#1B1D1F]/70 mt-3 pt-2.5 border-t border-[#D5CEBF]"> {{-- Card footer metadata --}}
                                    <span class="font-medium">{{ $item->clientes?->Nombre ?? 'Cliente' }}</span> {{-- Client name --}}
                                    <span class="font-mono-tech font-bold text-[#1B1D1F]">{{ $item->Precio ? ($item->Precio . '€') : '-' }}</span> {{-- Price --}}
                                </div> {{-- Close footer metadata --}}
                                <div class="flex items-center justify-between gap-2 mt-3 pt-1"> {{-- Action buttons bar --}}
                                    <form action="{{ route('reparaciones.update_estado', $item->id) }}" method="POST"> {{-- Move backward form --}}
                                        @csrf {{-- CSRF token --}}
                                        @method('PATCH') {{-- PATCH method --}}
                                        <input type="hidden" name="estado" value="Sin Empezar" /> {{-- Target status --}}
                                        <button type="submit" class="px-2 py-1 text-[#1B1D1F]/60 hover:text-[#B8432F] text-xs font-semibold">← Pausar</button> {{-- Move button --}}
                                    </form> {{-- Close move form --}}
                                    <form action="{{ route('reparaciones.update_estado', $item->id) }}" method="POST"> {{-- Move forward form --}}
                                        @csrf {{-- CSRF token --}}
                                        @method('PATCH') {{-- PATCH method --}}
                                        <input type="hidden" name="estado" value="Terminado" /> {{-- Target status --}}
                                        <button type="submit" class="px-3 py-1 bg-[#2C4A3E] hover:bg-[#1B1D1F] text-[#EDE8DE] rounded-lg text-xs font-bold uppercase tracking-wider transition">Terminar ✓</button> {{-- Move button --}}
                                    </form> {{-- Close move form --}}
                                </div> {{-- Close action bar --}}
                            </div> {{-- Close Card --}}
                        @empty {{-- Empty state block --}}
                            <p class="text-center text-xs font-mono-tech text-[#D5CEBF]/60 py-8">No hay tablas en proceso de resina o lijado.</p> {{-- Empty message --}}
                        @endforelse {{-- Close loop --}}
                    </div> {{-- Close cards stack --}}
                </div> {{-- Close Column 2 --}}

                <div class="bg-[#1B1D1F] rounded-3xl p-4 border-2 border-[#1B1D1F] shadow-xl"> {{-- Column 3: Lista para el Swell / Terminado --}}
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#EDE8DE]/15"> {{-- Column header --}}
                        <div class="flex items-center gap-2"> {{-- Badge and title --}}
                            <span class="w-2.5 h-2.5 rounded-full bg-[#2C4A3E] ring-2 ring-[#EDE8DE]/40"></span> {{-- Military green status dot --}}
                            <h3 class="font-mono-tech font-bold text-xs text-[#EDE8DE] uppercase tracking-wider">3. Lista para el Agua</h3> {{-- Title --}}
                        </div> {{-- Close badge and title --}}
                        <span class="text-xs font-bold font-mono-tech px-2 py-0.5 rounded bg-[#2C4A3E] text-[#EDE8DE]">{{ $terminado->count() }}</span> {{-- Count pill --}}
                    </div> {{-- Close column header --}}
                    <div class="space-y-4"> {{-- Cards stack --}}
                        @forelse ($terminado as $item) {{-- Loop over finished repairs --}}
                            <div class="bg-[#F7F4EC] text-[#1B1D1F] p-4 rounded-2xl border-2 border-[#2C4A3E] shadow-sm hover:shadow-md transition"> {{-- Repair Card --}}
                                <div class="flex items-center justify-between mb-2"> {{-- Card top row --}}
                                    <div class="flex items-center gap-1.5"> {{-- Left tokens group --}}
                                        <span class="font-mono-tech text-xs font-bold text-[#EDE8DE] bg-[#2C4A3E] px-2 py-0.5 rounded">{{ $item->tracking_code }}</span> {{-- Tracking token --}}
                                        <a href="{{ route('reparaciones.ticket', $item->id) }}" target="_blank" title="Imprimir Ticket y Etiqueta" class="px-1.5 py-0.5 text-[10px] font-mono-tech font-bold bg-[#EDE8DE] border border-[#D5CEBF] rounded hover:bg-[#D48B28] transition">QR</a> {{-- Print shortcut --}}
                                    </div> {{-- Close left tokens group --}}
                                    <span class="text-[11px] font-mono-tech text-[#2C4A3E] font-bold">✓ LISTA</span> {{-- Completed flag --}}
                                </div> {{-- Close card top row --}}
                                @if (!empty($item->foto_url)) {{-- Check if damage inspection photo exists --}}
                                    <div class="mb-3 rounded-xl overflow-hidden border border-[#D5CEBF] max-h-32"> {{-- Photo wrapper --}}
                                        <img src="{{ asset('storage/' . $item->foto_url) }}" alt="Foto del daño" class="w-full h-32 object-cover" /> {{-- Render ding photo --}}
                                    </div> {{-- Close photo wrapper --}}
                                @endif {{-- Close photo check --}}
                                <h4 class="font-bold text-sm text-[#1B1D1F] leading-snug">{{ $item->tablas?->Modelo ?? 'Tabla' }} <span class="text-xs font-normal text-[#1B1D1F]/65">({{ $item->tablas?->Marca ?? '-' }})</span></h4> {{-- Board info --}}
                                <p class="text-xs text-[#1B1D1F]/80 mt-1 line-clamp-2">{{ $item->Reparacion }}</p> {{-- Damage text --}}
                                <div class="flex items-center justify-between text-xs text-[#1B1D1F]/70 mt-3 pt-2.5 border-t border-[#D5CEBF]"> {{-- Card footer metadata --}}
                                    <span class="font-medium">{{ $item->clientes?->Nombre ?? 'Cliente' }}</span> {{-- Client name --}}
                                    <span class="font-mono-tech font-bold text-[#2C4A3E]">{{ $item->Precio ? ($item->Precio . '€') : '-' }}</span> {{-- Price --}}
                                </div> {{-- Close footer metadata --}}
                                <div class="flex flex-wrap items-center justify-between gap-2 mt-3 pt-1"> {{-- Action buttons bar --}}
                                    <form action="{{ route('reparaciones.update_estado', $item->id) }}" method="POST"> {{-- Reopen repair form --}}
                                        @csrf {{-- CSRF token --}}
                                        @method('PATCH') {{-- PATCH method --}}
                                        <input type="hidden" name="estado" value="En Proceso" /> {{-- Target status --}}
                                        <button type="submit" class="px-2 py-1 text-[#1B1D1F]/60 hover:text-[#B8432F] text-xs font-semibold">Reabrir</button> {{-- Move button --}}
                                    </form> {{-- Close reopen form --}}
                                    <div class="flex items-center gap-1.5"> {{-- Actions group --}}
                                        @if (!empty($item->clientes?->Telefono)) {{-- WhatsApp button conditional --}}
                                            @php // Calculate clean phone and text
                                                $clean_phone = preg_replace('/[^0-9]/', '', $item->clientes->Telefono); // Clean numeric phone
                                                $wa_msg = urlencode("¡Buenas {$item->clientes->Nombre}! Tu tabla {$item->tablas?->Modelo} ya está reparada y lista para recoger en el taller. Código: {$item->tracking_code}. Puedes ver el resultado aquí: " . route('reparaciones.track', ['code' => $item->tracking_code])); // Encode text
                                            @endphp {{-- End PHP computation block --}}
                                            <a href="https://wa.me/{{ $clean_phone }}?text={{ $wa_msg }}" target="_blank" class="px-2.5 py-1 text-xs font-bold text-[#EDE8DE] bg-[#2C4A3E] hover:bg-[#1B1D1F] rounded-lg transition flex items-center gap-1 shadow-sm">Avisar WhatsApp</a> {{-- WhatsApp link --}}
                                        @endif {{-- Close WhatsApp check --}}
                                        <a href="{{ route('reparaciones.track', $item->tracking_code) }}" target="_blank" class="px-2 py-1 text-xs font-bold text-[#1B1D1F] bg-[#EDE8DE] hover:bg-[#D48B28] border border-[#D5CEBF] rounded-lg transition">Portal ↗</a> {{-- Tracking portal link --}}
                                    </div> {{-- Close actions group --}}
                                </div> {{-- Close action bar --}}
                            </div> {{-- Close Card --}}
                        @empty {{-- Empty state block --}}
                            <p class="text-center text-xs font-mono-tech text-[#D5CEBF]/60 py-8">No hay tablas terminadas esperando recogida.</p> {{-- Empty message --}}
                        @endforelse {{-- Close loop --}}
                    </div> {{-- Close cards stack --}}
                </div> {{-- Close Column 3 --}}
            </div> {{-- Close Kanban grid --}}
        </div> {{-- Close width container --}}
    </div> {{-- Close padding container --}}
</x-app-layout> {{-- Close layout --}}
