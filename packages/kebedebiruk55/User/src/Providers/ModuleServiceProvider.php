<?php

namespace kebedebiruk55\User\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\User\Models\Group::class,
        \kebedebiruk55\User\Models\Role::class,
        \kebedebiruk55\User\Models\User::class,
    ];
}
