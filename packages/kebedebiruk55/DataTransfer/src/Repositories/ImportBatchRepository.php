<?php

namespace kebedebiruk55\DataTransfer\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;
use kebedebiruk55\DataTransfer\Contracts\ImportBatch;

class ImportBatchRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ImportBatch::class;
    }
}
