<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Policy extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'content',
        'organization_id',
        'status',
        'featured',
        'download_count',
        'view_count',
        'tags',
        'author',
        'published_date',
        'language',
        'access_level',
        'external_url'
    ];

    protected $casts = [
        'published_date' => 'datetime',
        'featured' => 'boolean',
        'download_count' => 'integer',
        'view_count' => 'integer',
        'tags' => 'array'
    ];

    /**
     * Get the organization that owns this policy.
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the policy files associated with this policy
     */
    public function files()
    {
        return $this->hasMany(PolicyFile::class);
    }

    /**
     * Get the latest policy file
     */
    public function latestFile()
    {
        return $this->hasOne(PolicyFile::class)->latest();
    }
}
