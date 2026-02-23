<?php
use Livewire\Volt\Volt;
use App\Models\Purchase;

use Illuminate\Support\Facades\Route;

// On protège la route avec le middleware 'auth' pour que seuls les connectés y accèdent
//Volt::route('/mes-achats', 'books.my-purchases')->middleware('auth')->name('my-purchases');
Volt::route('/mes-achats', 'books.my-purchases')
    ->middleware('auth')
    ->name('my-purchases');
// Route pour la page d'accueil / catalogue
Volt::route('/', 'home')->name('home');
Volt::route('/books/{book}', 'books.show')->name('book.show');
Volt::route('/panier', 'cart')->name('cart');
Volt::route('/recharge', 'recharge')->name('recharge');
//Route::get('/', function () {return view('welcome');});
Route::get('/download-book/{purchase}', function (App\Models\Purchase $purchase) {
    // Vérification de sécurité : l'utilisateur est-il le propriétaire ?
    if (auth()->id() !== $purchase->user_id) {
        abort(403, 'Accès non autorisé.');
    }

    $filePath = $purchase->book->pdf_path;

    if (!Storage::disk('local')->exists($filePath)) {
        abort(404, 'Fichier introuvable.');
    }
    // On force le téléchargement du fichier depuis le dossier privé
    return Storage::disk('local')->download(
        $filePath, 
        $purchase->book->title . '.pdf'
    );
})->middleware('auth')->name('book.download');
// Route pour le profil (Livewire Volt)
Volt::route('/profil', 'profile')
    ->middleware('auth')
    ->name('profile');

// Route pour l'affichage de la facture (Vue classique)
Route::get('/facture/{purchase}', function (Purchase $purchase) {
    if (auth()->id() !== $purchase->user_id) abort(403);
    return view('invoice', compact('purchase'));
})->middleware('auth')->name('invoice.print');

Volt::route('/login', 'auth.login')->name('login')->middleware('guest');
Volt::route('/register', 'auth.register')->name('register')->middleware('guest');

Route::get('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('logout');