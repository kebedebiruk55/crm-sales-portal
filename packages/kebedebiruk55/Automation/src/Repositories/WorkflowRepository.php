<?php

namespace kebedebiruk55\Automation\Repositories;

use kebedebiruk55\Automation\Contracts\Workflow;
use kebedebiruk55\Core\Eloquent\Repository;

class WorkflowRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Workflow::class;
    }
}
