<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Category extends Model
{
    protected $table = 'categories';
    
    protected $fillable = [
        'nama',
        'desc'
    ];

    public function transaksis() {
        return $this->hasMany(Transaksi::class);
    }
}
