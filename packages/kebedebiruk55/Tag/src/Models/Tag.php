<?php

namespace kebedebiruk55\Tag\Models;

use Illuminate\Database\Eloquent\Model;
use kebedebiruk55\Tag\Contracts\Tag as TagContract;
use kebedebiruk55\User\Models\UserProxy;

class Tag extends Model implements TagContract
{
    protected $table = 'tags';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'color',
        'user_id',
    ];

    /**
     * Get the user that owns the tag.
     */
    public function user()
    {
        return $this->belongsTo(UserProxy::modelClass());
    }
}
