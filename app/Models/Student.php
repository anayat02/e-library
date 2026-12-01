<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Student extends Authenticatable
{

    protected $hidden = [
        'Password',
        'remember_token',
    ];
    protected $connection = 'mysql_platonus';
    protected $table = 'students';

    protected $fillable = ['Login', 'Password', 'firstname', 'lastname', 'patronymic'];

    protected $primaryKey = 'StudentID';

    public function getAuthPassword()
    {
        return $this->Password;
    }
}
