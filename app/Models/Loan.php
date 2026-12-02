<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'book_id', 'checkout_date', 'due_date', 'return_date', 'status'])]
class Loan extends Model
{
    //
}
