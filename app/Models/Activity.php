<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'lecturer_id',
        'lecturer_name',
        'title',
        'date',
        'start_time',
        'end_time',
        'location',
        'participants',
        'organized_by',
        'description',
    ];

    /**
     * ✅ Relationships
     */

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

}
