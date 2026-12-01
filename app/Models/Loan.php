<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $table = 'library_book_loans';
    protected $primaryKey = 'id';

    protected $guarded = ['id'];
}
