<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreelancerCandidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'role', 'phone', 'email', 'portfolio_url',
        'skills', 'rate_min', 'rate_max', 'notes', 'source', 'status'
    ];

    protected $casts = [
        'rate_min' => 'integer',
        'rate_max' => 'integer',
    ];

    public function isHired(): bool
    {
        return $this->status === 'hired';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
