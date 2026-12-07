<?php

namespace kebedebiruk55\Marketing\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;
use kebedebiruk55\Marketing\Contracts\Event;

class EventRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Event::class;
    }
}
