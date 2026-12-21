<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total',
        'taxes',
        'delivery_fees',
        'payment_method',
        'transaction_id',
        'estimated_delivery_time',
        'status',
    ];

    protected $casts = [
        'total' => 'double',
        'taxes' => 'double',
        'delivery_fees' => 'double',
        // لو الحقل في الـ migration timestamp أو datetime
        'estimated_delivery_time' => 'datetime',
    ];

    // علاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // عناصر الطلب
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // عمليات الدفع المرتبطة بالطلب
    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}
