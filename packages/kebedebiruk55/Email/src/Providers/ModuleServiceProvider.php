<?php

namespace kebedebiruk55\Email\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Email\Models\Email::class,
        \kebedebiruk55\Email\Models\Attachment::class,
    ];
}
