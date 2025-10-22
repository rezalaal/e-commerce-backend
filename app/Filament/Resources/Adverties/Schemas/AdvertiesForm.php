<?php

namespace App\Filament\Resources\Adverties\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AdvertiesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('content')
                    ->required(),
            ]);
    }
}
