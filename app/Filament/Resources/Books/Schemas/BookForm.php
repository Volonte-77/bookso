<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Placeholder;
use Fiament\Forms\Components\Toggle;
use Illuminate\Support\HtmlString;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
    ->relationship('category', 'name')
    ->createOptionForm([
        TextInput::make('name')
            ->required()
            ->live(onBlur: true)
            ->afterStateUpdated(fn ($state, $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
        TextInput::make('slug')
            ->required()
            ->unique('categories', 'slug'),
    ])
    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('author')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('FC'),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('cover_image')
                    ->label('URL de la photo de couverture')
                    ->url() // Valide que c'est bien un format http://...
                    ->placeholder('https://exemple.com/image.jpg')
                    ->live(onBlur: true) // Permet de mettre à jour l'aperçu quand on sort du champ
                    ->required(),

                // Petit bonus : Afficher l'aperçu de l'image directement dans le formulaire
                Placeholder::make('cover_preview')
                    ->label('Aperçu de la couverture')
                    ->content(fn ($get) => $get('cover_image') 
                        ? new HtmlString("<img src='{$get('cover_image')}' style='height:150px; border-radius:8px; shadow:sm;'>")
                        : 'Aucune image saisie'
                    ),
                FileUpload::make('pdf_path')
                    ->required(),
            ]);
    }
}
