<?php

namespace kebedebiruk55\Activity\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class ParticipantRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Activity\Contracts\Participant';
    }
}
