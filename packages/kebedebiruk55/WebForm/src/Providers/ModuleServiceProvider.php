<?php

namespace kebedebiruk55\WebForm\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\WebForm\Models\WebForm::class,
        \kebedebiruk55\WebForm\Models\WebFormAttribute::class,
    ];
}
