<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrmLeadTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'crm_lead_id', 'title', 'status', 'notes', 'meeting_link', 'document_path', 'order_no'
    ];

    public function lead()
    {
        return $this->belongsTo(CrmLead::class, 'crm_lead_id');
    }
}
