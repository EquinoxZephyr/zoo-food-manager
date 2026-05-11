<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    /** @use HasFactory<\Database\Factories\AreaFactory> */
    /** use HasFactory; **/

    protected $fillable = ['name', 'description'];

    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    public function foodSupplies() {
        return $this->morphMany(FoodSupply::class, 'feedable');
    }
}
