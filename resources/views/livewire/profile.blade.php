<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Purchase;
use Mary\Traits\Toast;

new #[Layout('components.layouts.app')] class extends Component {
    use Toast;

    public function with(): array
    {
        return [
            'history' => auth()->user()->purchases()->with('book')->latest()->get(),
            'total_spent' => auth()->user()->purchases()->sum('price_paid')
        ];
    }
}; ?>

<div class="max-w-5xl mx-auto py-12 px-6">
    {{-- ENTÊTE PROFIL --}}
    <div class="flex flex-col md:flex-row gap-8 items-center mb-16 p-8 bg-[#111111] border border-amber-500/10 rounded-[2.5rem] shadow-2xl">
        <div class="relative">
            <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-amber-500 to-orange-600 flex items-center justify-center text-black text-3xl font-black shadow-lg shadow-amber-500/20">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="absolute -bottom-1 -right-1 bg-green-500 w-6 h-6 rounded-full border-4 border-[#111111]"></div>
        </div>
        
        <div class="flex-1 text-center md:text-left">
            <h1 class="text-3xl font-black text-white uppercase tracking-tighter">{{ auth()->user()->name }}</h1>
            <p class="text-gray-500 font-mono text-xs uppercase tracking-widest mt-1">{{ auth()->user()->email }}</p>
            <div class="mt-4 flex flex-wrap justify-center md:justify-start gap-2">
                <span class="px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-[10px] font-bold text-amber-500 uppercase">Membre Premium</span>
                <span class="px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[10px] font-bold text-gray-400 uppercase italic">ID: #{{ str_pad(auth()->id(), 4, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>

        <div class="h-16 w-px bg-white/5 hidden md:block"></div>

        <div class="text-center md:text-right">
            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em]">Solde de votre compte</span>
            <div class="text-center md:text-right">
    <span class="text-[10px] font-bold text-amber-500 uppercase tracking-[0.2em]">Cadeau de bienvenue inclus</span>
    <div class="text-4xl font-black text-white italic mt-1">
        {{ number_format(auth()->user()->balance, 0, '.', ' ') }} <span class="text-sm text-amber-500 font-mono">CDF</span>
    </div>
</div>
            <a href="{{ route('recharge') }}" wire:navigate class="text-[10px] text-gray-400 hover:text-amber-500 transition-colors uppercase font-bold tracking-widest underline mt-2 block">
                + Recharger le compte
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        {{-- STATISTIQUES --}}
        <div class="space-y-6">
            <h2 class="text-xs font-black text-gray-500 uppercase tracking-[0.3em] mb-4">Statistiques</h2>
            <div class="p-6 bg-white/5 border border-white/5 rounded-2xl">
                <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest mb-2">Livres acquis</p>
                <p class="text-3xl font-black text-white italic">{{ $history->count() }}</p>
            </div>
            <div class="p-6 bg-white/5 border border-white/5 rounded-2xl">
                <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest mb-2">Total investi</p>
                <p class="text-3xl font-black text-white italic">{{ number_format($total_spent, 0, '.', ' ') }} <span class="text-xs text-amber-500 font-mono">CDF</span></p>
            </div>
        </div>

        {{-- HISTORIQUE --}}
        <div class="lg:col-span-2">
            <h2 class="text-xl font-black text-white uppercase italic tracking-tighter mb-6 flex items-center justify-between">
                <span class="flex items-center gap-3">
                    <x-icon name="o-clock" class="w-5 h-5 text-amber-500" />
                    Journal des transactions
                </span>
                <span class="text-[10px] text-gray-600 font-mono normal-case tracking-normal italic">{{ $history->count() }} opération(s)</span>
            </h2>

            <div class="space-y-4">
                @forelse($history as $item)
                    <div class="flex items-center justify-between p-5 bg-[#0a0a0a] border border-white/5 rounded-2xl hover:border-amber-500/20 transition-all group relative overflow-hidden">
                        <div class="flex items-center gap-4 relative z-10">
                            <div class="w-12 h-12 rounded-xl bg-amber-500/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <x-icon name="o-book-open" class="w-6 h-6 text-amber-500" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white uppercase tracking-tight group-hover:text-amber-400 transition-colors">
                                    {{ $item->book->title }}
                                </p>
                                <p class="text-[10px] text-gray-500 font-mono mt-1 italic">
                                    Achat effectué le {{ $item->created_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-6 relative z-10">
                            <div class="text-right">
                                <p class="text-sm font-black text-white">-{{ number_format($item->price_paid, 0, '.', ' ') }} CDF</p>
                                <span class="text-[8px] px-2 py-0.5 rounded bg-green-500/10 text-green-500 font-bold uppercase tracking-widest">Confirmé</span>
                            </div>
                            
                            {{-- Bouton Impression --}}
                            <a href="{{ route('invoice.print', $item->id) }}" target="_blank" class="p-3 bg-white/5 hover:bg-amber-500 hover:text-black rounded-xl transition-all text-gray-500" title="Imprimer la facture">
                                <x-icon name="o-printer" class="w-5 h-5" />
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center border border-dashed border-white/10 rounded-[2rem]">
                        <x-icon name="o-no-symbol" class="w-12 h-12 text-gray-800 mx-auto mb-4" />
                        <p class="text-gray-600 italic text-sm uppercase tracking-widest">Aucune activité enregistrée</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>