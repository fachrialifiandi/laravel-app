<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Fruit;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function fruits()
    {
        return $this->hasMany(Fruit::class);
    }
}


?>