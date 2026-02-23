<?php

use Livewire\Volt\Component;
use App\Models\Purchase;
use Livewire\Attributes\Layout; 
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.app')] class extends Component
{
    public function with(): array
    {
        return [
            'purchases' => Auth::user()->purchases()->with('book')->latest()->get(),
        ];
    }
}; 
?>

<div class="max-w-5xl mx-auto py-10 px-4">
    {{-- Header de la page --}}
    <x-header title="Ma Bibliothèque" subtitle="Retrouvez ici tous vos livres achetés" separator progress-indicator />

    @if($purchases->isEmpty())
        {{-- État vide si aucun achat --}}
        <div class="text-center py-20 bg-[#111111] border border-amber-500/20 rounded-2xl">
            <svg class="w-16 h-16 mx-auto text-amber-400/50 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.755 2 16.5S6.5 26.75 12 26.75s10-4.502 10-10.25S17.5 6.253 12 6.253z"></path>
            </svg>
            <p class="text-2xl font-bold text-gray-100 mb-2">Votre bibliothèque est vide</p>
            <p class="text-gray-400 mb-6">Commencez votre collection dès aujourd'hui !</p>
            <a href="/" class="inline-block btn-gradient">Parcourir le Catalogue</a>
        </div>
    @else
        {{-- Liste des achats --}}
        <div class="py-8">
            {{-- Titre Section --}}
            <div class="mb-10">
                <h2 class="text-3xl font-black text-gradient mb-2">Votre Bibliothèque</h2>
                <p class="text-gray-400">{{ $purchases->count() }} livre(s) dans votre collection</p>
            </div>

            {{-- Grid de Cartes --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($purchases as $purchase)
                    <div class="card-hover group">
                        {{-- Image Container --}}
                        <div class="relative aspect-[3/4] overflow-hidden bg-gradient-to-br from-gray-900 to-black">
                            <img 
                                src="{{ $purchase->book->cover_image }}" 
                                alt="{{ $purchase->book->title }}"
                                class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500" 
                            />
                            
                            {{-- Overlay Sombre au Survol --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            {{-- Badge Acheté --}}
                            <div class="absolute top-3 right-3">
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-gradient-to-r from-amber-400 to-orange-500 text-black shadow-lg shadow-orange-500/50">
                                    ✓ Acheté
                                </span>
                            </div>
                            
                            {{-- Bouton Téléchargement au Survol --}}
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                                <a 
    href="{{ route('book.download', $purchase->id) }}" 
    class="btn-gradient shadow-2xl shadow-orange-500/50 flex items-center gap-2"
>
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
    </svg>
    Télécharger
</a>
                            </div>
                        </div>

                        {{-- Infos --}}
                        <div class="p-4 space-y-3">
                            <div>
                                <h3 class="font-bold text-white text-sm line-clamp-2 hover:text-amber-300 transition-colors">{{ $purchase->book->title }}</h3>
                                <p class="text-xs text-gray-400 mt-1">Par <span class="text-amber-300">{{ $purchase->book->author }}</span></p>
                            </div>
                            
                            {{-- Meta Info --}}
                            <div class="pt-3 border-t border-amber-500/20 flex justify-between items-center text-xs text-gray-500">
                                <span>Acheté le</span>
                                <span class="text-amber-300 font-semibold">{{ $purchase->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
