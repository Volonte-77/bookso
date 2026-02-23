<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Mary\Traits\Toast;

new #[Layout('components.layouts.app')] class extends Component {
    use Toast;

    public $amount = 0;

    public function recharge($value)
    {
        $user = auth()->user();
        
        // Simulation de recharge (en production, on redirigerait vers un paiement mobile money)
        $user->increment('balance', $value);
        
        $this->success("Félicitations !", "Votre compte a été crédité de " . number_format($value, 0, '.', ' ') . " CDF.");
    }
}; ?>

<div class="max-w-4xl mx-auto py-16 px-6">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-black text-white italic uppercase tracking-tighter mb-4">Recharger mon <span class="text-gradient">Compte</span></h1>
        <p class="text-gray-500 font-mono text-xs tracking-widest uppercase">Choisissez un pack de crédit pour vos acquisitions</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Pack 1 --}}
        <div class="card-hover p-8 text-center flex flex-col items-center">
            <x-icon name="o-bolt" class="w-8 h-8 text-amber-500/50 mb-4" />
            <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mb-2">Pack Découverte</span>
            <div class="text-3xl font-black text-white mb-8">5 000 <span class="text-xs text-amber-500">CDF</span></div>
            <x-button wire:click="recharge(5000)" label="CHOISIR" class="btn-gradient w-full py-4 text-[10px]" />
        </div>

        {{-- Pack 2 (Star) --}}
        <div class="card-hover p-8 text-center flex flex-col items-center border-amber-500 shadow-[0_0_30px_rgba(245,158,11,0.1)] relative">
            <div class="absolute -top-3 bg-amber-500 text-black text-[9px] font-black px-4 py-1 rounded-full tracking-widest">POPULAIRE</div>
            <x-icon name="o-fire" class="w-8 h-8 text-amber-500 mb-4" />
            <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mb-2">Pack Lecteur</span>
            <div class="text-3xl font-black text-white mb-8">15 000 <span class="text-xs text-amber-500">CDF</span></div>
            <x-button wire:click="recharge(15000)" label="CHOISIR" class="btn-gradient w-full py-6 text-[10px]" />
        </div>

        {{-- Pack 3 --}}
        <div class="card-hover p-8 text-center flex flex-col items-center">
            <x-icon name="o-star" class="w-8 h-8 text-amber-500/50 mb-4" />
            <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mb-2">Pack Collectionneur</span>
            <div class="text-3xl font-black text-white mb-8">50 000 <span class="text-xs text-amber-500">CDF</span></div>
            <x-button wire:click="recharge(50000)" label="CHOISIR" class="btn-gradient w-full py-4 text-[10px]" />
        </div>
    </div>
</div>