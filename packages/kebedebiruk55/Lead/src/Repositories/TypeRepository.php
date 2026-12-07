<?php

namespace kebedebiruk55\Lead\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class TypeRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Lead\Contracts\Type';
    }
}
