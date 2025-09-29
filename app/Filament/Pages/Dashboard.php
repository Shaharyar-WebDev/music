<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use BackedEnum;

class Dashboard extends BaseDashboard
{
    protected static string $routePath = 'dashboard';

    protected static ?string $title = null;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-home';

    public function getColumns(): int | array
    {
        return 2;
    }

    protected int | string | array $columnSpan = 'full';
}
