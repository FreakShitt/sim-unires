<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'Mstr_Dosen';
    protected $primaryKey = 'Dosen_Id';
    protected $fillable = [
        'Nama',
        'NoHp',
        'Gender',
        'Email',
        'Is_Umy',
        'Username',
        'Password',
        'Dosen_Moodle_Id'
    ];
    public $timestamps = true;
}
