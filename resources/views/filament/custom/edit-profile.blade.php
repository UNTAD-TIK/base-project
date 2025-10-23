<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}
        
        <div style="margin-top: 20px">
            <x-filament::button type="submit" color="warning">
                Simpan Perubahan
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>