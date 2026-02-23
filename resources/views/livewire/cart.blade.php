<?php

use Livewire\Volt\Component;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Mary\Traits\Toast;

new #[Layout('components.layouts.app')] class extends Component {
    use Toast;

    // Récupérer les articles du panier depuis la session
    public function getCartProperty()
    {
        return session()->get('cart', []);
    }

    // Calculer le total
    public function getTotalProperty()
    {
        return array_sum(array_column($this->cart, 'price'));
    }

    // Supprimer un livre du panier
    public function removeItem($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        
        $this->dispatch('cart-updated'); // Met à jour le compteur dans le nav
        $this->info('Article retiré.');
    }

    // Processus de paiement
    public function checkout()
    {
        $user = auth()->user();
        $total = $this->total;

        if (!auth()->check()) {
            $this->warning("Authentification requise", "Veuillez vous connecter pour acheter ce livre.");
            return $this->redirect('/login', navigate: true);
        }
        if ($user->balance < $total) {
            $this->error("Solde insuffisant ! Solde actuel : " . number_format($user->balance, 0, '.', ' ') . " CDF");
            return;
        }

        try {
            DB::transaction(function () use ($user) {
                foreach ($this->cart as $id => $item) {
                    // Création de l'achat avec le prix payé (pour l'historique)
                    Purchase::create([
                        'user_id' => $user->id,
                        'book_id' => $id,
                        'price_paid' => $item['price'] 
                    ]);
                }

                // Débiter le solde de l'utilisateur
                $user->decrement('balance', $this->total);
                
                // Vider le panier
                session()->forget('cart');
            });

            $this->success('Transaction confirmée. Vos livres sont disponibles !');
            $this->dispatch('cart-updated');
            
            return $this->redirectRoute('my-purchases', navigate: true);

        } catch (\Exception $e) {
            $this->error("Une erreur technique est survenue.");
        }
    }
}; ?>

<div class="max-w-4xl mx-auto py-12 px-6">
    <div class="flex items-center gap-4 mb-10">
        <div class="w-2 h-10 bg-amber-500"></div>
        <h1 class="text-4xl font-black text-white tracking-tighter italic uppercase">Finaliser l'acquisition</h1>
    </div>

    @if(empty($this->cart))
        <div class="text-center py-24 bg-[#0a0a0a] border border-dashed border-white/10 rounded-[2rem]">
            <x-icon name="o-shopping-cart" class="w-16 h-16 mx-auto text-gray-700 mb-6" />
            <p class="text-gray-400 italic font-medium tracking-widest uppercase mb-8">Votre panier est vide</p>
            <x-button label="RETOURNER AU CATALOGUE" link="/" class="btn-gradient px-8" />
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            {{-- LISTE DES ARTICLES --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($this->cart as $id => $item)
                    <div class="group flex items-center gap-6 bg-[#111111] p-4 rounded-2xl border border-white/5 hover:border-amber-500/30 transition-all">
                        <img src="{{ $item['cover'] }}" class="w-20 h-24 object-cover rounded-lg shadow-xl">
                        
                        <div class="flex-1">
                            <h3 class="font-bold text-white text-lg leading-tight">{{ $item['title'] }}</h3>
                            <p class="text-xs text-gray-500 mt-1 uppercase tracking-tighter italic">ID: {{ $id }} // {{ $item['author'] }}</p>
                            <div class="mt-3 text-amber-500 font-mono font-bold">
                                {{ number_format($item['price'], 0, '.', ' ') }} <span class="text-[10px]">CDF</span>
                            </div>
                        </div>

                        <button wire:click="removeItem({{ $id }})" class="p-2 text-gray-600 hover:text-red-500 transition-colors">
                            <x-icon name="o-trash" class="w-5 h-5" />
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- RÉSUMÉ DE LA COMMANDE --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28 bg-[#111111] border border-amber-500/20 rounded-[2rem] p-8 overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-amber-500 to-orange-600"></div>
                    
                    <h2 class="text-xs font-black text-gray-500 uppercase tracking-[0.3em] mb-8">Résumé</h2>

                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Articles ({{ count($this->cart) }})</span>
                            <span class="text-white font-mono">{{ number_format($this->total, 0, '.', ' ') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Frais de service</span>
                            <span class="text-green-500 font-mono">GRATUIT</span>
                        </div>
                        <div class="h-px bg-white/5 my-4"></div>
                        <div class="flex justify-between items-end">
                            <span class="text-xs font-bold text-white uppercase tracking-widest">Total</span>
                            <span class="text-3xl font-black text-amber-500 font-mono leading-none">
                                {{ number_format($this->total, 0, '.', ' ') }} <span class="text-[10px]">CDF</span>
                            </span>
                        </div>
                    </div>

                    @auth
                        <div class="mb-6 p-4 bg-white/5 rounded-xl border border-white/5">
                            <div class="flex justify-between items-center text-[10px] uppercase font-bold tracking-widest mb-2">
                                <span class="text-gray-500">Votre Solde actuel</span>
                                <span class="{{ auth()->user()->balance < $this->total ? 'text-red-500' : 'text-amber-500' }}">
                                    {{ number_format(auth()->user()->balance, 0, '.', ' ') }} CDF
                                </span>
                            </div>
                            <div class="w-full bg-gray-800 h-1 rounded-full overflow-hidden">
                                @php 
                                    $percent = auth()->user()->balance > 0 ? (auth()->user()->balance / max($this->total, 1)) * 100 : 0;
                                    $percent = min($percent, 100);
                                @endphp
                                <div class="bg-amber-500 h-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <x-button 
                            wire:click="checkout" 
                            label="CONFIRMER L'ACHAT" 
                            icon="o-bolt" 
                            class="w-full btn-gradient py-6 text-xs tracking-[0.2em] shadow-2xl shadow-amber-500/20" 
                            wire:loading.attr="disabled"
                        />
                    @else
                        <x-button label="SE CONNECTER" link="/login" class="w-full btn-outline border-amber-500 text-amber-500 py-6" />
                    @endauth

                    <p class="text-[9px] text-gray-600 text-center mt-6 uppercase tracking-widest leading-relaxed">
                        En confirmant, les fonds seront débités de votre compte Bookso de manière irréversible.
                    </p>
                </div>
            </div>

        </div>
    @endif
</div>