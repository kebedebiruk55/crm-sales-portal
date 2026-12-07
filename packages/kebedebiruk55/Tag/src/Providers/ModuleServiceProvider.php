<?php

namespace kebedebiruk55\Tag\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Tag\Models\Tag::class,
    ];
}
