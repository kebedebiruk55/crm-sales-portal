<?php

namespace kebedebiruk55\EmailTemplate\Models;

use Illuminate\Database\Eloquent\Model;
use kebedebiruk55\EmailTemplate\Contracts\EmailTemplate as EmailTemplateContract;

class EmailTemplate extends Model implements EmailTemplateContract
{
    protected $fillable = [
        'name',
        'subject',
        'content',
    ];
}
