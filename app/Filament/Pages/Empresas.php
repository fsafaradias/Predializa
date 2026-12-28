<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Empresas extends Page
{
    protected string $view = 'filament.pages.empresas';

    protected static ?string $navigationLabel = 'Empresas';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestão';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static ?int $navigationSort = 1;
}
