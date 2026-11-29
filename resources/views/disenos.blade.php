<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Wipeout — Explorador Visual de Direcciones de Diseño</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400&family=Oswald:wght@500;700&family=Syne:wght@700;800&family=Fraunces:opsz,wght@9..144,600;700&family=Space+Mono:wght@400;700&display=swap');

    .font-editorial { font-family: 'Newsreader', Georgia, 'Times New Roman', serif; }
    .font-heritage { font-family: 'Oswald', 'Impact', sans-serif; letter-spacing: 0.04em; }
    .font-nordic { font-family: 'Syne', -apple-system, sans-serif; letter-spacing: -0.02em; }
    .font-solsal { font-family: 'Fraunces', Baskerville, 'Palatino Linotype', serif; }
    .font-mono-tech { font-family: 'Space Mono', 'SFMono-Regular', Menlo, monospace; }
  </style>
</head>
<body class="bg-[#101216] text-zinc-100 antialiased p-3 sm:p-6 font-sans">
  <div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-zinc-900/90 border border-zinc-800 rounded-2xl p-5 shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full text-[10px] font-mono uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/30">
          <span>🏄‍♂️</span> SISTEMA DE DISEÑO — SURF SHAPERS & DING REPAIR
        </div>
        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white mt-1.5">
          Propuestas Visuales de Identidad
        </h1>
        <p class="text-xs text-zinc-400 mt-1 max-w-xl">
          Explora visualmente las 4 direcciones artísticas creadas para Wipeout: paletas del océano y arena, tipografía editorial, tickets físicos de taller y estética sin clichés de IA.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <div class="flex bg-zinc-800 p-1 rounded-xl border border-zinc-700 text-xs">
          <button id="view-tabs-btn" onclick="switchView('tabs')" class="px-3 py-1.5 rounded-lg font-bold transition bg-white text-zinc-900 shadow">
            Vista Detalle
          </button>
          <button id="view-grid-btn" onclick="switchView('grid')" class="px-3 py-1.5 rounded-lg font-bold transition text-zinc-400 hover:text-white">
            Ver las 4 juntas
          </button>
        </div>
      </div>
    </div>

    <!-- TABS BAR -->
    <div id="tabs-bar" class="grid grid-cols-2 sm:grid-cols-4 gap-2">
      <button onclick="setTheme('editorial')" id="tab-editorial" class="theme-tab p-3.5 rounded-xl border text-left transition flex flex-col justify-between bg-[#FAF8F5] text-zinc-900 border-white shadow-lg ring-2 ring-amber-500">
        <div>
          <span class="text-[10px] font-mono font-bold tracking-wider uppercase text-stone-500 block">Propuesta 01</span>
          <span class="font-bold text-sm block mt-0.5 font-editorial text-[#0A192F]">Coastal Editorial</span>
        </div>
        <span class="text-[11px] text-stone-600 mt-2 line-clamp-1">The Surfer's Journal · Album Surf</span>
      </button>

      <button onclick="setTheme('heritage')" id="tab-heritage" class="theme-tab p-3.5 rounded-xl border text-left transition flex flex-col justify-between bg-zinc-900/60 text-zinc-300 border-zinc-800 hover:border-zinc-700">
        <div>
          <span class="text-[10px] font-mono font-bold tracking-wider uppercase text-zinc-500 block">Propuesta 02</span>
          <span class="font-bold text-sm block mt-0.5 font-heritage tracking-wide text-white">Pacific Heritage</span>
        </div>
        <span class="text-[11px] text-zinc-400 mt-2 line-clamp-1">Deus Ex Machina · Taller Crudo</span>
      </button>

      <button onclick="setTheme('nordic')" id="tab-nordic" class="theme-tab p-3.5 rounded-xl border text-left transition flex flex-col justify-between bg-zinc-900/60 text-zinc-300 border-zinc-800 hover:border-zinc-700">
        <div>
          <span class="text-[10px] font-mono font-bold tracking-wider uppercase text-zinc-500 block">Propuesta 03</span>
          <span class="font-bold text-sm block mt-0.5 font-nordic text-white">Nordic Maritime</span>
        </div>
        <span class="text-[11px] text-zinc-400 mt-2 line-clamp-1">Finisterre · Atlántico Frío</span>
      </button>

      <button onclick="setTheme('solsal')" id="tab-solsal" class="theme-tab p-3.5 rounded-xl border text-left transition flex flex-col justify-between bg-zinc-900/60 text-zinc-300 border-zinc-800 hover:border-zinc-700">
        <div>
          <span class="text-[10px] font-mono font-bold tracking-wider uppercase text-zinc-500 block">Propuesta 04</span>
          <span class="font-bold text-sm block mt-0.5 font-solsal text-white">Sol & Sal</span>
        </div>
        <span class="text-[11px] text-zinc-400 mt-2 line-clamp-1">Mollusk · Almond · Byron Bay</span>
      </button>
    </div>

    <!-- DETAIL VIEW -->
    <div id="detail-view" class="space-y-6">
      <div id="meta-card" class="bg-zinc-900/90 border border-zinc-800 rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2">
            <span id="meta-pill" class="text-[11px] font-mono font-bold px-2 py-0.5 rounded bg-amber-500/20 text-amber-400">PROPUESTA ACTIVA</span>
            <span id="meta-ref" class="text-xs font-mono text-zinc-400">Inspiración: The Surfer's Journal · Album Surf</span>
          </div>
          <h2 id="meta-title" class="text-xl sm:text-2xl font-black text-white mt-1">01. Coastal Editorial & Shaper's Journal</h2>
          <p id="meta-desc" class="text-xs text-zinc-400 mt-1 max-w-2xl leading-relaxed">
            Estética de revista de surf de lujo combinada con el silencio y la luz natural de una shaping bay. Papel de imprenta grueso, tipografía serif literaria, tonos marinos profundos y detalles técnicos de resina translúcida.
          </p>
        </div>

        <div class="bg-zinc-950/80 p-3 rounded-xl border border-zinc-800 shrink-0">
          <span class="text-[10px] font-mono text-zinc-400 uppercase tracking-wider block mb-2">Paleta Cromática:</span>
          <div id="meta-swatches" class="flex items-center gap-2"></div>
        </div>
      </div>

      <!-- LIVE MOCKUP FRAME -->
      <div id="mockup-frame" class="rounded-2xl overflow-hidden transition-all duration-300 border shadow-2xl p-5 sm:p-8 bg-[#FAF8F5] text-zinc-900 border-stone-300">
        <div id="frame-header" class="flex items-center justify-between border-b pb-4 mb-6 border-stone-200">
          <div class="flex items-center gap-3">
            <div id="frame-logo-mark" class="w-8 h-8 rounded bg-[#0A192F] text-white flex items-center justify-center font-bold text-xs">W</div>
            <div>
              <span id="frame-brand-name" class="font-black text-sm tracking-tight uppercase block text-[#0A192F]">WIPEOUT</span>
              <span id="frame-brand-tag" class="text-[9px] font-mono tracking-wider text-stone-500 uppercase">Shaping Bay & Ding Repair</span>
            </div>
          </div>
          <div class="hidden sm:flex items-center gap-5 text-xs font-semibold uppercase tracking-wider text-stone-600">
            <span>Rastrear Tabla</span>
            <span>El Taller</span>
            <span>Tarifas Resina</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs font-semibold px-2.5 py-1 rounded cursor-pointer border border-stone-300 hover:bg-stone-100">Acceso</span>
            <span id="frame-cta-btn" class="text-xs font-bold px-3 py-1 rounded text-white bg-[#0A192F] transition cursor-pointer">Alta Taller</span>
          </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-center pb-8 border-b border-stone-200">
          <div class="lg:col-span-7 space-y-4">
            <div id="hero-badge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[10px] font-mono uppercase tracking-wider font-bold bg-[#F2ECE1] text-[#3E4E50]">
              <span>//</span> GESTIÓN DE TABLAS PARA SHAPERS & WORKSHOPS
            </div>
            <h3 id="hero-headline" class="text-2xl sm:text-4xl font-black tracking-tight leading-[1.15] font-editorial text-[#0A192F]">
              De la resina al agua. Sin llamadas ni libretas.
            </h3>
            <p id="hero-subhead" class="text-xs sm:text-sm text-stone-600 leading-relaxed">
              Recepción rápida de toques a pie de potro, etiqueta física numerada con QR para la tabla y seguimiento online en tiempo real para que tus clientes sepan cuándo secó la resina.
            </p>

            <div id="search-box" class="bg-white p-3 rounded-xl border border-stone-300 shadow-sm max-w-md mt-4">
              <span class="text-[9px] font-mono font-bold uppercase text-stone-400 block mb-1">Buscar estado de reparación</span>
              <div class="flex gap-2">
                <input type="text" value="WP-ZARAUTZ-04" readonly class="flex-1 font-mono text-xs tracking-wider px-3 py-1.5 rounded bg-stone-50 border border-stone-200 text-stone-800 uppercase" />
                <button id="search-btn" class="px-3.5 py-1.5 rounded text-xs font-bold uppercase tracking-wider text-white bg-[#0A192F] shrink-0">Rastrear</button>
              </div>
              <div class="mt-2 text-[10px] text-stone-500 flex justify-between">
                <span>Tabla: <strong>Lost Driver 3.0 (6'0")</strong></span>
                <span id="status-pill-1" class="text-amber-700 font-bold font-mono">FIBRA LAMINADA</span>
              </div>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div id="ticket-card" class="bg-white border-2 border-[#0A192F] rounded-xl p-4 shadow-[5px_5px_0px_0px_rgba(10,25,47,0.15)] space-y-3">
              <div class="flex items-start justify-between border-b-2 border-stone-800 pb-2">
                <div>
                  <span class="text-[8px] font-mono font-bold uppercase px-1.5 py-0.5 bg-[#0A192F] text-white rounded">ORDEN DE TALLER</span>
                  <h4 class="font-extrabold text-xs uppercase mt-1">Zarautz Surf Craft Co.</h4>
                  <p class="text-[9px] font-mono text-stone-500">Bahía 02 · Potro de Resina</p>
                </div>
                <div class="text-right">
                  <span class="text-[8px] uppercase font-mono text-stone-400">Orden:</span>
                  <div id="ticket-code" class="font-mono text-base font-black text-[#C87D32]">WP-7821</div>
                </div>
              </div>

              <div class="space-y-1.5 text-[11px]">
                <div class="flex justify-between py-0.5 border-b border-stone-100">
                  <span class="text-stone-500">Rider:</span>
                  <strong>Aitor Mendizabal</strong>
                </div>
                <div class="flex justify-between py-0.5 border-b border-stone-100">
                  <span class="text-stone-500">Tabla:</span>
                  <span>Pukas Tasty Treat (Epoxy)</span>
                </div>
                <div class="flex justify-between py-0.5 border-b border-stone-100">
                  <span class="text-stone-500">Medidas:</span>
                  <span class="font-mono text-[10px]">5'11" x 19 1/4" x 2 3/8" · 28.5L</span>
                </div>
                <div class="flex justify-between py-0.5 border-b border-stone-100">
                  <span class="text-stone-500">Daño:</span>
                  <span class="text-stone-800 font-semibold">Canto delaminado + fisura quilla</span>
                </div>
              </div>

              <div class="py-1 text-center font-mono text-[8px] text-stone-400 uppercase tracking-widest border-y border-dashed border-stone-300">
                ✂ RESGUARDO IMPRESO PARA EL CLIENTE (CON QR) ✂
              </div>

              <div class="flex items-center justify-between text-xs pt-0.5">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 bg-stone-100 rounded border border-stone-300 flex items-center justify-center font-mono text-[7px] text-stone-500 text-center font-bold">
                    [ QR ]
                  </div>
                  <div class="text-[10px] text-stone-500">
                    <span>Escanea con la cámara</span><br>
                    <strong class="text-stone-800">Cero llamadas al taller</strong>
                  </div>
                </div>
                <div class="text-right">
                  <span class="text-[9px] text-stone-400 uppercase font-mono block">Presupuesto</span>
                  <span class="text-xs font-black font-mono">45,00 €</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="pt-6 space-y-3">
          <div class="flex items-center justify-between">
            <div>
              <span class="text-[9px] font-mono uppercase tracking-wider font-bold text-stone-400">PANEL DE OPERACIONES</span>
              <h4 class="text-sm font-bold text-stone-900">Flujo de Potros y Fases de Curado</h4>
            </div>
            <span class="text-[11px] font-semibold text-stone-500 font-mono">3 Tablas Activas</span>
          </div>

          <div class="grid sm:grid-cols-3 gap-3">
            <div class="bg-stone-100/90 rounded-xl p-3 border border-stone-200 space-y-2">
              <div class="flex items-center justify-between text-[11px] font-bold uppercase text-stone-600 pb-1 border-b border-stone-200">
                <span>1. Entrada / Diagnóstico</span>
                <span class="font-mono text-[9px] bg-stone-200 px-1 rounded">1</span>
              </div>
              <div class="bg-white p-2.5 rounded-lg border border-stone-200 text-xs space-y-1 shadow-sm">
                <div class="flex justify-between text-[9px] text-stone-400 font-mono">
                  <span>#WP-0912</span>
                  <span>Hoy 10:30</span>
                </div>
                <strong class="block text-stone-900 text-xs">Lost Sub Driver · 5'10</strong>
                <p class="text-[10px] text-stone-500">Fisura en quilla central FCS II.</p>
              </div>
            </div>

            <div class="bg-stone-100/90 rounded-xl p-3 border border-stone-200 space-y-2">
              <div class="flex items-center justify-between text-[11px] font-bold uppercase text-stone-600 pb-1 border-b border-stone-200">
                <span class="text-amber-700">2. Fibra & Curado</span>
                <span class="font-mono text-[9px] bg-amber-100 text-amber-800 px-1 rounded">1</span>
              </div>
              <div class="bg-white p-2.5 rounded-lg border border-amber-300 text-xs space-y-1 shadow-sm">
                <div class="flex justify-between text-[9px] text-stone-400 font-mono">
                  <span>#WP-7821</span>
                  <span class="text-amber-700 font-bold">Secando Epoxy</span>
                </div>
                <strong class="block text-stone-900 text-xs">Pukas Tasty Treat · 5'11</strong>
                <p class="text-[10px] text-stone-500">Laminado 4oz en canto derecho.</p>
              </div>
            </div>

            <div class="bg-stone-100/90 rounded-xl p-3 border border-stone-200 space-y-2">
              <div class="flex items-center justify-between text-[11px] font-bold uppercase text-stone-600 pb-1 border-b border-stone-200">
                <span class="text-emerald-700">3. Lista para Recoger</span>
                <span class="font-mono text-[9px] bg-emerald-100 text-emerald-800 px-1 rounded">1</span>
              </div>
              <div class="bg-white p-2.5 rounded-lg border border-emerald-300 text-xs space-y-1 shadow-sm">
                <div class="flex justify-between text-[9px] text-stone-400 font-mono">
                  <span>#WP-0840</span>
                  <span class="text-emerald-700 font-bold">Terminada</span>
                </div>
                <strong class="block text-stone-900 text-xs">Channel Islands CI Pro</strong>
                <div class="pt-1 flex items-center justify-between text-[10px]">
                  <span class="text-stone-500">Lucía G.</span>
                  <span class="px-1.5 py-0.5 rounded bg-emerald-600 text-white font-bold text-[9px]">WhatsApp ✓</span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- GRID VIEW -->
    <div id="grid-view" class="hidden space-y-6">
      <div class="text-center py-2">
        <h2 class="text-xl font-bold text-white">Comparativa Visual Simultánea de las 4 Opciones</h2>
        <p class="text-xs text-zinc-400 mt-1">Evalúa cómo cambia la personalidad de la marca y la interfaz de usuario en cada propuesta.</p>
      </div>

      <div class="grid md:grid-cols-2 gap-6">

        <!-- CARD 01 -->
        <div class="bg-[#FAF8F5] text-[#0A192F] rounded-2xl p-6 border-2 border-stone-300 shadow-xl space-y-4">
          <div class="flex items-center justify-between border-b border-stone-200 pb-3">
            <div>
              <span class="text-[10px] font-mono uppercase tracking-widest text-stone-500 block font-bold">01 · EDITORIAL</span>
              <h3 class="text-xl font-bold font-editorial">Coastal Editorial</h3>
            </div>
            <div class="flex gap-1.5">
              <span class="w-4 h-4 rounded-full bg-[#0A192F]"></span>
              <span class="w-4 h-4 rounded-full bg-[#FAF8F5] border border-stone-400"></span>
              <span class="w-4 h-4 rounded-full bg-[#C87D32]"></span>
              <span class="w-4 h-4 rounded-full bg-[#3E4E50]"></span>
            </div>
          </div>

          <div class="space-y-2">
            <span class="text-[10px] font-mono text-amber-700 font-bold uppercase tracking-wider">// REVISTA DE SURF & TALLER LITERARIO</span>
            <p class="text-2xl font-bold font-editorial leading-tight text-[#0A192F]">
              De la resina al agua. Sin llamadas ni papeles.
            </p>
            <p class="text-xs text-stone-600 leading-relaxed">
              Inspirado en <em>The Surfer's Journal</em> y <em>Album Surf</em>. Papel grueso de imprenta, blanco roto cálido, azul marino abisal y toques de resina ámbar.
            </p>
          </div>

          <div class="bg-white p-3 rounded-xl border border-stone-200 space-y-2 text-xs">
            <div class="flex justify-between items-center text-[10px] font-mono text-stone-500">
              <span>ORDEN WP-7821</span>
              <span class="font-bold text-[#C87D32]">Curado Epoxy</span>
            </div>
            <strong class="block text-stone-900">Lost Driver 3.0 · 6'0" x 19 1/8" · 29.2L</strong>
            <div class="flex justify-between text-[11px] text-stone-600 pt-1 border-t border-stone-100">
              <span>Rider: Aitor M.</span>
              <span class="font-bold">45,00 €</span>
            </div>
          </div>

          <button onclick="setThemeAndSwitch('editorial')" class="w-full py-2 rounded-lg bg-[#0A192F] text-white font-bold text-xs hover:bg-[#C87D32] transition">
            Ver esta propuesta en grande →
          </button>
        </div>

        <!-- CARD 02 -->
        <div class="bg-[#EDE8DE] text-[#1B1D1F] rounded-2xl p-6 border-2 border-[#1B1D1F] shadow-xl space-y-4">
          <div class="flex items-center justify-between border-b border-[#1B1D1F]/20 pb-3">
            <div>
              <span class="text-[10px] font-mono uppercase tracking-widest text-stone-600 block font-bold">02 · HERITAGE</span>
              <h3 class="text-xl font-bold font-heritage uppercase tracking-wider">Pacific Heritage</h3>
            </div>
            <div class="flex gap-1.5">
              <span class="w-4 h-4 rounded-full bg-[#1B1D1F]"></span>
              <span class="w-4 h-4 rounded-full bg-[#EDE8DE] border border-stone-400"></span>
              <span class="w-4 h-4 rounded-full bg-[#D48B28]"></span>
              <span class="w-4 h-4 rounded-full bg-[#2C4A3E]"></span>
            </div>
          </div>

          <div class="space-y-2">
            <span class="text-[10px] font-mono text-[#D48B28] font-bold uppercase tracking-wider">// CRAFT GARAGE & RAW FIBERGLASS</span>
            <p class="text-2xl font-bold font-heritage leading-tight text-[#1B1D1F] uppercase">
              HERRAMIENTAS CLARAS PARA EL TRABAJO DURO.
            </p>
            <p class="text-xs text-stone-700 leading-relaxed">
              Inspirado en <em>Deus Ex Machina</em>, <em>Vissla Creators</em> e <em>Iron & Resin</em>. Polvo de foam, olor a estireno, tipografía condensada de taller mecánico.
            </p>
          </div>

          <div class="bg-[#F7F4EC] p-3 rounded-xl border border-[#1B1D1F] space-y-2 text-xs">
            <div class="flex justify-between items-center text-[10px] font-mono text-stone-700">
              <span class="font-bold">TAG #WP-7821</span>
              <span class="px-1.5 py-0.2 bg-[#D48B28] text-white font-bold rounded">RESINA EN CURADO</span>
            </div>
            <strong class="block text-stone-900 font-mono text-xs">PUKAS TASTY TREAT 5'11 [EPOXY]</strong>
            <div class="flex justify-between text-[11px] text-stone-700 pt-1 border-t border-stone-300">
              <span>Cliente: Mikel E.</span>
              <span class="font-mono font-bold">50,00 €</span>
            </div>
          </div>

          <button onclick="setThemeAndSwitch('heritage')" class="w-full py-2 rounded-lg bg-[#1B1D1F] text-white font-bold text-xs hover:bg-[#D48B28] transition font-heritage uppercase tracking-wider">
            Ver esta propuesta en grande →
          </button>
        </div>

        <!-- CARD 03 -->
        <div class="bg-[#E6ECF0] text-[#0B132B] rounded-2xl p-6 border-2 border-[#0B132B] shadow-xl space-y-4">
          <div class="flex items-center justify-between border-b border-[#0B132B]/20 pb-3">
            <div>
              <span class="text-[10px] font-mono uppercase tracking-widest text-slate-500 block font-bold">03 · MINIMAL MARÍTIMO</span>
              <h3 class="text-xl font-bold font-nordic">Nordic Maritime</h3>
            </div>
            <div class="flex gap-1.5">
              <span class="w-4 h-4 rounded-full bg-[#0B132B]"></span>
              <span class="w-4 h-4 rounded-full bg-[#E6ECF0] border border-slate-400"></span>
              <span class="w-4 h-4 rounded-full bg-[#FF5A36]"></span>
              <span class="w-4 h-4 rounded-full bg-[#1C3144]"></span>
            </div>
          </div>

          <div class="space-y-2">
            <span class="text-[10px] font-mono text-[#FF5A36] font-bold uppercase tracking-wider">// ATLÁNTICO FRÍO & PRECISIÓN NÓRDICA</span>
            <p class="text-2xl font-bold font-nordic leading-tight text-[#0B132B]">
              MÁXIMA PRECISIÓN PARA TU TALLER DE SURF.
            </p>
            <p class="text-xs text-slate-700 leading-relaxed">
              Inspirado en <em>Finisterre</em>, <em>Klitmøller Collective</em> y arquitectura costera de madera quemada y hormigón. Gris niebla marina, azul abisal glaciar.
            </p>
          </div>

          <div class="bg-white p-3 rounded-xl border border-slate-300 space-y-2 text-xs">
            <div class="flex justify-between items-center text-[10px] font-mono text-slate-500">
              <span>WORK ORDER WP-7821</span>
              <span class="font-bold text-[#FF5A36]">ETAPA 02 // SECADO</span>
            </div>
            <strong class="block text-slate-900 font-sans">Channel Islands CI Pro · 6'1"</strong>
            <div class="flex justify-between text-[11px] text-slate-600 pt-1 border-t border-slate-100">
              <span>Rider: Lucas V.</span>
              <span class="font-mono font-bold">60,00 €</span>
            </div>
          </div>

          <button onclick="setThemeAndSwitch('nordic')" class="w-full py-2 rounded-lg bg-[#0B132B] text-white font-bold text-xs hover:bg-[#FF5A36] transition font-nordic">
            Ver esta propuesta en grande →
          </button>
        </div>

        <!-- CARD 04 -->
        <div class="bg-[#F5EBE0] text-[#2B2118] rounded-2xl p-6 border-2 border-[#C85A32] shadow-xl space-y-4">
          <div class="flex items-center justify-between border-b border-[#C85A32]/20 pb-3">
            <div>
              <span class="text-[10px] font-mono uppercase tracking-widest text-amber-800 block font-bold">04 · POINT BREAK RETRO</span>
              <h3 class="text-xl font-bold font-solsal">Sol & Sal</h3>
            </div>
            <div class="flex gap-1.5">
              <span class="w-4 h-4 rounded-full bg-[#C85A32]"></span>
              <span class="w-4 h-4 rounded-full bg-[#1E5F74]"></span>
              <span class="w-4 h-4 rounded-full bg-[#F5EBE0] border border-amber-300"></span>
              <span class="w-4 h-4 rounded-full bg-[#E89A3C]"></span>
            </div>
          </div>

          <div class="space-y-2">
            <span class="text-[10px] font-mono text-[#C85A32] font-bold uppercase tracking-wider">// SINGLE FIN & ESPÍRITU COMUNITARIO</span>
            <p class="text-2xl font-bold font-solsal leading-tight text-[#2B2118]">
              Cuidamos las tablas como cuidamos las olas.
            </p>
            <p class="text-xs text-amber-950/80 leading-relaxed">
              Inspirado en <em>Mollusk Surf Shop</em>, <em>Almond</em> y el ambiente de <em>Byron Bay</em>. Arena tostada por el sol, tonos terracota, resinas tintadas translúcidas.
            </p>
          </div>

          <div class="bg-[#FAF6F0] p-3 rounded-xl border border-[#C85A32]/30 space-y-2 text-xs">
            <div class="flex justify-between items-center text-[10px] font-mono text-amber-800">
              <span>FICHA WP-7821</span>
              <span class="font-bold text-[#1E5F74]">En potro de pulido</span>
            </div>
            <strong class="block text-[#2B2118] font-solsal text-sm">Almond Joy · 7'2" Midlength</strong>
            <div class="flex justify-between text-[11px] text-stone-600 pt-1 border-t border-amber-200/50">
              <span>Surfista: Elena R.</span>
              <span class="font-bold">55,00 €</span>
            </div>
          </div>

          <button onclick="setThemeAndSwitch('solsal')" class="w-full py-2 rounded-lg bg-[#C85A32] text-white font-bold text-xs hover:bg-[#1E5F74] transition font-solsal">
            Ver esta propuesta en grande →
          </button>
        </div>

      </div>
    </div>

    <!-- SELECTION CALL TO ACTION -->
    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div>
        <h4 class="text-sm font-bold text-white">¿Cuál de estas 4 estéticas encaja mejor con tu taller?</h4>
        <p class="text-xs text-zinc-400 mt-0.5">Dime tu opción favorita (01, 02, 03 o 04, o una mezcla) y programaremos todo el diseño de la plataforma bajo esa identidad visual.</p>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-xs font-mono font-bold text-amber-400">100% Auténtico Surf Craft</span>
      </div>
    </div>

  </div>

  <script>
    const themes = {
      editorial: {
        ref: "Inspiración: The Surfer's Journal · Album Surf · Saturdays NYC",
        title: "01. Coastal Editorial & Shaper's Journal",
        desc: "Estética de revista de surf de lujo combinada con el silencio y la luz natural de una shaping bay. Papel de imprenta grueso, tipografía serif literaria, tonos marinos profundos y detalles técnicos de resina translúcida.",
        swatches: [
          { hex: "#0A192F", name: "Azul Abisal" },
          { hex: "#FAF8F5", name: "Blanco Papel" },
          { hex: "#F2ECE1", name: "Arena Suave" },
          { hex: "#C87D32", name: "Resina Ámbar" },
          { hex: "#3E4E50", name: "Salitre Mate" }
        ],
        bg: "#FAF8F5",
        text: "#0A192F",
        border: "#E7DFD5",
        headlineFont: "font-editorial",
        primaryColor: "#0A192F",
        accentColor: "#C87D32",
        brandTag: "Shaping Bay & Ding Repair",
        headline: "De la resina al agua. Sin llamadas ni libretas.",
        subhead: "Recepción rápida de toques a pie de potro, etiqueta física numerada con QR para la tabla y seguimiento online en tiempo real para que tus clientes sepan cuándo secó la resina.",
        badge: "// GESTIÓN DE TABLAS PARA SHAPERS & WORKSHOPS",
        cardBg: "#FFFFFF",
        cardBorder: "#0A192F"
      },
      heritage: {
        ref: "Inspiración: Deus Ex Machina · Vissla Creators & Innovators · Iron & Resin",
        title: "02. Pacific Heritage & Craft Garage",
        desc: "Taller real, polvo de fibra, olor a catalizador, herramientas colgadas, cultura garage californiana y australiana de los 70s reinterpretada con un acabado contemporáneo.",
        swatches: [
          { hex: "#1B1D1F", name: "Negro Carbón" },
          { hex: "#EDE8DE", name: "Cartón Kraft" },
          { hex: "#D48B28", name: "Naranja Óxido" },
          { hex: "#2C4A3E", name: "Verde Militar" },
          { hex: "#B8432F", name: "Rojo Baliza" }
        ],
        bg: "#EDE8DE",
        text: "#1B1D1F",
        border: "#D5CEBF",
        headlineFont: "font-heritage",
        primaryColor: "#1B1D1F",
        accentColor: "#D48B28",
        brandTag: "Workshop & Surfboard Hospital",
        headline: "HERRAMIENTAS CLARAS PARA EL TRABAJO DURO.",
        subhead: "Deja las libretas manchadas de resina. Cada toque tiene su resguardo físico, su código QR y su aviso directo al móvil del rider al terminar de pulir.",
        badge: "// RAW FIBERGLASS & RESIN SYSTEM",
        cardBg: "#F7F4EC",
        cardBorder: "#1B1D1F"
      },
      nordic: {
        ref: "Inspiración: Finisterre · Western Sahara Surf Club · Klitmøller · Rains",
        title: "03. Nordic Maritime & Cold Water Surf",
        desc: "Atlántico frío, niebla, acantilados escarpados, arquitectura costera minimalista en madera quemada y hormigón, funcionalidad pura y silencio visual.",
        swatches: [
          { hex: "#0B132B", name: "Mar Glaciar" },
          { hex: "#E6ECF0", name: "Gris Niebla" },
          { hex: "#FFFFFF", name: "Blanco Espuma" },
          { hex: "#FF5A36", name: "Boya Naranja" },
          { hex: "#1C3144", name: "Roca Mojada" }
        ],
        bg: "#E6ECF0",
        text: "#0B132B",
        border: "#CDD7DF",
        headlineFont: "font-nordic",
        primaryColor: "#0B132B",
        accentColor: "#FF5A36",
        brandTag: "Maritime Surfboard Logistics",
        headline: "MÁXIMA PRECISIÓN PARA TU TALLER DE SURF.",
        subhead: "Seguimiento milimétrico de cada tabla en cola de curado. Sin fricción para los surfistas y con visibilidad total de producción para el shaper.",
        badge: "// ATLANTIC WAVE CRAFTSMANSHIP",
        cardBg: "#FFFFFF",
        cardBorder: "#0B132B"
      },
      solsal: {
        ref: "Inspiración: Mollusk Surf Shop · Almond Surfboards · Byron Bay · Bing",
        title: "04. Sun-Drenched Sol & Sal",
        desc: "Surf clásico, atardeceres dorados en point breaks interminables, artesanía relajada, resinas tintadas translúcidas y trato cercano entre riders locales y el taller.",
        swatches: [
          { hex: "#C85A32", name: "Terracota Sol" },
          { hex: "#1E5F74", name: "Verde Océano" },
          { hex: "#F5EBE0", name: "Arena Dorada" },
          { hex: "#E89A3C", name: "Ámbar Atardecer" },
          { hex: "#2B2118", name: "Madera Tostada" }
        ],
        bg: "#F5EBE0",
        text: "#2B2118",
        border: "#E2D3C4",
        headlineFont: "font-solsal",
        primaryColor: "#C85A32",
        accentColor: "#1E5F74",
        brandTag: "Surfboard Living & Handcrafted Dings",
        headline: "Cuidamos las tablas como cuidamos las olas.",
        subhead: "La forma más humana y cálida de gestionar las reparaciones de tu comunidad surfista. Fichas detalladas con el quiver de cada cliente.",
        badge: "// CLASSIC SINGLE FIN & LONGBOARD SPIRIT",
        cardBg: "#FAF6F0",
        cardBorder: "#C85A32"
      }
    };

    function setTheme(key) {
      const t = themes[key];
      if (!t) return;

      document.querySelectorAll('.theme-tab').forEach(tab => {
        tab.classList.remove('ring-2', 'ring-amber-500', 'bg-[#FAF8F5]', 'text-zinc-900', 'border-white', 'shadow-lg');
        tab.classList.add('bg-zinc-900/60', 'text-zinc-300', 'border-zinc-800');
      });
      const activeTab = document.getElementById('tab-' + key);
      if (activeTab) {
        activeTab.classList.add('ring-2', 'ring-amber-500', 'bg-[#FAF8F5]', 'text-zinc-900', 'border-white', 'shadow-lg');
        activeTab.classList.remove('bg-zinc-900/60', 'text-zinc-300', 'border-zinc-800');
      }

      document.getElementById('meta-ref').textContent = t.ref;
      document.getElementById('meta-title').textContent = t.title;
      document.getElementById('meta-desc').textContent = t.desc;

      const swatchesBox = document.getElementById('meta-swatches');
      swatchesBox.innerHTML = '';
      t.swatches.forEach(s => {
        const div = document.createElement('div');
        div.className = 'flex items-center gap-1.5 px-2 py-1 rounded bg-zinc-900 border border-zinc-700 text-[10px] font-mono text-zinc-300';
        div.innerHTML = `<span class="w-3.5 h-3.5 rounded-full border border-zinc-600 shadow-sm" style="background-color: ${s.hex}"></span> <span>${s.hex}</span>`;
        swatchesBox.appendChild(div);
      });

      const frame = document.getElementById('mockup-frame');
      frame.style.backgroundColor = t.bg;
      frame.style.color = t.text;
      frame.style.borderColor = t.border;

      document.getElementById('frame-logo-mark').style.backgroundColor = t.primaryColor;
      document.getElementById('frame-brand-name').style.color = t.text;
      document.getElementById('frame-brand-tag').textContent = t.brandTag;
      document.getElementById('frame-cta-btn').style.backgroundColor = t.primaryColor;
      document.getElementById('search-btn').style.backgroundColor = t.primaryColor;

      const hl = document.getElementById('hero-headline');
      hl.className = 'text-2xl sm:text-4xl font-black tracking-tight leading-[1.15] ' + t.headlineFont;
      hl.style.color = t.text;
      hl.textContent = t.headline;

      document.getElementById('hero-subhead').textContent = t.subhead;
      document.getElementById('hero-badge').textContent = t.badge;
      document.getElementById('ticket-code').style.color = t.accentColor;

      const ticketCard = document.getElementById('ticket-card');
      ticketCard.style.backgroundColor = t.cardBg;
      ticketCard.style.borderColor = t.cardBorder;
    }

    function switchView(mode) {
      const detailView = document.getElementById('detail-view');
      const gridView = document.getElementById('grid-view');
      const tabsBar = document.getElementById('tabs-bar');
      const tabsBtn = document.getElementById('view-tabs-btn');
      const gridBtn = document.getElementById('view-grid-btn');

      if (mode === 'grid') {
        detailView.classList.add('hidden');
        tabsBar.classList.add('hidden');
        gridView.classList.remove('hidden');

        gridBtn.classList.add('bg-white', 'text-zinc-900', 'shadow');
        gridBtn.classList.remove('text-zinc-400');
        tabsBtn.classList.remove('bg-white', 'text-zinc-900', 'shadow');
        tabsBtn.classList.add('text-zinc-400');
      } else {
        gridView.classList.add('hidden');
        detailView.classList.remove('hidden');
        tabsBar.classList.remove('hidden');

        tabsBtn.classList.add('bg-white', 'text-zinc-900', 'shadow');
        tabsBtn.classList.remove('text-zinc-400');
        gridBtn.classList.remove('bg-white', 'text-zinc-900', 'shadow');
        gridBtn.classList.add('text-zinc-400');
      }
    }

    function setThemeAndSwitch(key) {
      setTheme(key);
      switchView('tabs');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    setTheme('editorial');
  </script>
</body>
</html>
