<!DOCTYPE html> {{-- HTML5 document declaration --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"> {{-- Document language root --}}
    <head> {{-- Document head section --}}
        <meta charset="utf-8"> {{-- UTF-8 encoding --}}
        <meta name="viewport" content="width=device-width, initial-scale=1"> {{-- Responsive viewport meta --}}
        <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- CSRF token for AJAX/forms --}}
        <title>{{ config('app.name', 'Wipeout') }} — Craft Garage</title> {{-- Page title --}}
        <link rel="preconnect" href="https://fonts.googleapis.com"> {{-- Preconnect Google Fonts --}}
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> {{-- Preconnect static fonts --}}
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"> {{-- Pacific Heritage font stack --}}
        @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Vite compiled assets --}}
        <style> {{-- Pacific Heritage typography helper classes --}}
            .font-heritage { font-family: 'Oswald', 'Impact', sans-serif; letter-spacing: 0.03em; } {{-- Condensed industrial display font --}}
            .font-mono-tech { font-family: 'Space Mono', monospace; } {{-- Monospace specs font --}}
            .font-sans-modern { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; } {{-- Body sans font --}}
        </style> {{-- Close style block --}}
    </head> {{-- Close head --}}
    <body class="font-sans-modern antialiased bg-[#EDE8DE] text-[#1B1D1F] selection:bg-[#1B1D1F] selection:text-[#EDE8DE]"> {{-- Kraft paper canvas body --}}
        <div class="min-h-screen bg-[#EDE8DE]"> {{-- Main wrapper --}}
            @include('layouts.navigation') {{-- Top Craft Garage navigation bar --}}
            @if (isset($header)) {{-- Optional page header slot --}}
                <header class="bg-[#F7F4EC] border-b-2 border-[#D5CEBF] shadow-sm"> {{-- Workshop paper header --}}
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8"> {{-- Header container --}}
                        {{ $header }} {{-- Render header slot --}}
                    </div> {{-- Close container --}}
                </header> {{-- Close header --}}
            @endif {{-- Close header condition --}}
            <main> {{-- Main content area --}}
                {{ $slot }} {{-- Render page slot --}}
            </main> {{-- Close main --}}
        </div> {{-- Close wrapper --}}
    </body> {{-- Close body --}}
</html> {{-- Close html --}}
