<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            return $this->redirectIntended('/', navigate: true);
        }

        $this->addError('email', 'Identifiants incorrects.');
    }
}; ?>

<div class="min-h-[80vh] flex items-center justify-center px-6">
    <div class="w-full max-w-md">
        <div class="bg-[#0f0f0f] border border-amber-500/20 rounded-[2rem] p-10 shadow-2xl relative overflow-hidden">
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-orange-500/10 blur-[80px]"></div>

            <div class="text-center mb-10">
                <h2 class="text-3xl font-black text-white uppercase italic tracking-tighter">Accès Membre</h2>
                <p class="text-gray-500 text-xs mt-2 uppercase tracking-widest font-bold">Bon retour dans votre bibliothèque</p>
            </div>

            <form wire:submit="login" class="space-y-6">
                <x-input label="Email" wire:model="email" icon="o-at-symbol" type="email" class="bg-white/5 border-white/10" />
                
                <x-input label="Mot de passe" wire:model="password" icon="o-lock-closed" type="password" class="bg-white/5 border-white/10" />

                <div class="flex items-center justify-between px-1">
                    <x-checkbox label="Se souvenir de moi" wire:model="remember" class="checkbox-amber" />
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-400 to-orange-500 text-black font-black rounded-xl hover:shadow-[0_0_30px_rgba(245,158,11,0.4)] transition-all uppercase text-xs tracking-widest">
                        Connexion sécurisée
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-500 text-xs uppercase tracking-widest">
                    Pas encore de compte ? 
                    <a href="/register" wire:navigate class="text-amber-500 font-bold hover:underline">S'inscrire</a>
                </p>
            </div>
        </div>
    </div>
</div>