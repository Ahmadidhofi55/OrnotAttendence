<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Allowance extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type'];

    /**
     * Relationship: The employees who receive this allowance.
     * We use 'withPivot' to access the 'amount' column in the pivot table.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'employee_allowances')
                    ->withPivot('amount')
                    ->withTimestamps();
    }

    /**
     * Helper to display type nicely.
     */
    public function getTypeBadgeAttribute()
    {
        if ($this->type == 'allowance') {
            return '<span class="px-2 py-1 rounded text-xs font-bold bg-green-100 text-green-700 border border-green-200">Allowance (+)</span>';
        } else {
            return '<span class="px-2 py-1 rounded text-xs font-bold bg-red-100 text-red-700 border border-red-200">Deduction (-)</span>';
        }
    }
}
