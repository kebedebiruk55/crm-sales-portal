<?php

return [
    'modules' => [
        \kebedebiruk55\Activity\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Admin\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Attribute\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Automation\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Contact\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Core\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\DataGrid\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\EmailTemplate\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Email\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Lead\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Product\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Quote\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Tag\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\User\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\Warehouse\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\WebForm\Providers\ModuleServiceProvider::class,
        \kebedebiruk55\DataTransfer\Providers\ModuleServiceProvider::class,
    ],

    'register_route_models' => true,
];
