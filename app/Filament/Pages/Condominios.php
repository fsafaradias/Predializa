<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Condominios extends Page
{
    protected string $view = 'filament.pages.condominios';

    protected static ?string $navigationLabel = 'Condomínios';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestão';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static ?int $navigationSort = 2;
}
