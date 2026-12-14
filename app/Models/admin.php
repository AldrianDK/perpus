<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    protected $fillable = ['username_admin', 'password_admin', 'nama_admin', 'no_hp_admin', 'email_admin'];
}