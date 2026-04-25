<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'court_id','name','date','start_time','end_time','price','status','snap_token'
    ];

    public function court()
    {
        return $this->belongsTo(Court::class);
    }
}