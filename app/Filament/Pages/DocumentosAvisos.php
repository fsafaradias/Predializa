<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class DocumentosAvisos extends Page
{
    protected string $view = 'filament.pages.documentos-avisos';

    protected static ?string $navigationLabel = 'Documentos e avisos';

    protected static string|\UnitEnum|null $navigationGroup = 'Operações';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-folder-open';

    protected static ?int $navigationSort = 4;
}
