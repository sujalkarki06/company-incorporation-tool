<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shareholder extends Model
{
     protected $fillable = [
        'company_id',
        'first_name',
        'last_name',
        'nationality',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
