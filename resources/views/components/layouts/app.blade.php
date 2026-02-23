<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bookso | Bibliothèque Numérique</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen font-sans antialiased bg-[#050505] text-gray-100">

    {{-- BARRE DE NAVIGATION --}}
    <nav x-data="{ mobileMenu: false }" class="sticky top-0 z-50 w-full bg-black/60 backdrop-blur-xl border-b border-amber-500/20 shadow-lg shadow-amber-500/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
            
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 group shrink-0">
                <div class="relative flex items-center justify-center">
                    <div class="absolute inset-0 bg-gradient-to-r from-amber-400 to-orange-500 blur-lg opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                    <span class="text-2xl sm:text-3xl font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-orange-500 relative z-10">Bookso</span>
                </div>
            </a>

            {{-- Menu Navigation Desktop --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" wire:navigate 
                   class="relative text-sm font-semibold transition-colors duration-200 group {{ request()->routeIs('home') ? 'text-amber-300' : 'text-gray-300 hover:text-amber-300' }}">
                    Catalogue
                    <span class="absolute bottom-[-4px] left-0 h-0.5 bg-gradient-to-r from-amber-400 to-orange-500 transition-all duration-300 {{ request()->routeIs('home') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                
                <a href="{{ route('my-purchases') }}" wire:navigate 
                   class="relative text-sm font-semibold transition-colors duration-200 group {{ request()->routeIs('my-purchases') ? 'text-amber-300' : 'text-gray-300 hover:text-amber-300' }}">
                    Ma Bibliothèque
                    <span class="absolute bottom-[-4px] left-0 h-0.5 bg-gradient-to-r from-amber-400 to-orange-500 transition-all duration-300 {{ request()->routeIs('my-purchases') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                
                <a href="{{ route('recharge') }}" wire:navigate 
                   class="relative text-sm font-semibold transition-colors duration-200 group {{ request()->routeIs('recharge') ? 'text-amber-300' : 'text-gray-300 hover:text-amber-300' }}">
                    Recharger
                    <span class="absolute bottom-[-4px] left-0 h-0.5 bg-gradient-to-r from-amber-400 to-orange-500 transition-all duration-300 {{ request()->routeIs('recharge') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
            </div>

            <div class="flex items-center gap-2 sm:gap-6">
                {{-- Icone Panier --}}
                <a href="{{ route('cart') }}" wire:navigate class="relative p-2 text-gray-300 hover:text-amber-400 transition-colors group">
                    <x-icon name="o-shopping-bag" class="w-6 h-6" />
                    @if(count(session()->get('cart', [])) > 0)
                        <span class="absolute top-0 right-0 flex h-4 w-4">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-4 w-4 bg-orange-600 text-[10px] font-bold items-center justify-center text-white">
                                {{ count(session()->get('cart', [])) }}
                            </span>
                        </span>
                    @endif
                </a>

                @auth
    {{-- Menu Utilisateur --}}
    <div class="relative flex items-center gap-4 pl-2 sm:pl-4 border-l border-amber-500/30" x-data="{ open: false }">
        
        {{-- Partie cliquable qui mène au profil --}}
        <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-2 hover:text-amber-300 transition-colors">
            <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-500 group">
                <x-icon name="o-user" class="w-4 h-4 group-hover:scale-110 transition-transform" />
            </div>
            <div class="hidden sm:block text-left leading-none">
                <p class="text-[10px] font-bold text-amber-500 uppercase tracking-tighter">{{ number_format(auth()->user()->balance, 0, '.', ' ') }} CDF</p>
                <p class="text-xs text-gray-300 font-semibold">{{ auth()->user()->name }}</p>
            </div>
        </a>

        {{-- Petit bouton flèche pour le menu déroulant (Déconnexion) --}}
        <button @click="open = !open" class="text-gray-500 hover:text-amber-500 transition-colors">
            <x-icon name="o-chevron-down" class="w-4 h-4" />
        </button>
        
        {{-- Dropdown Menu --}}
        <div x-show="open" 
             @click.away="open = false" 
             x-transition:enter="transition ease-out duration-100"
             x-transition:enter-start="transform opacity-0 scale-95"
             x-transition:enter-end="transform opacity-100 scale-100"
             class="absolute top-16 right-0 bg-[#0f0f0f] border border-amber-500/30 rounded-xl shadow-2xl w-48 py-2 z-50 overflow-hidden">
            
            <a href="{{ route('profile') }}" wire:navigate class="flex md:hidden items-center gap-2 px-4 py-3 text-sm text-gray-300 hover:bg-amber-500/10">
                <x-icon name="o-user-circle" class="w-4 h-4" />
                Mon Profil
            </a>

            <a href="/logout" class="flex items-center gap-2 px-4 py-3 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                <x-icon name="o-power" class="w-4 h-4" />
                Déconnexion
            </a>
        </div>
    </div>
@else
    <a href="/login" class="px-6 py-2 text-sm font-semibold rounded-lg bg-gradient-to-r from-amber-400 to-orange-500 text-black hover:shadow-lg hover:shadow-amber-500/50 transition-all duration-300">Connexion</a>
@endauth

                {{-- Bouton Mobile Menu --}}
                <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-gray-300">
                    <x-icon x-show="!mobileMenu" name="o-bars-3-bottom-right" class="w-7 h-7" />
                    <x-icon x-show="mobileMenu" name="o-x-mark" class="w-7 h-7" />
                </button>
            </div>
        </div>

        {{-- Mobile Menu Overlay --}}
        <div x-show="mobileMenu" x-transition 
             class="md:hidden border-t border-amber-500/10 bg-black/95 backdrop-blur-xl px-6 py-8 space-y-6">
            <a href="{{ route('home') }}" wire:navigate @click="mobileMenu = false" 
               class="block text-lg font-bold {{ request()->routeIs('home') ? 'text-amber-400' : 'text-gray-400' }}">Catalogue</a>
            <a href="{{ route('my-purchases') }}" wire:navigate @click="mobileMenu = false" 
               class="block text-lg font-bold {{ request()->routeIs('my-purchases') ? 'text-amber-400' : 'text-gray-400' }}">Ma Bibliothèque</a>
            <a href="{{ route('recharge') }}" wire:navigate @click="mobileMenu = false" 
               class="block text-lg font-bold {{ request()->routeIs('recharge') ? 'text-amber-400' : 'text-gray-400' }}">Recharger</a>
            @guest
                <a href="/login" class="block w-full text-center py-4 bg-amber-500 text-black font-black rounded-xl">CONNEXION</a>
            @endguest
        </div>
    </nav>

    {{-- CONTENU PRINCIPAL --}}
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-black/40 border-t border-amber-500/20 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-8 flex flex-col items-center gap-6">
            <span class="text-2xl font-black tracking-widest text-white/20 uppercase">Bookso</span>
            <p class="text-gray-500 text-xs tracking-[0.3em]">&copy; 2026 BIBLIOTHÈQUE NUMÉRIQUE</p>
        </div>
    </footer>

    <x-toast />
    @livewireScripts
</body>
</html>