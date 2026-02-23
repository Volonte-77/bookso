<?php

use Livewire\Volt\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register()
    {
        $data = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($user);

        return $this->redirect('/', navigate: true);
    }
}; ?>

<div class="min-h-[80vh] flex items-center justify-center px-6">
    <div class="w-full max-w-md">
        {{-- Card --}}
        <div class="bg-[#0f0f0f] border border-amber-500/20 rounded-[2rem] p-10 shadow-2xl relative overflow-hidden">
            {{-- Effet de lumière --}}
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-amber-500/10 blur-[80px]"></div>

            <div class="text-center mb-10">
                <h2 class="text-3xl font-black text-white uppercase italic tracking-tighter">Créer un compte</h2>
                <p class="text-gray-500 text-xs mt-2 uppercase tracking-widest font-bold">Rejoignez l'élite Bookso</p>
            </div>

            <form wire:submit="register" class="space-y-6">
                <x-input label="Nom complet" wire:model="name" icon="o-user" class="bg-white/5 border-white/10 text-white" />
                
                <x-input label="Adresse Email" wire:model="email" icon="o-envelope" type="email" class="bg-white/5 border-white/10 text-white" />
                
                <x-input label="Mot de passe" wire:model="password" icon="o-key" type="password" class="bg-white/5 border-white/10 text-white" />
                
                <x-input label="Confirmer le mot de passe" wire:model="password_confirmation" icon="o-check" type="password" class="bg-white/5 border-white/10 text-white" />

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-400 to-orange-500 text-black font-black rounded-xl hover:shadow-[0_0_30px_rgba(245,158,11,0.4)] transition-all uppercase text-xs tracking-widest">
                        S'enregistrer maintenant
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-500 text-xs uppercase tracking-widest">
                    Déjà membre ? 
                    <a href="/login" wire:navigate class="text-amber-500 font-bold hover:underline">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
</div>