<?php

namespace kebedebiruk55\Core\Providers;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Core\Models\CoreConfig::class,
        \kebedebiruk55\Core\Models\Country::class,
        \kebedebiruk55\Core\Models\CountryState::class,
    ];
}
