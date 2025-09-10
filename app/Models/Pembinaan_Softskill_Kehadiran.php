<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan_Softskill_Kehadiran extends Model
{
    protected $table = 'Pembinaan_Softskill_Kehadiran';
    protected $primaryKey = 'Pembinaan_Softskill_Kehadiran_Id';
    protected $guarded = ['Pembinaan_Softskill_Kehadiran_Id'];
    public $timestamps = true;
}
