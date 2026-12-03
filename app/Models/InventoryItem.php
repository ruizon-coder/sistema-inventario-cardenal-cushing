<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'name', 'description', 'quantity', 'location_id', 'photo_path',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
