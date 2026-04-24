<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'state', 'notes', 'token',
    ];

    public static function generateToken(): string
    {
        do {
            $token = bin2hex(random_bytes(16));
        } while (static::where('token', $token)->exists());

        return $token;
    }
}
