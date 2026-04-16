<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code','customer_name','customer_email','customer_phone',
        'shipping_address','shipping_city','shipping_state','shipping_zip','shipping_country',
        'subtotal','shipping_cost','total','status','payment_method','payment_status','notes'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateTrackingCode(): string
    {
        do {
            $code = 'RKD-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while (self::where('tracking_code', $code)->exists());
        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'Aguardando confirmação',
            'confirmed'  => 'Confirmado',
            'processing' => 'Em preparação',
            'shipped'    => 'Enviado',
            'delivered'  => 'Entregue',
            'cancelled'  => 'Cancelado',
            default      => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => '#f59e0b',
            'confirmed'  => '#3b82f6',
            'processing' => '#8b5cf6',
            'shipped'    => '#06b6d4',
            'delivered'  => '#10b981',
            'cancelled'  => '#ef4444',
            default      => '#6b7280',
        };
    }
}
