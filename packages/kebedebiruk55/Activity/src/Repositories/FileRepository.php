<?php

namespace kebedebiruk55\Activity\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class FileRepository extends Repository
{
    /**
     * Specify model class name.
     *
     * @return mixed
     */
    public function model()
    {
        return \kebedebiruk55\Activity\Contracts\File::class;
    }
}
