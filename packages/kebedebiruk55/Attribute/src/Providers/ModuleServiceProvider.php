<?php

namespace kebedebiruk55\Attribute\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Attribute\Models\Attribute::class,
        \kebedebiruk55\Attribute\Models\AttributeOption::class,
        \kebedebiruk55\Attribute\Models\AttributeValue::class,
    ];
}
