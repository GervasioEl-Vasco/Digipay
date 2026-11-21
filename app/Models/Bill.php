<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'category', 'name', 'amount', 'account_number', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function getAmountFormattedAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getCategoryIconAttribute()
    {
        return match($this->category) {
            'PLN'      => 'pln',
            'BPJS'     => 'bpjs',
            'Pulsa'    => 'pulsa',
            'PDAM'     => 'pdam',
            'Internet' => 'internet',
            default    => 'default',
        };
    }
}
