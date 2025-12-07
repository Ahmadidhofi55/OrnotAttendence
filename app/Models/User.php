<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $lastUser = self::query()
                            ->where('nik', 'like', 'OGI%')
                            ->latest('id')
                            ->first();

            $nextNumber = 1;

            if ($lastUser) {
                $lastNumber = (int) substr($lastUser->nik, 3);
                $nextNumber = $lastNumber + 1;
            }

            $nikNumber = str_pad($nextNumber, 7, '0', STR_PAD_LEFT);

            $user->nik = 'OGI' . $nikNumber;
        });
    }
   protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'nik',
        'office_id',
        'position_id',
        'status_ptkp',
        'has_npwp',
        'join_date',
        'resign_date',
        'birth_date',
        'birth_place',
        'address',
        'phone',
        'emergency_contact',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
    ];

    protected $casts = [
        'password' => 'hashed',
        'has_npwp' => 'boolean',
        'is_active' => 'boolean',
        'join_date' => 'date',
        'resign_date' => 'date',
        'birth_date' => 'date',
    ];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function getDivisionNameAttribute()
    {
        return $this->position->division->name ?? '-';
    }

    public function allowances()
    {
        return $this->belongsToMany(Allowance::class, 'employee_allowances')
                    ->withPivot('amount')
                    ->withTimestamps();
    }
}
