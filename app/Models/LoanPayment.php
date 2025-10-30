<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanPayment extends Model
{
    //
    protected $guarded = [];

    public function expenses(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Expenses::class);
    }

    public function loan(){
        return $this->belongsTo(Loan::class);
    }
}
