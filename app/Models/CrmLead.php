<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrmLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'crm_contact_id', 'project_id', 'title', 'description', 'value', 'status', 'stage', 'expected_close_date', 'pipeline_tasks'
    ];

    protected $casts = [
        'expected_close_date' => 'date',
        'pipeline_tasks' => 'array',
    ];

    public function contact()
    {
        return $this->belongsTo(CrmContact::class, 'crm_contact_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function activities()
    {
        return $this->hasMany(CrmActivity::class)->orderBy('created_at', 'desc');
    }

    public function tasks()
    {
        return $this->hasMany(CrmLeadTask::class)->orderBy('order_no', 'asc');
    }
}
