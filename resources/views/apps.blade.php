@php
    use Filament\Support\Enums\IconSize;
    use function Filament\Support\generate_icon_html;

    $appsLayout = $this->appsLayout;
    $modules = $this->modules();
    $appsCssPath = dirname((new ReflectionClass(\Vanadi\Filament\VanadiFilamentServiceProvider::class))->getFileName(), 2).'/resources/css/apps.css';
@endphp

<x-filament-panels::page>
    @if (is_file($appsCssPath))
        <style>{!! file_get_contents($appsCssPath) !!}</style>
    @endif

    <div class="fi-vanadi-apps">
        <p class="fi-vanadi-apps__intro">
            Install apps for the current company from the ERP Settings panel. Modules gate launcher tiles and navigation the same way Odoo Apps do.
        </p>

        @if ($modules === [])
            <div class="fi-vanadi-apps__empty">
                <div class="fi-font-medium">No modules registered</div>
                <div class="fi-vanadi-apps__intro" style="margin: 0.25rem auto 0; max-width: 28rem;">
                    Domain packages register themselves when <code>vanadiphp/filament</code> is installed.
                </div>
            </div>
        @elseif ($appsLayout === 'list')
            <div class="fi-vanadi-apps__list">
                @foreach ($modules as $module)
                    <div class="fi-vanadi-apps__list-row" style="--vanadi-app-accent: {{ $module['color'] }}">
                        <div class="fi-vanadi-apps__list-main">
                            <div class="fi-vanadi-apps__media" aria-hidden="true">
                                @if (filled($module['logo']))
                                    <img src="{{ $module['logo'] }}" alt="">
                                @elseif (filled($module['icon']))
                                    {!! generate_icon_html($module['icon'], size: IconSize::Large)?->toHtml() !!}
                                @else
                                    <span class="fi-vanadi-apps__media-fallback">{{ $module['initials'] }}</span>
                                @endif
                            </div>
                            <div class="fi-vanadi-apps__copy">
                                <div class="fi-vanadi-apps__list-title">
                                    <span>{{ $module['label'] }}</span>
                                    @include('vanadi-filament::apps-module-badge', ['module' => $module])
                                </div>
                                <div class="fi-vanadi-apps__list-desc">{{ $module['description'] }}</div>
                                <div class="fi-vanadi-apps__id">
                                    {{ $module['id'] }}
                                    @if ($module['depends_on'] !== [])
                                        · depends on {{ implode(', ', $module['depends_on']) }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="fi-vanadi-apps__actions">
                            @include('vanadi-filament::apps-module-actions', ['module' => $module])
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div @class([
                'fi-vanadi-apps__grid',
                'fi-vanadi-apps__grid--grid' => $appsLayout === 'grid',
                'fi-vanadi-apps__grid--tiles' => $appsLayout === 'tiles',
            ])>
                @foreach ($modules as $module)
                    <article
                        @class([
                            'fi-vanadi-apps__card',
                            'fi-vanadi-apps__card--tiles' => $appsLayout === 'tiles',
                            'is-installed' => $module['installed'],
                        ])
                        style="--vanadi-app-accent: {{ $module['color'] }}"
                    >
                        <div class="fi-vanadi-apps__card-accent"></div>

                        <div class="fi-vanadi-apps__card-body">
                            <div class="fi-vanadi-apps__card-top">
                                <div class="fi-vanadi-apps__media" aria-hidden="true">
                                    @if (filled($module['logo']))
                                        <img src="{{ $module['logo'] }}" alt="">
                                    @elseif (filled($module['icon']))
                                        {!! generate_icon_html($module['icon'], size: IconSize::Large)?->toHtml() !!}
                                    @else
                                        <span class="fi-vanadi-apps__media-fallback">{{ $module['initials'] }}</span>
                                    @endif
                                </div>

                                @include('vanadi-filament::apps-module-badge', ['module' => $module])
                            </div>

                            <div class="fi-vanadi-apps__copy">
                                <h3 class="fi-vanadi-apps__title">{{ $module['label'] }}</h3>
                                <div class="fi-vanadi-apps__id">{{ $module['id'] }}</div>
                            </div>

                            @if ($appsLayout === 'grid')
                                <p class="fi-vanadi-apps__desc">{{ $module['description'] }}</p>
                            @endif

                            @if ($module['depends_on'] !== [])
                                <p class="fi-vanadi-apps__depends">
                                    Depends on <strong>{{ implode(', ', $module['depends_on']) }}</strong>
                                </p>
                            @endif

                            <div class="fi-vanadi-apps__actions">
                                @include('vanadi-filament::apps-module-actions', ['module' => $module])
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
