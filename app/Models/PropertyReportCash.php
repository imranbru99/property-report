<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReportCash extends Model
{
    protected $table = 'b0419_cash';

    protected $fillable = ['currency_code', 'late_fee', 'net_amount', 'paid_amount', 'money_state', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
