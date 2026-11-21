<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'type', 'amount', 'description',
        'target_user_id', 'reference_number', 'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function getAmountFormattedAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'topup'        => 'topup',
            'transfer_in'  => 'transfer_in',
            'transfer_out' => 'transfer_out',
            'payment'      => 'payment',
            default        => 'default',
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'topup'        => 'Top Up',
            'transfer_in'  => 'Terima Transfer',
            'transfer_out' => 'Kirim Transfer',
            'payment'      => 'Bayar Tagihan',
            default        => 'Transaksi',
        };
    }

    public static function generateRef(): string
    {
        return 'TXN' . strtoupper(uniqid()) . rand(100, 999);
    }
}
