<x-app-layout> {{-- Main authenticated layout --}}
    <x-slot name="header"> {{-- Header slot --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"> {{-- Header flex --}}
            <div> {{-- Title stack --}}
                <span class="text-[10px] font-mono-tech font-bold uppercase tracking-widest text-[#B8432F]">// RESUMEN OPERATIVO DEL TALLER</span> {{-- Tag --}}
                <h2 class="text-2xl font-black font-heritage uppercase leading-tight text-[#1B1D1F]">{{ __('Dashboard') }}</h2> {{-- Heading --}}
            </div> {{-- Close stack --}}
            <div class="flex items-center gap-2"> {{-- Quick shortcuts --}}
                <a href="{{ route('reparaciones.kanban') }}" class="px-3.5 py-2 text-xs font-bold uppercase tracking-wider text-[#1B1D1F] bg-[#EDE8DE] hover:bg-[#D5CEBF] border border-[#1B1D1F]/30 rounded-xl transition">Abrir Kanban</a> {{-- Kanban button --}}
                <a href="{{ route('reparaciones.create') }}" class="px-4 py-2 text-xs font-heritage font-black uppercase tracking-wider text-[#1B1D1F] bg-[#D48B28] hover:bg-[#B8432F] hover:text-[#EDE8DE] rounded-xl border border-[#1B1D1F] shadow-sm transition">+ Nueva Recepción</a> {{-- Quick intake --}}
            </div> {{-- Close shortcuts --}}
        </div> {{-- Close header flex --}}
    </x-slot> {{-- Close header slot --}}

    <div class="py-10"> {{-- Page padding --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"> {{-- Width wrapper --}}
            <div class="overflow-hidden bg-[#F7F4EC] border-2 border-[#1B1D1F] shadow-xl rounded-3xl"> {{-- Main Pacific Heritage card --}}
                <div class="flex flex-col gap-16 p-6 sm:p-8 text-[#1B1D1F]"> {{-- Inner stack --}}
                    <x-dings-state :completedRepairs="$completedRepairs" :inProgressRepairs="$inProgressRepairs" :notStartedRepairs="$notStartedRepairs" /> {{-- Dings state summary --}}
                    <x-month-chart :meses="$meses" :datos="$datos" /> {{-- Monthly activity chart --}}
                </div> {{-- Close stack --}}
            </div> {{-- Close card --}}
        </div> {{-- Close wrapper --}}
    </div> {{-- Close padding --}}
</x-app-layout> {{-- Close layout --}}
