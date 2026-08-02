<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponUserUse extends Model
{
    use HasFactory;

    protected $table = 'coupon_user_uses';

    protected $fillable = ['coupon_id', 'user_id', 'uses'];

    public $timestamps = true;
}
