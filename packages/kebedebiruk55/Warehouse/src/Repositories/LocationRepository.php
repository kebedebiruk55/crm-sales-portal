<?php

namespace kebedebiruk55\Warehouse\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class LocationRepository extends Repository
{
    /**
     * Searchable fields
     */
    protected $fieldSearchable = [
        'name',
        'warehouse_id',
    ];

    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Warehouse\Contracts\Location';
    }
}
