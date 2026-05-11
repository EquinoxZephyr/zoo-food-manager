<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodSupply extends Model
{
    /** @use HasFactory<\Database\Factories\FoodSupplyFactory> */
    /** use HasFactory; **/

    protected $fillable = ['feedable_id', 'feedable_type', 'food_name', 'quantity_kg', 'expiration_date'];

    public function feedable() {
        return $this->morphTo();
    }
}
