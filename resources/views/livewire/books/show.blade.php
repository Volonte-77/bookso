<?php

use Livewire\Volt\Component;
use App\Models\Book;
use Livewire\Attributes\Layout;
use Mary\Traits\Toast;

new #[Layout('components.layouts.app')] class extends Component {
    use Toast;

    public Book $book;

    public function mount(Book $book)
    {
        $this->book = $book;
    }

    public function addToCart()
    {
        // 1. Récupérer le panier existant ou un tableau vide
        $cart = session()->get('cart', []);

        // 2. Vérifier si l'utilisateur possède déjà le livre (achat passé)
        if (auth()->check() && auth()->user()->purchases()->where('book_id', $this->book->id)->exists()) {
            $this->warning('Vous possédez déjà cet ouvrage dans votre bibliothèque.');
            return;
        }

        // 3. Vérifier si le livre est déjà dans le panier actuel
        if (isset($cart[$this->book->id])) {
            $this->info('Ce livre est déjà dans votre panier.');
            return;
        }

        // 4. Ajouter au panier avec les infos nécessaires pour l'affichage
        $cart[$this->book->id] = [
            'id' => $this->book->id,
            'title' => $this->book->title,
            'price' => $this->book->price,
            'cover' => $this->book->cover_image,
            'author' => $this->book->author
        ];

        session()->put('cart', $cart);

        // 5. Notifier l'interface
        $this->success('Ajouté au panier !');
        
        // On émet un événement pour que le Navbar (le petit chiffre orange) se mette à jour
        $this->dispatch('cart-updated');
    }
}; ?>

<div class="max-w-7xl mx-auto py-12 px-6">
    {{-- Fil d'ariane / Retour --}}
    <nav class="mb-10">
        <a href="/" wire:navigate class="inline-flex items-center gap-2 text-gray-500 hover:text-amber-400 transition-all group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Retour au Catalogue</span>
        </a>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
        
        {{-- SECTION GAUCHE : VISUEL --}}
        <div class="lg:col-span-5 relative">
            <div class="sticky top-28">
                {{-- Effet de lueur orange derrière le livre --}}
                <div class="absolute -inset-4 bg-amber-500/10 blur-3xl rounded-full"></div>
                
                <div class="relative card-hover border-amber-500/20 shadow-2xl overflow-hidden aspect-[3/4]">
                    <img src="{{ $book->cover_image }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    
                    {{-- Badge de qualité --}}
                    <div class="absolute top-4 left-4 glass-panel px-3 py-1 rounded-full">
                        <span class="text-[9px] font-bold text-amber-400 tracking-widest uppercase italic">Original Digital Content</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION DROITE : CONTENU --}}
        <div class="lg:col-span-7">
            <div class="space-y-8">
                <div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="h-px w-12 bg-amber-500/50"></div>
                        <span class="text-xs font-mono text-amber-500 tracking-widest uppercase italic">Fiche Technique // REV-{{ $book->id }}</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl font-black text-white leading-none uppercase italic tracking-tighter mb-4">
                        {{ $book->title }}
                    </h1>
                    
                    <p class="text-2xl text-gray-400">
                        Un ouvrage de <span class="text-white font-bold italic">{{ $book->author }}</span>
                    </p>
                </div>

                {{-- Description avec style futuriste --}}
                <div class="p-8 bg-white/5 border-l-2 border-amber-500/30 rounded-r-2xl">
                    <h3 class="text-xs font-black text-amber-500 uppercase tracking-widest mb-4 italic">Synopsis</h3>
                    <div class="text-gray-300 leading-relaxed italic text-lg">
                        {{ $book->description ?? "Aucun synopsis disponible pour cet ouvrage. La base de données sera mise à jour prochainement." }}
                    </div>
                </div>

                {{-- BLOC ACTION --}}
                <div class="p-1 bg-gradient-to-r from-amber-500/30 to-transparent rounded-3xl">
                    <div class="bg-[#0a0a0a] p-8 rounded-[1.4rem] flex flex-col md:flex-row items-center justify-between gap-8">
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Valeur d'acquisition</span>
                            <div class="text-4xl font-black text-white mt-1">
                                {{ number_format($book->price, 0, '.', ' ') }} <span class="text-amber-500 text-sm">CDF</span>
                            </div>
                        </div>

                        <div class="w-full md:w-auto">
                            @auth
                                @if(auth()->user()->purchases()->where('book_id', $book->id)->exists())
                                    <x-button 
                                        label="DÉJÀ DANS VOTRE BIBLIOTHÈQUE" 
                                        icon="o-check-circle" 
                                        class="w-full bg-white/5 text-gray-500 border-none cursor-not-allowed font-black italic text-xs py-4" 
                                        disabled 
                                    />
                                @else
                                    <x-button 
                                        wire:click="addToCart"
                                        label="AJOUTER AU PANIER" 
                                        icon="o-shopping-bag" 
                                        class="w-full btn-gradient px-12 py-6 text-sm font-black tracking-widest shadow-xl shadow-orange-500/20" 
                                        wire:loading.attr="disabled"
                                    />
                                @endif
                            @else
                                <x-button 
                                    label="CONNECTEZ-VOUS POUR ACHETER" 
                                    link="/login" 
                                    class="w-full btn-outline border-amber-500/50 text-amber-500 hover:bg-amber-500 hover:text-black font-black text-xs py-4" 
                                />
                            @endauth
                        </div>
                    </div>
                </div>
                
                {{-- Garanties --}}
                <div class="flex gap-8 px-4">
                    <div class="flex items-center gap-2">
                        <x-icon name="o-shield-check" class="w-4 h-4 text-amber-500/50" />
                        <span class="text-[9px] font-bold text-gray-600 uppercase tracking-widest">Sécurisé</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-icon name="o-bolt" class="w-4 h-4 text-amber-500/50" />
                        <span class="text-[9px] font-bold text-gray-600 uppercase tracking-widest">Instantanné</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>