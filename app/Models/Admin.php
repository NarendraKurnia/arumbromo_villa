<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    public $timestamps = false;

    protected $fillable = [
        'nama_admin',
        'email',
        'username',
        'password',
        'role',
        'link_reset',
    ];

    protected $hidden = [
        'password',
        'link_reset',
    ];
}