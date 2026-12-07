<?php

namespace kebedebiruk55\User\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class RoleRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\User\Contracts\Role';
    }
}
