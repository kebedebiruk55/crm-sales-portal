<?php

namespace kebedebiruk55\Lead\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Lead\Models\Lead::class,
        \kebedebiruk55\Lead\Models\Pipeline::class,
        \kebedebiruk55\Lead\Models\Product::class,
        \kebedebiruk55\Lead\Models\Source::class,
        \kebedebiruk55\Lead\Models\Stage::class,
        \kebedebiruk55\Lead\Models\Type::class,
    ];
}
