<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use App\Models\Talent;

class ProjectTalent extends Model
{
    use HasFactory;

    protected $table = 'project_talent';

    protected $fillable = [
        'project_id', 'talent_id', 'start_date', 'end_date', 'fee', 'deliverables', 'status', 'contract_pdf_path'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'fee' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function talent()
    {
        return $this->belongsTo(Talent::class);
    }
}
