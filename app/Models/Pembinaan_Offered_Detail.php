<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan_Offered_Detail extends Model
{
    protected $table = 'Pembinaan_Offered_Detail';
    protected $primaryKey = 'Pembinaan_Offered_Detail_Id';
    protected $guarded = ['Pembinaan_Offered_Detail_Id'];
    public $timestamps = true;
}
