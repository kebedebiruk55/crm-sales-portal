<?php

namespace kebedebiruk55\Automation\Providers;

use kebedebiruk55\Automation\Models\Webhook;
use kebedebiruk55\Automation\Models\Workflow;
use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Define the modals to map with this module.
     *
     * @var array
     */
    protected $models = [
        Workflow::class,
        Webhook::class,
    ];
}
