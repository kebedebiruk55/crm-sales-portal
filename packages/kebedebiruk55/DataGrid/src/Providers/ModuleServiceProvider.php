<?php

namespace kebedebiruk55\DataGrid\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\DataGrid\Models\SavedFilter::class,
    ];
}
