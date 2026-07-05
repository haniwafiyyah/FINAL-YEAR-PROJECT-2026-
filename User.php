<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // 1. Point kepada table 'users' anda
    protected $table = 'users';

    // 2. Set primary key kepada 'user_id'
    protected $primaryKey = 'user_id';

    // 3. Penting: Kerana user_id anda format string (A001), bukan integer
    public $incrementing = false;
    protected $keyType = 'string';

    // 4. Matikan timestamps jika table anda tiada column created_at/updated_at
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id', 
        'username',
        'password',
        'user_role',
        'full_name',   
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
    ];

    // Jika anda tidak menggunakan fungsi casting email_verified_at, 
    // anda boleh padam atau biarkan fungsi casts() ini.
}