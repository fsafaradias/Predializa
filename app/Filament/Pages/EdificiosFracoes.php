<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class EdificiosFracoes extends Page
{
    protected string $view = 'filament.pages.edificios-fracoes';

    protected static ?string $navigationLabel = 'Edifícios e frações';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestão';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?int $navigationSort = 3;
}
