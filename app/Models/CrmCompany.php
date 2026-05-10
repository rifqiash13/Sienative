<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrmCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'industry', 'email', 'phone', 'website', 'address'
    ];

    public function contacts()
    {
        return $this->hasMany(CrmContact::class);
    }
}
