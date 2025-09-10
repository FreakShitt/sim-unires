<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan_Offered extends Model
{
    protected $table = 'Pembinaan_Offered';
    protected $primaryKey = 'Pembinaan_Offered_Id';
    protected $guarded = ['Pembinaan_Offered_Id'];
    public $timestamps = true;
}
