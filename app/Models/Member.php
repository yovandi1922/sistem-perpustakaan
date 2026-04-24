<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'address', 'phone',
    ];

    // Relasi: Satu member bisa punya banyak loan
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Relasi opsional ke user aplikasi.
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
