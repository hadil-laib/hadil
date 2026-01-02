<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'client';
    protected $primaryKey = 'ID_CLIENT';
    public $timestamps = false;

    protected $fillable = [
        'ID_USER',
        'ADDRESS',
        'PHONE',
        'BIRTHDAY'
    ];

    // Relationship back to User
    public function user()
    {
        return $this->belongsTo(User::class, 'ID_USER', 'ID_USER');
    }
}