@php
    $dependentLabels = implode(', ', $module['installed_dependent_labels'] ?? []);
    $hasDependents = ($module['installed_dependents'] ?? []) !== [];
@endphp

@if ($module['installed'])
    @if ($hasDependents)
        <x-filament::button
            color="danger"
            size="sm"
            wire:click="uninstallModule({{ \Illuminate\Support\Js::from($module['id']) }}, true)"
            wire:confirm="{{ 'Uninstall this app and all that depend on it: '.$dependentLabels.'. Continue?' }}"
            wire:loading.attr="disabled"
        >
            Uninstall all
        </x-filament::button>
    @else
        <x-filament::button
            color="danger"
            size="sm"
            wire:click="uninstallModule({{ \Illuminate\Support\Js::from($module['id']) }})"
            wire:loading.attr="disabled"
        >
            Uninstall
        </x-filament::button>
    @endif
@else
    <x-filament::button
        color="primary"
        size="sm"
        wire:click="installModule({{ \Illuminate\Support\Js::from($module['id']) }})"
        wire:loading.attr="disabled"
    >
        Install
    </x-filament::button>
@endif