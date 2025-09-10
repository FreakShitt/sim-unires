<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan_Softskill extends Model
{
    protected $table = 'Pembinaan_Softskill';
    protected $primaryKey = 'Pembinaan_Softskill_Id';
    protected $guarded = ['Pembinaan_Softskill_Id'];
    public $timestamps = true;
}
