<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    protected $fillable = [
        'isbn',
        'title',
        'source',
        'status',
        'confidence',
    ];
}