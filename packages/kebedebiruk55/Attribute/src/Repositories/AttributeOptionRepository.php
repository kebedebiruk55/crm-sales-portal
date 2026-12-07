<?php

namespace kebedebiruk55\Attribute\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class AttributeOptionRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Attribute\Contracts\AttributeOption';
    }
}
