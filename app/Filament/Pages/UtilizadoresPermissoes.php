<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class UtilizadoresPermissoes extends Page
{
    protected string $view = 'filament.pages.utilizadores-permissoes';

    protected static ?string $navigationLabel = 'Utilizadores e permissões';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestão';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 4;
}
