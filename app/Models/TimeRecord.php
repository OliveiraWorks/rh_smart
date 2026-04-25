<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeRecord extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'lunch_out',
        'lunch_in',
        'clock_out',
        'total_hours',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
