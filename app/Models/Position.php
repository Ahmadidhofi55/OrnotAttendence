<?php
namespace App\Models;

use App\Models\Division;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $guarded = ['id'];
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    // Relasi ke User (Anak)
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
