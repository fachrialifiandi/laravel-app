<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Fruit;

class Purchase extends Model
{
    protected $fillable = ['fruit_id', 'supplier_id', 'user_id', 'quantity', 'unit_cost', 'purchased_at'];

    public function fruit()
    {
        return $this->belongsTo(Fruit::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}