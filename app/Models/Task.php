<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KPIs;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'assigned_to',
        'due_date',
    ];

    public function kpis()
    {
        return $this->hasMany(KPIs::class);
    }

    public function performances()
    {
        return $this->hasMany(TaskPerformance::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
