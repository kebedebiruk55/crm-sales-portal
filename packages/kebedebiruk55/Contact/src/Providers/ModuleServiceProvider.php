<?php

namespace kebedebiruk55\Contact\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Contact\Models\Person::class,
        \kebedebiruk55\Contact\Models\Organization::class,
    ];
}
