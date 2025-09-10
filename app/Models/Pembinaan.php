<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan extends Model
{
    protected $table = 'Mstr_Pembinaan';
    protected $primaryKey = 'Pembinaan_Id';
    protected $guarded = ['Pembinaan_Id'];
    public $timestamps = true;
}
