<div class="space-y-6" x-data="{ {{-- Alpine state manager for quick intake, ding map and presets --}}
    client_mode: '{{ empty($clientes) || $clientes->isEmpty() ? 'new' : 'existing' }}', {{-- Client mode toggle --}}
    board_mode: '{{ empty($tablas) || $tablas->isEmpty() ? 'new' : 'existing' }}', {{-- Board mode toggle --}}
    selected_zone: '', {{-- Selected surfboard SVG zone --}}
    resin_type: '', {{-- Selected resin type --}}
    apply_preset(desc_text, price_val) { {{-- Helper to populate damage and price from quick preset --}}
        const desc_el = document.getElementById('Reparacion'); // Get description input
        const price_el = document.getElementById('Precio'); // Get price input
        if (desc_el) { desc_el.value = desc_text + (this.selected_zone ? ' (' + this.selected_zone + ')' : ''); } // Set description
        if (price_el) { price_el.value = price_val; } // Set price
    }, {{-- End apply_preset --}}
    toggle_zone(zone_name) { {{-- Helper to mark damage zone on surfboard SVG --}}
        this.selected_zone = (this.selected_zone === zone_name) ? '' : zone_name; // Toggle zone
        const obs_el = document.getElementById('Observaciones'); // Get notes textarea
        if (obs_el && this.selected_zone && !obs_el.value.includes('Zona: ' + this.selected_zone)) { // Avoid duplicates
            obs_el.value = (obs_el.value ? obs_el.value + ' | ' : '') + 'Zona: ' + this.selected_zone; // Append zone tag
        } // Close append check
    }, {{-- End toggle_zone --}}
    set_resin(type_label) { {{-- Helper to tag resin type in technical notes --}}
        this.resin_type = type_label; // Store active resin
        const obs_el = document.getElementById('Observaciones'); // Get notes textarea
        if (obs_el) { // Ensure element exists
            obs_el.value = obs_el.value.replace(/\s*\|\s*Resina:\s*(PU|Epoxy)|Resina:\s*(PU|Epoxy)\s*\|\s*|Resina:\s*(PU|Epoxy)/g, '').trim(); // Clean previous tag
            obs_el.value = (obs_el.value ? obs_el.value + ' | ' : '') + 'Resina: ' + type_label; // Append new resin tag
        } // Close element check
    } {{-- End set_resin --}}
}"> {{-- Close Alpine root --}}
    @if ($errors->any()) {{-- Display validation error alerts block --}}
        <div class="p-4 text-xs font-mono-tech text-[#EDE8DE] bg-[#B8432F] rounded-2xl border-2 border-[#1B1D1F]"> {{-- Alert container --}}
            <ul class="list-disc pl-5 space-y-1"> {{-- Bulleted list --}}
                @foreach ($errors->all() as $error_msg) {{-- Loop validation errors --}}
                    <li>{{ $error_msg }}</li> {{-- Output single validation message --}}
                @endforeach {{-- Close loop --}}
            </ul> {{-- Close list --}}
        </div> {{-- Close alert --}}
    @endif {{-- Close error block --}}

    <div class="p-5 bg-[#F7F4EC] rounded-2xl border-2 border-[#D5CEBF]"> {{-- Client intake section --}}
        <div class="flex items-center justify-between mb-3"> {{-- Section header with mode switcher --}}
            <label class="text-xs font-mono-tech font-bold uppercase tracking-wider text-[#1B1D1F]">1. Rider / Cliente Propietario *</label> {{-- Step label --}}
            <div class="inline-flex rounded-lg overflow-hidden border border-[#1B1D1F]" role="group"> {{-- Mode switcher buttons group --}}
                <button type="button" @click="client_mode = 'existing'" :class="client_mode === 'existing' ? 'bg-[#1B1D1F] text-[#EDE8DE]' : 'bg-[#EDE8DE] text-[#1B1D1F]'" class="px-3 py-1 text-xs font-bold transition">Existente</button> {{-- Existing tab button --}}
                <button type="button" @click="client_mode = 'new'" :class="client_mode === 'new' ? 'bg-[#D48B28] text-[#1B1D1F]' : 'bg-[#EDE8DE] text-[#1B1D1F]'" class="px-3 py-1 text-xs font-bold border-l border-[#1B1D1F] transition">+ Nuevo Rider</button> {{-- New tab button --}}
            </div> {{-- Close button group --}}
        </div> {{-- Close section header --}}
        <div x-show="client_mode === 'existing'"> {{-- Existing client dropdown view --}}
            <select name="Cliente_id" id="Cliente_id" class="w-full rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm font-medium focus:ring-[#D48B28] focus:border-[#1B1D1F]"> {{-- Select element --}}
                <option value="">-- Selecciona un cliente registrado --</option> {{-- Placeholder option --}}
                @foreach ($clientes as $cliente_option) {{-- Loop available clients --}}
                    <option value="{{ $cliente_option->id }}" {{ (old('Cliente_id', $reparacion->Cliente_id ?? '') == $cliente_option->id) ? 'selected' : '' }}>{{ $cliente_option->Nombre }} {{ $cliente_option->Apellido }} ({{ $cliente_option->Telefono }})</option> {{-- Option --}}
                @endforeach {{-- Close loop --}}
            </select> {{-- Close select --}}
        </div> {{-- Close existing client view --}}
        <div x-show="client_mode === 'new'" class="grid grid-cols-1 sm:grid-cols-3 gap-3"> {{-- Quick intake new client inputs --}}
            <input type="text" name="nuevo_cliente_nombre" value="{{ old('nuevo_cliente_nombre') }}" placeholder="Nombre y Apellidos *" class="rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Client name input --}}
            <input type="text" name="nuevo_cliente_telefono" value="{{ old('nuevo_cliente_telefono') }}" placeholder="Teléfono / WhatsApp" class="rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Client phone input --}}
            <input type="email" name="nuevo_cliente_email" value="{{ old('nuevo_cliente_email') }}" placeholder="Email (opcional)" class="rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Client email input --}}
        </div> {{-- Close new client inputs --}}
    </div> {{-- Close client intake section --}}

    <div class="p-5 bg-[#F7F4EC] rounded-2xl border-2 border-[#D5CEBF]"> {{-- Surfboard intake section --}}
        <div class="flex items-center justify-between mb-3"> {{-- Section header with mode switcher --}}
            <label class="text-xs font-mono-tech font-bold uppercase tracking-wider text-[#1B1D1F]">2. Tabla de Surf *</label> {{-- Step label --}}
            <div class="inline-flex rounded-lg overflow-hidden border border-[#1B1D1F]" role="group"> {{-- Mode switcher buttons group --}}
                <button type="button" @click="board_mode = 'existing'" :class="board_mode === 'existing' ? 'bg-[#1B1D1F] text-[#EDE8DE]' : 'bg-[#EDE8DE] text-[#1B1D1F]'" class="px-3 py-1 text-xs font-bold transition">Existente</button> {{-- Existing tab button --}}
                <button type="button" @click="board_mode = 'new'" :class="board_mode === 'new' ? 'bg-[#D48B28] text-[#1B1D1F]' : 'bg-[#EDE8DE] text-[#1B1D1F]'" class="px-3 py-1 text-xs font-bold border-l border-[#1B1D1F] transition">+ Nueva Tabla</button> {{-- New tab button --}}
            </div> {{-- Close button group --}}
        </div> {{-- Close section header --}}
        <div x-show="board_mode === 'existing'"> {{-- Existing board dropdown view --}}
            <select name="Tabla_id" id="Tabla_id" class="w-full rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm font-medium focus:ring-[#D48B28] focus:border-[#1B1D1F]"> {{-- Select element --}}
                <option value="">-- Selecciona una tabla del catálogo --</option> {{-- Placeholder option --}}
                @foreach ($tablas as $tabla_option) {{-- Loop available boards --}}
                    <option value="{{ $tabla_option->id }}" {{ (old('Tabla_id', $reparacion->Tabla_id ?? '') == $tabla_option->id) ? 'selected' : '' }}>{{ $tabla_option->Modelo }} - {{ $tabla_option->Marca }} {{ $tabla_option->Color ? '(' . $tabla_option->Color . ')' : '' }}</option> {{-- Option --}}
                @endforeach {{-- Close loop --}}
            </select> {{-- Close select --}}
        </div> {{-- Close existing board view --}}
        <div x-show="board_mode === 'new'" class="grid grid-cols-1 sm:grid-cols-3 gap-3"> {{-- Quick intake new board inputs --}}
            <input type="text" name="nuevo_tabla_modelo" value="{{ old('nuevo_tabla_modelo') }}" placeholder="Modelo (Ej. Driver 3.0 6'0) *" class="rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Board model input --}}
            <input type="text" name="nuevo_tabla_marca" value="{{ old('nuevo_tabla_marca') }}" placeholder="Marca / Shaper (Ej. Pukas)" class="rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Board brand input --}}
            <input type="text" name="nuevo_tabla_color" value="{{ old('nuevo_tabla_color') }}" placeholder="Color / Quillas (opcional)" class="rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Board color input --}}
        </div> {{-- Close new board inputs --}}
    </div> {{-- Close surfboard intake section --}}

    <div class="p-5 bg-[#F7F4EC] rounded-2xl border-2 border-[#D5CEBF] space-y-5"> {{-- Damage details, SVG Ding Map & Presets --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2"> {{-- Section heading --}}
            <label class="text-xs font-mono-tech font-bold uppercase tracking-wider text-[#1B1D1F]">3. Mapa de Daños, Tarifario Rápido y Diagnóstico *</label> {{-- Label --}}
            <div class="flex items-center gap-1.5 text-[11px] font-mono-tech"> {{-- Resin selector --}}
                <span class="text-[#1B1D1F]/65">Resina:</span> {{-- Resin label --}}
                <button type="button" @click="set_resin('PU')" :class="resin_type === 'PU' ? 'bg-[#1B1D1F] text-[#EDE8DE]' : 'bg-[#EDE8DE] text-[#1B1D1F]'" class="px-2 py-0.5 rounded border border-[#1B1D1F]/40 font-bold transition">PU Poliéster</button> {{-- PU pill --}}
                <button type="button" @click="set_resin('Epoxy')" :class="resin_type === 'Epoxy' ? 'bg-[#2C4A3E] text-[#EDE8DE]' : 'bg-[#EDE8DE] text-[#1B1D1F]'" class="px-2 py-0.5 rounded border border-[#1B1D1F]/40 font-bold transition">Epoxy</button> {{-- Epoxy pill --}}
            </div> {{-- Close resin selector --}}
        </div> {{-- Close heading --}}

        <div class="grid md:grid-cols-12 gap-5 items-center bg-[#EDE8DE] p-4 rounded-2xl border border-[#D5CEBF]"> {{-- Ding Map + Presets grid --}}
            <div class="md:col-span-5 flex flex-col items-center space-y-2"> {{-- Interactive Surfboard SVG Ding Map --}}
                <span class="text-[10px] font-mono-tech uppercase font-bold text-[#1B1D1F]/70">Pulsa la zona del golpe</span> {{-- Helper label --}}
                <svg viewBox="0 0 180 340" class="w-36 h-60 drop-shadow-sm select-none"> {{-- Surfboard silhouette SVG --}}
                    <path d="M90 10 C128 45, 146 115, 140 205 C135 265, 120 305, 114 326 L66 326 C60 305, 45 265, 40 205 C34 115, 52 45, 90 10 Z" fill="#F7F4EC" stroke="#1B1D1F" stroke-width="3" /> {{-- Board outline --}}
                    <line x1="90" y1="12" x2="90" y2="325" stroke="#D5CEBF" stroke-width="2" /> {{-- Stringer center line --}}
                    <circle @click="toggle_zone('Nose')" cx="90" cy="40" r="16" :fill="selected_zone === 'Nose' ? '#B8432F' : '#EDE8DE'" stroke="#1B1D1F" stroke-width="2" class="cursor-pointer transition" /> {{-- Nose zone --}}
                    <text x="90" y="43" text-anchor="middle" font-size="8" font-family="monospace" font-weight="bold" :fill="selected_zone === 'Nose' ? '#EDE8DE' : '#1B1D1F'" class="pointer-events-none">NOSE</text> {{-- Nose label --}}
                    <rect @click="toggle_zone('Canto Izq')" x="30" y="135" width="32" height="54" rx="8" :fill="selected_zone === 'Canto Izq' ? '#D48B28' : '#EDE8DE'" stroke="#1B1D1F" stroke-width="2" class="cursor-pointer transition" /> {{-- Left rail zone --}}
                    <text x="46" y="165" text-anchor="middle" font-size="7" font-family="monospace" font-weight="bold" :fill="selected_zone === 'Canto Izq' ? '#1B1D1F' : '#1B1D1F'" class="pointer-events-none">IZQ</text> {{-- Left rail label --}}
                    <rect @click="toggle_zone('Canto Der')" x="118" y="135" width="32" height="54" rx="8" :fill="selected_zone === 'Canto Der' ? '#D48B28' : '#EDE8DE'" stroke="#1B1D1F" stroke-width="2" class="cursor-pointer transition" /> {{-- Right rail zone --}}
                    <text x="134" y="165" text-anchor="middle" font-size="7" font-family="monospace" font-weight="bold" :fill="selected_zone === 'Canto Der' ? '#1B1D1F' : '#1B1D1F'" class="pointer-events-none">DER</text> {{-- Right rail label --}}
                    <circle @click="toggle_zone('Deck / Centro')" cx="90" cy="162" r="18" :fill="selected_zone === 'Deck / Centro' ? '#2C4A3E' : '#EDE8DE'" stroke="#1B1D1F" stroke-width="2" class="cursor-pointer transition" /> {{-- Center deck zone --}}
                    <text x="90" y="165" text-anchor="middle" font-size="7" font-family="monospace" font-weight="bold" :fill="selected_zone === 'Deck / Centro' ? '#EDE8DE' : '#1B1D1F'" class="pointer-events-none">DECK</text> {{-- Deck label --}}
                    <rect @click="toggle_zone('Quillas / Tail')" x="64" y="268" width="52" height="36" rx="8" :fill="selected_zone === 'Quillas / Tail' ? '#B8432F' : '#EDE8DE'" stroke="#1B1D1F" stroke-width="2" class="cursor-pointer transition" /> {{-- Fins & Tail zone --}}
                    <text x="90" y="289" text-anchor="middle" font-size="7" font-family="monospace" font-weight="bold" :fill="selected_zone === 'Quillas / Tail' ? '#EDE8DE' : '#1B1D1F'" class="pointer-events-none">QUILLAS</text> {{-- Tail label --}}
                </svg> {{-- Close SVG --}}
                <span class="text-[11px] font-mono-tech font-bold text-[#B8432F]" x-show="selected_zone" x-text="'Zona: ' + selected_zone"></span> {{-- Active zone readout --}}
            </div> {{-- Close SVG col --}}

            <div class="md:col-span-7 space-y-2.5"> {{-- Quick workshop presets col --}}
                <span class="text-[10px] font-mono-tech uppercase font-bold text-[#1B1D1F]/70 block">Tarifario rápido (1 clic rellena daño y precio)</span> {{-- Presets title --}}
                <div class="flex flex-wrap gap-2"> {{-- Preset buttons wrap --}}
                    <button type="button" @click="apply_preset('Toque simple con entrada de agua', 35)" class="px-3 py-1.5 rounded-xl bg-[#F7F4EC] hover:bg-[#D48B28] border border-[#1B1D1F]/40 text-xs font-semibold text-[#1B1D1F] transition">Toque simple · 35€</button> {{-- Preset 1 --}}
                    <button type="button" @click="apply_preset('Reconstrucción de cajetín FCS II / Futures', 65)" class="px-3 py-1.5 rounded-xl bg-[#F7F4EC] hover:bg-[#D48B28] border border-[#1B1D1F]/40 text-xs font-semibold text-[#1B1D1F] transition">Cajetín Quilla · 65€</button> {{-- Preset 2 --}}
                    <button type="button" @click="apply_preset('Delaminación y laminado de fibra 4oz', 55)" class="px-3 py-1.5 rounded-xl bg-[#F7F4EC] hover:bg-[#D48B28] border border-[#1B1D1F]/40 text-xs font-semibold text-[#1B1D1F] transition">Delaminación · 55€</button> {{-- Preset 3 --}}
                    <button type="button" @click="apply_preset('Rotura de Nose o Tail con relleno foam', 45)" class="px-3 py-1.5 rounded-xl bg-[#F7F4EC] hover:bg-[#D48B28] border border-[#1B1D1F]/40 text-xs font-semibold text-[#1B1D1F] transition">Nose / Tail · 45€</button> {{-- Preset 4 --}}
                    <button type="button" @click="apply_preset('Tabla partida por la mitad con refuerzo carbono', 140)" class="px-3 py-1.5 rounded-xl bg-[#F7F4EC] hover:bg-[#B8432F] hover:text-[#EDE8DE] border border-[#1B1D1F]/40 text-xs font-semibold text-[#1B1D1F] transition">Tabla Partida · 140€</button> {{-- Preset 5 --}}
                </div> {{-- Close preset buttons --}}
            </div> {{-- Close presets col --}}
        </div> {{-- Close Ding Map + Presets grid --}}

        <div> {{-- Damage description field --}}
            <label for="Reparacion" class="block text-xs font-bold text-[#1B1D1F] mb-1">Descripción del trabajo *</label> {{-- Label --}}
            <input type="text" name="Reparacion" id="Reparacion" required value="{{ old('Reparacion', $reparacion->Reparacion ?? '') }}" placeholder="Ej. Toque profundo en canto izquierdo con entrada de agua" class="w-full rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Input --}}
        </div> {{-- Close damage field --}}

        <div> {{-- Photo upload field container --}}
            <label class="block text-xs font-mono-tech font-bold uppercase tracking-wider text-[#1B1D1F]/75 mb-1">Foto del Toque / Ding (Cámara o Archivo)</label> {{-- Photo label --}}
            <input type="file" name="foto" id="foto" accept="image/*" capture="environment" class="w-full text-xs text-[#1B1D1F]/70 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border file:border-[#1B1D1F] file:text-xs file:font-bold file:bg-[#D48B28] file:text-[#1B1D1F] hover:file:bg-[#1B1D1F] hover:file:text-[#EDE8DE] cursor-pointer" /> {{-- File input --}}
            @if (!empty($reparacion->foto_url)) {{-- If existing photo exists in edit mode --}}
                <div class="mt-2 flex items-center gap-3"> {{-- Thumbnail row --}}
                    <img src="{{ asset('storage/' . $reparacion->foto_url) }}" alt="Foto actual" class="w-16 h-16 object-cover rounded-xl border border-[#1B1D1F]" /> {{-- Thumbnail image --}}
                    <span class="text-xs text-[#1B1D1F]/70">Foto actual guardada. Puedes seleccionar otra para reemplazarla.</span> {{-- Explanatory label --}}
                </div> {{-- Close thumbnail row --}}
            @endif {{-- Close existing photo conditional --}}
        </div> {{-- Close photo field --}}

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3"> {{-- Status, date and price row --}}
            <div> {{-- Arrival date container --}}
                <label for="Fecha_llegada" class="block text-xs font-bold text-[#1B1D1F] mb-1">Fecha de Recepción *</label> {{-- Label --}}
                <input type="date" name="Fecha_llegada" id="Fecha_llegada" required value="{{ old('Fecha_llegada', $reparacion->Fecha_llegada ?? date('Y-m-d')) }}" class="w-full rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Input --}}
            </div> {{-- Close arrival date container --}}
            <div> {{-- Status container --}}
                <label for="Estado" class="block text-xs font-bold text-[#1B1D1F] mb-1">Fase Inicial *</label> {{-- Label --}}
                <select name="Estado" id="Estado" required class="w-full rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]"> {{-- Select --}}
                    <option value="Sin Empezar" {{ old('Estado', $reparacion->Estado ?? 'Sin Empezar') === 'Sin Empezar' ? 'selected' : '' }}>1. Diagnóstico (Sin Empezar)</option> {{-- Option 1 --}}
                    <option value="En Proceso" {{ old('Estado', $reparacion->Estado ?? '') === 'En Proceso' ? 'selected' : '' }}>2. Fibra & Curado (En Proceso)</option> {{-- Option 2 --}}
                    <option value="Terminado" {{ old('Estado', $reparacion->Estado ?? '') === 'Terminado' ? 'selected' : '' }}>3. Lista para el Agua (Terminado)</option> {{-- Option 3 --}}
                </select> {{-- Close select --}}
            </div> {{-- Close status container --}}
            <div> {{-- Price container --}}
                <label for="Precio" class="block text-xs font-bold text-[#1B1D1F] mb-1">Presupuesto (€)</label> {{-- Label --}}
                <input type="number" step="0.01" min="0" name="Precio" id="Precio" value="{{ old('Precio', $reparacion->Precio ?? '') }}" placeholder="Ej. 35.00" class="w-full rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] font-mono-tech font-bold text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]" /> {{-- Input --}}
            </div> {{-- Close price container --}}
        </div> {{-- Close status, date and price row --}}

        <div> {{-- Observations container --}}
            <label for="Observaciones" class="block text-xs font-bold text-[#1B1D1F] mb-1">Notas técnicas para el shaper / taller</label> {{-- Label --}}
            <textarea name="Observaciones" id="Observaciones" rows="2" placeholder="Tipo de fibra (4oz/6oz), resina, punto de recogida o entrega urgente..." class="w-full rounded-xl border-[#D5CEBF] bg-[#EDE8DE] text-[#1B1D1F] text-sm focus:ring-[#D48B28] focus:border-[#1B1D1F]">{{ old('Observaciones', $reparacion->Observaciones ?? '') }}</textarea> {{-- Textarea --}}
        </div> {{-- Close observations container --}}
    </div> {{-- Close damage details section --}}

    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#D5CEBF]"> {{-- Actions bar --}}
        <a href="{{ route('reparaciones.kanban') }}" class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[#1B1D1F] bg-[#EDE8DE] rounded-xl border border-[#D5CEBF] hover:bg-[#D5CEBF] transition">Cancelar</a> {{-- Cancel button --}}
        <button type="submit" class="px-6 py-2.5 text-xs font-heritage font-black uppercase tracking-wider text-[#EDE8DE] bg-[#2C4A3E] rounded-xl hover:bg-[#1B1D1F] border border-[#1B1D1F] shadow-sm transition">Guardar y Generar Token QR →</button> {{-- Submit button --}}
    </div> {{-- Close actions bar --}}
</div> {{-- Close form root container --}}
