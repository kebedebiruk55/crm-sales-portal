<?php

namespace kebedebiruk55\Activity\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Activity\Models\Activity::class,
        \kebedebiruk55\Activity\Models\File::class,
        \kebedebiruk55\Activity\Models\Participant::class,
    ];
}
