<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usroh_Offered_Class extends Model
{
    protected $table = 'Usroh_Offered_Class';
    protected $primaryKey = 'Usroh_Offered_Class_Id';
    protected $fillable = ['Index_Class_Id', 'Usroh_Id'];
    public $timestamps = true;
}
