<?php

use Livewire\Volt\Component;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public $search = '';
    public $category = '';

    public function with(): array
    {
        return [
            'books' => Book::query()
                ->when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
                ->when($this->category, fn($q) => $q->where('category', $this->category))
                ->latest()
                ->get(),
        ];
    }
}; ?>

<div class="pb-20">
    {{-- HERO SECTION --}}
    <div class="relative py-20 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-amber-500/5 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-8 relative z-10 text-center">
            <h1 class="text-6xl md:text-8xl font-black tracking-tighter mb-6 uppercase">
                Explorez le <span class="text-gradient italic">Savoir</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-10">
                Accédez instantanément aux meilleurs ouvrages numériques. Téléchargement immédiat après achat.
            </p>
            
            {{-- Barre de recherche futuriste --}}
            <div class="max-w-xl mx-auto relative group">
                <div class="absolute inset-0 bg-amber-500/20 blur-xl group-focus-within:bg-amber-500/40 transition-all"></div>
                <input 
                    type="text" 
                    wire:model.live="search"
                    placeholder="Rechercher un titre ou un auteur..." 
                    class="relative w-full bg-[#111111] border border-white/10 rounded-2xl px-6 py-4 text-white focus:outline-none focus:border-amber-500/50 transition-all"
                >
            </div>
        </div>
    </div>

    {{-- CATALOGUE --}}
    <div class="max-w-7xl mx-auto px-8">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-2xl font-bold uppercase tracking-widest text-white">Catalogue Disponible</h2>
            <div class="h-px flex-1 bg-amber-500/20 mx-8"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($books as $book)
                <div class="card-hover group flex flex-col h-full">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img src="{{ $book->cover_image }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black to-transparent">
                            <span class="text-amber-400 font-mono font-bold text-xl leading-none">
                                {{ number_format($book->price, 0, '.', ' ') }} <span class="text-[10px]">CDF</span>
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="font-bold text-lg text-white mb-2 line-clamp-1 italic">{{ $book->title }}</h3>
                        <p class="text-gray-500 text-sm mb-6 uppercase tracking-tighter">ID: {{ $book->id }} // {{ $book->author }}</p>
                        
                        <div class="mt-auto">
                            <x-button 
                                label="DÉCOUVRIR" 
                                link="/books/{{ $book->id }}"
                                class="w-full btn-gradient py-3 text-xs tracking-[0.2em]" 
                            />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>