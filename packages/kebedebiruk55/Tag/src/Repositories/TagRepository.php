<?php

namespace kebedebiruk55\Tag\Repositories;

use kebedebiruk55\Core\Eloquent\Repository;

class TagRepository extends Repository
{
    /**
     * Searchable fields
     */
    protected $fieldSearchable = [
        'name',
        'color',
        'user_id',
    ];

    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'kebedebiruk55\Tag\Contracts\Tag';
    }
}
