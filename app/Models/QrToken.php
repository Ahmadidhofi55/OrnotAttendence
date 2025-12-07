<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QrToken extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable =
        ['nonce',
        'user_id',
        'expires_at'];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if token is valid.
     */
    public function isValid()
    {
        return $this->expires_at->isFuture();
    }
}
