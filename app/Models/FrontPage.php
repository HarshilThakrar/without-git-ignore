<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrontPage extends Model
{
    protected $table = 'front_pages';

    protected $fillable = [
        'name',
        'title',
        'sub_title',
        'details',
        'slug',
        'status',
        'is_static',
        'banner',
        'lms_id',
        'homepage',
    ];

    protected $casts = [
        'title' => 'array',
        'sub_title' => 'array',
        'details' => 'array',
    ];
}
