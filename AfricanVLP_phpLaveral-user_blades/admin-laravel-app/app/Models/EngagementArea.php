<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class EngagementArea extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'engagement_areas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active engagement areas.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive engagement areas.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     * Get organizations that belong to this engagement area.
     */
    public function organizations()
    {
        return $this->belongsToMany(Organization::class, 'organization_engagement_areas')
                    ->withTimestamps();
    }

    /**
     * Check if the engagement area is active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Activate the engagement area.
     */
    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     * Deactivate the engagement area.
     */
    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    /**
     * Get the engagement area's display name (same as name for now).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }

    /**
     * Get a short description (truncated if too long).
     */
    public function getShortDescriptionAttribute(): string
    {
        if (empty($this->description)) {
            return '';
        }

        return strlen($this->description) > 100 
            ? substr($this->description, 0, 100) . '...'
            : $this->description;
    }
}