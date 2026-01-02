<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'ID_USER';
    
    // Map Laravel's expected fields to your schema
    public function getAuthIdentifierName()
    {
        return 'ID_USER';
    }

    public function getAuthPassword()
    {
        return $this->PASSWORD;
    }

    protected $fillable = [
        'NAME',
        'EMAIL',
        'PASSWORD',
        'ROLE'
    ];
    
    
    
   

    
    // Add this if you're using timestamps but your columns have different names
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
}