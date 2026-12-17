<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($this->modules() as $module)
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950 dark:text-white">
                            {{ $module['label'] }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            {{ $module['id'] }}
                            @if ($module['depends_on'] !== [])
                                · depends on {{ implode(', ', $module['depends_on']) }}
                            @endif
                        </p>
                    </div>
                    <span @class([
                        'inline-flex rounded-full px-2 py-0.5 text-xs font-medium',
                        'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' => $module['installed'],
                        'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' => ! $module['installed'],
                    ])>
                        {{ $module['installed'] ? 'Installed' : 'Not installed' }}
                    </span>
                </div>

                <div class="mt-4">
                    @if ($module['installed'])
                        <x-filament::button
                            color="danger"
                            wire:click="uninstallModule({{ \Illuminate\Support\Js::from($module['id']) }})"
                        >
                            Uninstall
                        </x-filament::button>
                    @else
                        <x-filament::button
                            color="primary"
                            wire:click="installModule({{ \Illuminate\Support\Js::from($module['id']) }})"
                        >
                            Install
                        </x-filament::button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
