<?php

namespace kebedebiruk55\DataTransfer\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Define models to map with repository interfaces.
     *
     * @var array
     */
    protected $models = [
        \kebedebiruk55\DataTransfer\Models\Import::class,
        \kebedebiruk55\DataTransfer\Models\ImportBatch::class,
    ];
}
