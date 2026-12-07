<?php

namespace kebedebiruk55\Marketing\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;
use kebedebiruk55\Marketing\Contracts\Campaign;

class CampaignRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Campaign::class;
    }
}
