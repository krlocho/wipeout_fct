<nav x-data="{ open: false }" class="bg-[#1B1D1F] border-b-2 border-[#D48B28] text-[#EDE8DE]"> {{-- Charcoal Craft Garage top bar --}}
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8"> {{-- Container --}}
        <div class="flex justify-between h-16"> {{-- Flex bar --}}
            <div class="flex"> {{-- Left brand and links --}}
                <div class="flex items-center shrink-0"> {{-- Brand mark wrapper --}}
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group"> {{-- Dashboard brand link --}}
                        <div class="w-8 h-8 rounded bg-[#D48B28] text-[#1B1D1F] flex items-center justify-center font-heritage font-extrabold text-sm group-hover:bg-[#B8432F] group-hover:text-[#EDE8DE] transition">W</div> {{-- Square W mark --}}
                        <span class="font-heritage font-black text-lg tracking-wider uppercase text-[#EDE8DE]">WIPEOUT</span> {{-- Wordmark --}}
                    </a> {{-- Close brand link --}}
                </div> {{-- Close brand wrapper --}}

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center"> {{-- Desktop navigation links --}}
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition {{ request()->routeIs('dashboard') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF] hover:text-[#EDE8DE]' }}">{{ __('Dashboard') }}</a> {{-- Dashboard link --}}
                    <a href="{{ route('reparaciones.kanban') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition {{ request()->routeIs('reparaciones.kanban') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF] hover:text-[#EDE8DE]' }}">{{ __('Tablero Kanban') }}</a> {{-- Kanban link --}}
                    <a href="{{ route('tablas.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition {{ request()->routeIs('tablas.*') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF] hover:text-[#EDE8DE]' }}">{{ __('Tablas') }}</a> {{-- Boards link --}}
                    <a href="{{ route('clientes.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition {{ request()->routeIs('clientes.*') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF] hover:text-[#EDE8DE]' }}">{{ __('Clientes') }}</a> {{-- Clients link --}}
                    <a href="{{ route('reparaciones.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition {{ request()->routeIs('reparaciones.index') || request()->routeIs('reparaciones.create') || request()->routeIs('reparaciones.show') || request()->routeIs('reparaciones.edit') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF] hover:text-[#EDE8DE]' }}">{{ __('Reparaciones') }}</a> {{-- Repairs link --}}
                    <a href="{{ route('suscripcion.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition flex items-center gap-1.5 {{ request()->routeIs('suscripcion.*') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF] hover:text-[#EDE8DE]' }}"> {{-- Plan link --}}
                        <span>{{ __('Plan') }}</span> {{-- Plan label --}}
                        @if (Auth::user()?->is_pro()) {{-- Pro user check --}}
                            <span class="bg-[#2C4A3E] text-[#EDE8DE] text-[10px] font-mono-tech font-extrabold px-1.5 py-0.5 rounded">PRO</span> {{-- Pro badge --}}
                        @else {{-- Free user --}}
                            <span class="bg-[#3A3E42] text-[#D5CEBF] text-[10px] font-mono-tech font-extrabold px-1.5 py-0.5 rounded">FREE</span> {{-- Free badge --}}
                        @endif {{-- Close pro check --}}
                    </a> {{-- Close plan link --}}
                </div> {{-- Close desktop links --}}
            </div> {{-- Close left block --}}

            <div class="hidden sm:flex sm:items-center sm:ms-6"> {{-- Right user dropdown --}}
                <x-dropdown align="right" width="48"> {{-- Dropdown component --}}
                    <x-slot name="trigger"> {{-- Dropdown trigger --}}
                        <button class="inline-flex items-center px-3 py-2 text-xs font-bold font-mono-tech text-[#EDE8DE] bg-[#26292C] border border-[#3A3E42] rounded-lg hover:border-[#D48B28] transition focus:outline-none"> {{-- User button --}}
                            <div>@if(Auth::check()) {{ Auth::user()->name }} @endif</div> {{-- User name --}}
                            <div class="ms-1.5"> {{-- Caret wrapper --}}
                                <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg> {{-- Chevron icon --}}
                            </div> {{-- Close caret --}}
                        </button> {{-- Close user button --}}
                    </x-slot> {{-- Close trigger --}}
                    <x-slot name="content"> {{-- Dropdown menu content --}}
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link> {{-- Profile link --}}
                        <form method="POST" action="{{ route('logout') }}"> {{-- Logout form --}}
                            @csrf {{-- CSRF token --}}
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link> {{-- Logout link --}}
                        </form> {{-- Close logout form --}}
                    </x-slot> {{-- Close content --}}
                </x-dropdown> {{-- Close dropdown --}}
            </div> {{-- Close right block --}}

            <div class="flex items-center -me-2 sm:hidden"> {{-- Mobile hamburger button --}}
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-[#D5CEBF] rounded-md hover:text-[#EDE8DE] hover:bg-[#26292C] focus:outline-none"> {{-- Toggle button --}}
                    <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24"> {{-- Hamburger icon --}}
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /> {{-- Open bars --}}
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> {{-- Close X --}}
                    </svg> {{-- Close icon --}}
                </button> {{-- Close toggle --}}
            </div> {{-- Close hamburger wrapper --}}
        </div> {{-- Close flex bar --}}
    </div> {{-- Close container --}}

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#141618] border-t border-[#3A3E42]"> {{-- Mobile menu drawer --}}
        <div class="pt-2 pb-3 space-y-1 px-3"> {{-- Mobile links list --}}
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase {{ request()->routeIs('dashboard') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF]' }}">{{ __('Dashboard') }}</a> {{-- Mobile dashboard --}}
            <a href="{{ route('reparaciones.kanban') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase {{ request()->routeIs('reparaciones.kanban') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF]' }}">{{ __('Tablero Kanban') }}</a> {{-- Mobile kanban --}}
            <a href="{{ route('reparaciones.index') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase {{ request()->routeIs('reparaciones.index') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF]' }}">{{ __('Reparaciones') }}</a> {{-- Mobile repairs --}}
            <a href="{{ route('tablas.index') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase {{ request()->routeIs('tablas.*') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF]' }}">{{ __('Tablas') }}</a> {{-- Mobile boards --}}
            <a href="{{ route('clientes.index') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase {{ request()->routeIs('clientes.*') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF]' }}">{{ __('Clientes') }}</a> {{-- Mobile clients --}}
            <a href="{{ route('suscripcion.index') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase {{ request()->routeIs('suscripcion.*') ? 'bg-[#D48B28] text-[#1B1D1F]' : 'text-[#D5CEBF]' }}">{{ __('Plan') }}</a> {{-- Mobile plan --}}
        </div> {{-- Close mobile links --}}
        <div class="pt-4 pb-3 border-t border-[#3A3E42] px-4"> {{-- Mobile user section --}}
            <div class="text-sm font-bold text-[#EDE8DE]">@if(Auth::check()) {{ Auth::user()->name }} @endif</div> {{-- Name --}}
            <div class="text-xs font-mono-tech text-[#D5CEBF]">@if(Auth::check()) {{ Auth::user()->email }} @endif</div> {{-- Email --}}
            <div class="mt-3 space-y-1"> {{-- Profile & logout --}}
                <a href="{{ route('profile.edit') }}" class="block py-1.5 text-xs font-semibold text-[#D5CEBF] hover:text-[#EDE8DE]">{{ __('Profile') }}</a> {{-- Profile --}}
                <form method="POST" action="{{ route('logout') }}"> {{-- Logout form --}}
                    @csrf {{-- CSRF token --}}
                    <button type="submit" class="block w-full text-left py-1.5 text-xs font-semibold text-[#B8432F] hover:text-[#EDE8DE]">{{ __('Log Out') }}</button> {{-- Logout button --}}
                </form> {{-- Close form --}}
            </div> {{-- Close options --}}
        </div> {{-- Close mobile user section --}}
    </div> {{-- Close mobile drawer --}}
</nav> {{-- Close nav --}}
