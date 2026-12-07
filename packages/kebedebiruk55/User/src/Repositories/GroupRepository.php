<?php

namespace kebedebiruk55\User\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class GroupRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\User\Contracts\Group';
    }
}
