<?php

namespace kebedebiruk55\Core\Repositories;

use Prettus\Repository\Traits\CacheableRepository;
use kebedebiruk55\Core\Eloquent\Repository;

class CountryStateRepository extends Repository
{
    use CacheableRepository;

    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Core\Contracts\CountryState';
    }
}
