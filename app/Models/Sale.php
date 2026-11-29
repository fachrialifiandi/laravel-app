<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['fruit_id', 'user_id', 'quantity', 'unit_price', 'sold_at'];

    public function fruit()
    {
        return $this->belongsTo(Fruit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
