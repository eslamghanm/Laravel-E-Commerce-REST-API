<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\ViewRecord;

use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class ViewProduct extends ViewRecord
{
    use \Filament\Resources\Pages\ViewRecord\Concerns\Translatable;

    protected static string $resource = ProductResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('Product')
                ->schema([
                    TextEntry::make('id'),

                    TextEntry::make('title'),
                    
                    TextEntry::make('description')->columnSpanFull(),

                    TextEntry::make('price')->money(),
                    TextEntry::make('quantity'),

                    \Filament\Infolists\Components\SpatieMediaLibraryImageEntry::make('image')
                        ->collection('image')
                        ->label('Image'),
                ])
                ->columns(2),
        ]);
    }
}
