<?php

namespace kebedebiruk55\EmailTemplate\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class EmailTemplateRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\EmailTemplate\Contracts\EmailTemplate';
    }
}
