<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Division extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Relationship: A Division has many Positions.
     */
    public function positions()
    {
        return $this->hasMany(Position::class);
    }
}
