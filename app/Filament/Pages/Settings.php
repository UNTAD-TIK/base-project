<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Settings extends Page
{
    protected static ?string $slug = 'settings';
    
    protected static ?string $title = 'Settings';
    
    protected static bool $shouldRegisterNavigation = false;
    
    // Use the correct non-static property for the view
    protected string $view = 'filament.pages.settings';
}