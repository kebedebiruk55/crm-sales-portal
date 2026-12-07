<?php

namespace kebedebiruk55\Lead\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class ProductRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Lead\Contracts\Product';
    }
}
