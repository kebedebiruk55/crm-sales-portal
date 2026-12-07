<?php

namespace kebedebiruk55\Product\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class ProductInventoryRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Product\Contracts\ProductInventory';
    }
}
