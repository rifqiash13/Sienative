<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TestimonialInvitation extends Model
{
    protected $fillable = [
        'token',
        'project_id',
        'client_name',
        'client_email',
        'company_name',
        'project_title',
        'status',
        'expires_at',
        'completed_at',
        'testimonial_id',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($invitation) {
            if (empty($invitation->token)) {
                $invitation->token = Str::random(32);
            }
        });
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function testimonial()
    {
        return $this->belongsTo(Testimonial::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isPending(): bool
    {
        return $this->status === 'pending' && !$this->isExpired();
    }

    public function getPublicUrl(): string
    {
        return route('testimonial.submit', $this->token);
    }
}
