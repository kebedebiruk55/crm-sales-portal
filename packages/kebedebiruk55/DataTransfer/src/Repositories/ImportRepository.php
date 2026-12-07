<?php

namespace kebedebiruk55\DataTransfer\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;
use kebedebiruk55\DataTransfer\Contracts\Import;

class ImportRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Import::class;
    }
}
