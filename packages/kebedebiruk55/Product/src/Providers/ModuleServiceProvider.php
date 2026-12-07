<?php

namespace kebedebiruk55\Product\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Product\Models\Product::class,
        \kebedebiruk55\Product\Models\ProductInventory::class,
    ];
}
