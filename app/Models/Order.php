<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['order_number', 'user_id', 'subtotal', 'total_amount', 'status', 'payment_status', 'shipping_address', 'notes'])]
class Order extends Model
{
    //
}