<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Definicoes extends Page
{
    protected string $view = 'filament.pages.definicoes';

    protected static ?string $navigationLabel = 'Definições';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistema';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 1;
}
