<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProjectTalent; // Added this import for the relationship

class Talent extends Model
{
    /** @use HasFactory<\Database\Factories\TalentFactory> */
    use HasFactory;

    protected $table = 'talents';

    protected $fillable = [
        'name', 'role', 'portfolio_url', 'phone', 'rate', 'rating', 'notes', 'is_available'
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'rate' => 'decimal:2',
    ];

    public function assignments()
    {
        return $this->hasMany(ProjectTalent::class);
    }
}
