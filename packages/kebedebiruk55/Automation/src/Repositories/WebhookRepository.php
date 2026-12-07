<?php

namespace kebedebiruk55\Automation\Repositories;

use kebedebiruk55\Automation\Contracts\Webhook;
use kebedebiruk55\Core\Eloquent\Repository;

class WebhookRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Webhook::class;
    }
}
