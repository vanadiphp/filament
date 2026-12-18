@if ($module['orphaned'] ?? false)
    <x-filament::badge color="warning" size="sm">
        Orphaned
    </x-filament::badge>
@elseif ($module['installed'])
    <x-filament::badge color="success" size="sm">
        Installed
    </x-filament::badge>
@else
    <x-filament::badge color="gray" size="sm">
        Available
    </x-filament::badge>
@endif