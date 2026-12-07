<?php

namespace kebedebiruk55\Marketing\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Define the module's array.
     *
     * @var array
     */
    protected $models = [
        \kebedebiruk55\Marketing\Models\Event::class,
        \kebedebiruk55\Marketing\Models\Campaign::class,
    ];
}
