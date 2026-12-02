<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DuaPage extends Model
{
    protected $table = 'dua_pages';

    protected $fillable = ['need_name', 'prayed_on', 'after_salah', 'hands_raised', 'salah_name', 'private', 'words'];

    protected $casts = ['prayed_on' => 'date', 'after_salah' => 'boolean', 'hands_raised' => 'boolean', 'private' => 'boolean'];
}
