<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $table = 'user';
    protected $primaryKey = 'iduser';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
    ];

    // USER → RoleUser (user bisa punya banyak role)
    public function roles()
    {
        return $this->hasMany(RoleUser::class, 'iduser', 'iduser');
    }

    // USER → ROLE UTAMA (ambil 1 role)
    public function primaryRole()
    {
        return $this->hasOne(RoleUser::class, 'iduser', 'iduser')->with('role');
    }
}
