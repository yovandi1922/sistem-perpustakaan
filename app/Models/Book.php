<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'publisher', 'year', 'stock',
    ];

    // Relasi: Satu buku bisa dipinjam di banyak loan
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
