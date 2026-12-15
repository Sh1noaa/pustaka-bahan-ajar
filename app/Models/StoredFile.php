<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoredFile extends Model
{
    protected $primaryKey = 'path';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'path',
        'mime',
        'size',
        'content_base64',
    ];
}
