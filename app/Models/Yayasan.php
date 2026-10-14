<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Yayasan extends Model
{
    protected $table = 'yayasan';

    protected $fillable = ['nama', 'alamat'];
}