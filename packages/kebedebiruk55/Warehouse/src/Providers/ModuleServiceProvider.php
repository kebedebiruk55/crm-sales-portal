<?php

namespace kebedebiruk55\Warehouse\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Warehouse\Models\Location::class,
        \kebedebiruk55\Warehouse\Models\Warehouse::class,
    ];
}
