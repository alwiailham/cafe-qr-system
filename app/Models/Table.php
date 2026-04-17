<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Table extends Model
{
    use HasFactory;

    protected $table = 'tables';
    
    protected $fillable = [
        'table_number', 'qr_code_url', 'qr_code_token', 'capacity', 'status'
    ];

    protected $casts = [
        'id' => 'integer',
        'capacity' => 'integer',
        'status' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($table) {
            if (empty($table->qr_code_token)) {
                $table->qr_code_token = Str::random(64);
            }
        });
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'table_id');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
    
    public function activeOrders()
    {
        return $this->orders()->whereNotIn('status', ['completed', 'cancelled']);
    }
    
    public function getStatusBadgeClass(): string
    {
        return $this->status === 'available' 
            ? 'bg-green-100 text-green-800' 
            : 'bg-red-100 text-red-800';
    }
}