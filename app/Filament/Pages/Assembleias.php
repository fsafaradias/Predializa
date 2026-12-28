<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Assembleias extends Page
{
    protected string $view = 'filament.pages.assembleias';

    protected static ?string $navigationLabel = 'Assembleias';

    protected static string|\UnitEnum|null $navigationGroup = 'Operações';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 3;
}
