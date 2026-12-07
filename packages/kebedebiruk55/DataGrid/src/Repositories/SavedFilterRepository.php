<?php

namespace kebedebiruk55\DataGrid\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;
use kebedebiruk55\DataGrid\Contracts\SavedFilter;

class SavedFilterRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SavedFilter::class;
    }
}
