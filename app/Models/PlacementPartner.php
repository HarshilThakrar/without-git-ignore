<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlacementPartner extends Model
{
    use HasFactory;

    // Table name (agar Laravel convention follow kar rahe hain to yeh optional hai)
    protected $table = 'placement_partners';

    // Fillable fields jo mass assignment ke liye allow karne hain
    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'address',
        'website',
        'status',
        'remarks',
    ];

    // Agar aapko casts chahiye to yahan define kar sakte hain (optional)
    // protected $casts = [
    //     'status' => 'string',
    // ];
}
