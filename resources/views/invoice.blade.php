<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture_Bookso_{{ $purchase->id }}</title>
    
    {{-- Scripts de base --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Chargement de Print.js --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/print-js/1.6.0/print.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/print-js/1.6.0/print.js"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=JetBrains+Mono:wght@400;700&display=swap');
        
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            #printable-invoice { shadow: none !important; border: none !important; }
        }

        /* Animation pour le bouton */
        .btn-glow {
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.3);
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            box-shadow: 0 0 35px rgba(245, 158, 11, 0.6);
        }
    </style>
</head>
<body class="bg-[#0a0a0a] min-h-screen py-12 px-4">

    {{-- CONTENEUR DE LA FACTURE --}}
    <div id="printable-invoice" class="max-w-4xl mx-auto bg-white text-black shadow-2xl rounded-sm overflow-hidden">
        
        {{-- En-tête Premium --}}
        <div class="p-10 border-b-8 border-amber-500">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-5xl font-black italic tracking-tighter uppercase">Book<span class="text-amber-500">so.</span></h1>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.4em] mt-1">Plateforme de Savoir Numérique</p>
                </div>
                <div class="text-right uppercase">
                    <h2 class="text-3xl font-bold tracking-tighter">Facture Officielle</h2>
                    <p class="font-mono text-sm font-bold text-amber-600 mt-1">REF: BK-{{ $purchase->created_at->format('Y') }}-{{ str_pad($purchase->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>

        <div class="p-10">
            {{-- Section Coordonnées --}}
            <div class="grid grid-cols-2 gap-16 mb-12">
                <div>
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 border-b pb-1">Émetteur</h3>
                    <div class="text-sm space-y-1 text-gray-800">
                        <p class="font-bold text-base">BOOKSO DIGITAL SOLUTIONS Ltd.</p>
                        <p>Siège Social : 1244 Avenue de la Révolution</p>
                        <p>Lubumbashi, Haut-Katanga, RDC</p>
                        <div class="pt-2 text-[11px] text-gray-500 font-mono">
                            <p>RCCM: CD/LSH/RCCM/22-B-0045</p>
                            <p>ID NAT: 01-9-N12345T</p>
                            <p>Numéro Impôt: A2203445X</p>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 border-b pb-1">Destinataire</h3>
                    <div class="text-sm space-y-1 text-gray-800">
                        <p class="font-bold text-base uppercase">{{ $purchase->user->name }}</p>
                        <p>{{ $purchase->user->email }}</p>
                        <p class="pt-2">Date d'émission : <span class="font-bold">{{ $purchase->created_at->format('d/m/Y') }}</span></p>
                        <p>Heure locale : {{ $purchase->created_at->format('H:i') }}</p>
                    </div>
                </div>
            </div>

            {{-- Corps de la Facture --}}
            <table class="w-full mb-12 border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-[10px] font-black uppercase tracking-widest text-gray-600">
                        <th class="p-4 border-b border-gray-300">Description du Produit</th>
                        <th class="p-4 border-b border-gray-300 text-center">Quantité</th>
                        <th class="p-4 border-b border-gray-300 text-right">Prix Unitaire</th>
                        <th class="p-4 border-b border-gray-300 text-right">Total Net</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="p-4 py-8">
                            <p class="font-extrabold text-xl tracking-tight">{{ $purchase->book->title }}</p>
                            <p class="text-sm text-gray-500 italic mt-1 font-medium italic">Auteur : {{ $purchase->book->author }}</p>
                            <div class="flex gap-2 mt-3">
                                <span class="text-[9px] bg-amber-100 text-amber-700 px-2 py-0.5 rounded font-bold uppercase">Digital PDF</span>
                                <span class="text-[9px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded font-bold uppercase">Accès Illimité</span>
                            </div>
                        </td>
                        <td class="p-4 text-center font-mono font-bold text-gray-600">01</td>
                        <td class="p-4 text-right font-mono">{{ number_format($purchase->price_paid, 0, '.', ' ') }} CDF</td>
                        <td class="p-4 text-right font-bold font-mono text-lg">{{ number_format($purchase->price_paid, 0, '.', ' ') }} CDF</td>
                    </tr>
                </tbody>
            </table>

            {{-- Récapitulatif Financier --}}
            <div class="flex justify-end mb-16">
                <div class="w-full max-w-xs">
                    <div class="space-y-3 border-t-4 border-gray-50 pt-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Total Hors Taxes (HT)</span>
                            <span class="font-mono font-bold">{{ number_format($purchase->price_paid, 0, '.', ' ') }} CDF</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">TVA (0.0%)</span>
                            <span class="font-mono font-bold">0 CDF</span>
                        </div>
                        <div class="flex justify-between items-center py-5 border-t-2 border-black mt-4">
                            <span class="font-black uppercase italic text-sm">Total à Payer (TTC)</span>
                            <span class="text-4xl font-black font-mono tracking-tighter">
                                {{ number_format($purchase->price_paid, 0, '.', ' ') }} <span class="text-xs">CDF</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pied de Page Légal --}}
            <div class="grid grid-cols-2 gap-12 pt-10 border-t border-dashed border-gray-300">
                <div class="text-[10px] text-gray-500 space-y-2 uppercase leading-relaxed tracking-wider">
                    <p class="font-bold text-black">Informations de Paiement :</p>
                    <p>Méthode : Solde Wallet Cliqué-Payé</p>
                    <p>Statut : <span class="text-green-600 font-bold">Payé intégralement</span></p>
                    <p>Transaction ID : {{ strtoupper(Str::random(12)) }}</p>
                </div>
                <div class="text-right text-[10px] text-gray-400 space-y-1 uppercase leading-relaxed">
                    <p>Bookso garantit l'authenticité de cet achat numérique.</p>
                    <p>Les remboursements ne sont pas applicables sur les livres numériques.</p>
                    <p class="italic">Ceci est une facture électronique originale.</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 p-6 text-center border-t border-gray-100">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-[0.3em]">Bonne lecture sur votre plateforme Bookso</p>
        </div>
    </div>

    {{-- ACTIONS FLOTTANTES --}}
    <div class="fixed bottom-10 left-1/2 -translate-x-1/2 flex gap-4 no-print">
        <button 
            type="button"
            onclick="doPrint()" 
            class="bg-amber-500 text-black px-12 py-5 rounded-full font-black text-xs uppercase tracking-[0.2em] btn-glow hover:-translate-y-1 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Imprimer la facture
        </button>
        
        <button onclick="window.close()" class="bg-white/10 backdrop-blur-md text-white px-8 py-5 rounded-full font-black text-xs uppercase border border-white/20 hover:bg-white/30 transition-all italic">
            Fermer
        </button>
    </div>

    <script>
        function doPrint() {
            if (typeof printJS === "undefined") {
                console.error("Print.js not loaded yet");
                alert("Le module d'impression est en cours de chargement. Veuillez patienter...");
                return;
            }

            printJS({
                printable: 'printable-invoice',
                type: 'html',
                targetStyles: ['*'], // Capture tous les styles Tailwind
                style: '@page { size: auto; margin: 10mm; } body { padding: 0; } #printable-invoice { border: none; box-shadow: none; }',
                scanStyles: true
            });
        }
    </script>

</body>
</html>