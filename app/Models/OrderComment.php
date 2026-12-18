<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderComment extends Model
{
    protected $table = 'sweetwater_test';

    protected $primaryKey = 'orderid';

    public $incrementing = false;

    public $timestamps = false;
}
