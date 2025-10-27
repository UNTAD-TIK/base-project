<?php

namespace App\Filament\Admin\Pages;

use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Admin\Widgets\PaymentChart;

class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        return [
            PaymentChart::class,
        ];
    }

    public function getFooterWidgets(): array
    {
        return [];
    }

    public function hasLogo(): bool
    {
        return false; // Ini menonaktifkan logo "filament"
    }
}
