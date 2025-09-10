<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerCompany extends Model
{
    protected $fillable = [
        'name',
        'company_name',
        'logo',
        'description',
        'website',
        'industry',
        'location',
        'employees',
        'founded',
        'partnership_since',
        'job_openings',
        'rating',
        'email',
        'phone',
        'address',
        'status',
        'remarks',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'job_openings' => 'integer',
    ];
}
