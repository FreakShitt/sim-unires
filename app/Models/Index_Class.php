<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Index_Class extends Model
{
    protected $table = 'Index_Class';
    protected $primaryKey = 'Index_Class_Id';
    protected $fillable = [
        'Name_Class', 'Lantai', 'Gedung', 'Gender', 'Angkatan_Id',
    ];
    public $timestamps = true;
}
