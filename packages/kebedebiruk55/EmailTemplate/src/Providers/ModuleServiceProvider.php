<?php

namespace kebedebiruk55\EmailTemplate\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\EmailTemplate\Models\EmailTemplate::class,
    ];
}
