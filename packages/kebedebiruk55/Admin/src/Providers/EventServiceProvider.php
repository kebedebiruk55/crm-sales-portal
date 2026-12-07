<?php

namespace kebedebiruk55\Admin\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'contacts.person.create.after' => [
            'kebedebiruk55\Admin\Listeners\Person@linkToEmail',
        ],

        'lead.create.after' => [
            'kebedebiruk55\Admin\Listeners\Lead@linkToEmail',
        ],

        'activity.create.after' => [
            'kebedebiruk55\Admin\Listeners\Activity@afterUpdateOrCreate',
        ],

        'activity.update.after' => [
            'kebedebiruk55\Admin\Listeners\Activity@afterUpdateOrCreate',
        ],
    ];
}
