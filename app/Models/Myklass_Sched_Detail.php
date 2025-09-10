<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Myklass_Sched_Detail extends Model
{
    protected $table = 'Myklass_Sched_Detail';
    protected $primaryKey = 'Myklass_Sched_Detail_Id';
    protected $fillable = ['Myklass_Sched_Id', 'nim', 'TIME_IN'];
    public $timestamps = true;
}
