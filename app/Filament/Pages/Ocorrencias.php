<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Ocorrencias extends Page
{
    protected string $view = 'filament.pages.ocorrencias';

    protected static ?string $navigationLabel = 'Ocorrências';

    protected static string|\UnitEnum|null $navigationGroup = 'Operações';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 2;
}
