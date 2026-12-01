<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'delivery_method_id',
        'payment_method_id',
        'promocode_id',
        'recipient_name',
        'recipient_email',
        'recipient_phone',
        'delivery_address',
        'comment',
        'cdek_tracking_number',
        'subtotal',
        'discount_amount',
        'delivery_cost',
        'total',
        'shipping_status',
        'payment_status',
        'consent_given',
    ];

    protected $casts = [
        'consent_given' => 'boolean',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'delivery_cost' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryMethod(): BelongsTo
    {
        return $this->belongsTo(DeliveryMethod::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function promocode(): BelongsTo
    {
        return $this->belongsTo(Promocode::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    public static $shippingStatuses = [
        'new' => 'Новый',
        'processing' => 'В обработке',
        'shipped' => 'Отправлен',
        'delivered' => 'Доставлен',
        'cancelled' => 'Отменён',
    ];

    public static $paymentStatuses = [
        'unpaid' => 'Не оплачен',
        'paid' => 'Оплачен',
        'refunded' => 'Возврат',
    ];

    public function getShippingStatusTextAttribute(): string
    {
        return self::$shippingStatuses[$this->shipping_status] ?? $this->shipping_status;
    }

    public function getPaymentStatusTextAttribute(): string
    {
        return self::$paymentStatuses[$this->payment_status] ?? $this->payment_status;
    }
}
