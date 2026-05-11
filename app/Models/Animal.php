<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    /** @use HasFactory<\Database\Factories\AnimalFactory> */
    /** use HasFactory; **/

    protected $fillable = ['area_id', 'name', 'age_group', 'diet_notes', 'image_path'];

    public function area() {
        return $this->belongsTo(Area::class);
    }
    
    public function foodSupplies() {
        return $this->morphMany(FoodSupply::class, 'feedable');
    }
}
