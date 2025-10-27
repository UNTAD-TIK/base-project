<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Select::make('roles')
                    ->options(\Spatie\Permission\Models\Role::whereNull('deleted_at')->pluck('name', 'id'))
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->afterStateHydrated(fn ($state, $component, $record) => 
                        $component->state($record?->getAllRoles()?->pluck('id')->toArray() ?? [])
                    )
                    ->afterStateUpdated(fn ($state, $record) => $record->roles()->sync($state ?? [])),
            ]);
    }
}
