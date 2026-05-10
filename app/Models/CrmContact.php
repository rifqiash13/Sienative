<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrmContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'crm_company_id', 'first_name', 'last_name', 'email', 'phone', 'job_title'
    ];

    public function company()
    {
        return $this->belongsTo(CrmCompany::class, 'crm_company_id');
    }

    public function leads()
    {
        return $this->hasMany(CrmLead::class);
    }
}
