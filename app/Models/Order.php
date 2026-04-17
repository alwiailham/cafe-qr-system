<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    
    protected $fillable = [
        'order_code', 'table_id', 'total_price', 'status', 'payment_method',
        'is_printed', 'note', 'ordered_at', 'paid_at', 'completed_at', 'cancelled_at'
    ];

    protected $casts = [
        'id' => 'integer',
        'table_id' => 'integer',
        'total_price' => 'decimal:2',
        'is_printed' => 'boolean',
        'ordered_at' => 'datetime',
        'paid_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_code)) {
                $order->order_code = static::generateOrderCode();
            }
            
            if (empty($order->ordered_at)) {
                $order->ordered_at = Carbon::now();
            }
        });
    }

    public static function generateOrderCode(): string
    {
        $date = Carbon::now()->format('Ymd');
        $random = rand(100, 999);
        
        return "ORD-{$date}-{$random}";
    }

    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }

    public function statusLogs()
    {
        return $this->hasMany(OrderStatusLog::class, 'order_id');
    }

 public function canTransitionTo(string $newStatus): bool
{
    $transitions = [
        'pending' => ['unpaid', 'paid', 'cancelled'],  // pending bisa dibatalkan
        'unpaid' => ['paid', 'cancelled'],             // unpaid bisa dibatalkan
        'paid' => ['completed', 'cancelled'],          // paid bisa dibatalkan (dengan alasan)
        'completed' => [],                              // completed tidak bisa dibatalkan
        'cancelled' => [],                              // cancelled tidak bisa diubah
    ];
    
    $validTransitions = $transitions[$this->status] ?? [];
    
    return in_array($newStatus, $validTransitions);
}
    
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'unpaid' => 'bg-orange-100 text-orange-800',
            'paid' => 'bg-green-100 text-green-800',
            'completed' => 'bg-blue-100 text-blue-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
    
    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }
}