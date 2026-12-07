<?php

namespace kebedebiruk55\WebForm\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class WebFormAttributeRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\WebForm\Contracts\WebFormAttribute';
    }
}
