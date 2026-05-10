<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'client_name',
        'description',
        'image_path',
        'project_url',
        'category',
        'is_active',
        'sort_order',
        'uuid',
        'revenue',
        'deadline_date'
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'revenue' => 'decimal:2',
            'deadline_date' => 'date',
        ];
    }

    public function talents()
    {
        return $this->belongsToMany(Talent::class, 'project_talent')
                    ->withPivot('id', 'start_date', 'end_date', 'fee', 'deliverables', 'status')
                    ->withTimestamps();
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('order');
    }

    public function getMarginAttribute()
    {
        $cost = $this->talents->sum('pivot.fee');
        $revenue = $this->revenue ?? 0;
        
        if ($revenue == 0) return 0;
        return round((($revenue - $cost) / $revenue) * 100, 1);
    }


    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
