<?php

namespace kebedebiruk55\Quote\Providers;

use kebedebiruk55\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        \kebedebiruk55\Quote\Models\Quote::class,
        \kebedebiruk55\Quote\Models\QuoteItem::class,
    ];
}
