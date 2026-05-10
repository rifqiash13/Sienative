<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrmActivity extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'crm_lead_id', 'type', 'description', 'activity_date', 'is_reminder', 'reminder_date', 'is_completed'
    ];

    protected $casts = [
        'is_reminder' => 'boolean',
        'is_completed' => 'boolean',
        'activity_date' => 'date',
        'reminder_date' => 'date',
    ];

    public function lead()
    {
        return $this->belongsTo(CrmLead::class, 'crm_lead_id');
    }
}
