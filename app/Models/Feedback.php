<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Transaksi;
class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'user_id',
        'transaksi_id',
        'response',
        'comment'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }
}
