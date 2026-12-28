<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Financeiro extends Page
{
    protected string $view = 'filament.pages.financeiro';

    protected static ?string $navigationLabel = 'Financeiro';

    protected static string|\UnitEnum|null $navigationGroup = 'Operações';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wallet';

    protected static ?int $navigationSort = 1;
}
