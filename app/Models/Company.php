<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
    'company_name',
    'shareholder_number',
    'total_capital',
];

public function shareholders()
{
    return $this->hasMany(Shareholder::class);
}
}
