<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan_Softskill_Sesi extends Model
{
    protected $table = 'Pembinaan_Softskill_Sesi';
    protected $primaryKey = 'Pembinaan_Softskill_Sesi_Id';
    protected $guarded = ['Pembinaan_Softskill_Sesi_Id'];
    public $timestamps = true;
}
