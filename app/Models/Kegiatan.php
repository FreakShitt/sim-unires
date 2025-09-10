<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'Mstr_Kegiatan';
    protected $primaryKey = 'Kegiatan_Id';
    protected $guarded = ['*'];
}
