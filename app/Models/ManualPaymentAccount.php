<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManualPaymentAccount extends Model
{
    protected $fillable=['bank_name','account_name','account_number','is_active'];
    protected $casts=['is_active'=>'boolean'];
}
