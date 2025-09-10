<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $table = 'User_Role';
    protected $primaryKey = 'User_Role_Id';
    public $timestamps = false;
    protected $guarded = ['User_Role_Id'];
}
