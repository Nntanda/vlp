<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'email',
        'phone_number',
        'website',
        'address',
        'city_id',
        'country_id',
        'organization_category_id',
        'institution_type_id',
        'logo',
        'status',
        'is_verified',
        'is_featured',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'latitude',
        'longitude',
        'established_year',
        'employee_count',
        // Survey/Volunteering fields
        'volunteers_engaged',
        'volunteers_male',
        'volunteers_female',
        'people_served_per_year',
        'average_volunteer_hours',
        'proof_of_existence',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'established_year' => 'integer',
        'employee_count' => 'integer',
        'volunteers_engaged' => 'integer',
        'volunteers_male' => 'integer',
        'volunteers_female' => 'integer',
        'people_served_per_year' => 'integer',
        'average_volunteer_hours' => 'decimal:2',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // ================================
    // RELATIONSHIPS
    // ================================

    /**
     * Get the city that the organization belongs to.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the country that the organization belongs to.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the category of the organization.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(OrganizationCategory::class, 'organization_category_id');
    }

    /**
     * Get the category of the organization (alias for consistency).
     */
    public function organizationCategory(): BelongsTo
    {
        return $this->category();
    }

    /**
     * Get the institution type.
     */
    public function institutionType(): BelongsTo
    {
        return $this->belongsTo(InstitutionType::class);
    }

    /**
     * Get the engagement areas for this organization.
     */
    public function engagementAreas(): BelongsToMany
    {
        return $this->belongsToMany(EngagementArea::class, 'organization_engagement_areas')
                    ->withTimestamps();
    }

    /**
     * Get active engagement areas for this organization.
     */
    public function activeEngagementAreas(): BelongsToMany
    {
        return $this->engagementAreas()->where('engagement_areas.is_active', true);
    }

    /**
     * Get the users that belong to this organization.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organization_users')
                    ->withPivot('role', 'status', 'joined_date')
                    ->withTimestamps();
    }

    /**
     * Get the alumni of this organization.
     */
    public function alumni(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organization_alumni')
                    ->withPivot('status', 'graduation_year')
                    ->withTimestamps();
    }

    /**
     * Get the events organized by this organization.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get the news published by this organization.
     */
    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    /**
     * Get the blogs published by this organization.
     */
    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }

    /**
     * Get the resources published by this organization.
     */
    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class);
    }

    /**
     * Get the offices of this organization.
     */
    public function offices(): HasMany
    {
        return $this->hasMany(OrganizationOffice::class);
    }

    /**
     * Get the forum threads for this organization.
     */
    public function forumThreads(): HasMany
    {
        return $this->hasMany(ForumThread::class);
    }

    /**
     * Get the organization invitations.
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(OrganizationInvitation::class);
    }

    /**
     * Get the volunteering histories for this organization.
     */
    public function volunteeringHistories(): HasMany
    {
        return $this->hasMany(VolunteeringHistory::class);
    }

    /**
     * Get the volunteering opportunities for this organization.
     */
    public function volunteeringOpportunities(): HasMany
    {
        return $this->hasMany(VolunteeringOpportunity::class);
    }

    /**
     * Get the temporary user invitations for this organization.
     */
    public function temporaryUserInvitations(): HasMany
    {
        return $this->hasMany(TmpOrganizationUser::class);
    }

    // ================================
    // STATUS CHECK METHODS
    // ================================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    public function isVerified(): bool
    {
        return $this->is_verified;
    }

    public function isFeatured(): bool
    {
        return $this->is_featured;
    }

    // ================================
    // FILE/URL METHODS
    // ================================

    /**
     * Get the organization's logo URL.
     */
    public function getLogoUrl(): string
    {
        if ($this->logo) {
            return asset('storage/logos/' . $this->logo);
        }
        return asset('images/default-organization-logo.png');
    }

    /**
     * Get the organization's logo URL attribute.
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/logos/' . $this->logo) : null;
    }

    /**
     * Get the organization's proof of existence URL.
     */
    public function getProofOfExistenceUrl(): ?string
    {
        return $this->proof_of_existence ? asset('storage/proof-documents/' . $this->proof_of_existence) : null;
    }

    /**
     * Get the organization's proof of existence URL attribute.
     */
    public function getProofOfExistenceUrlAttribute(): ?string
    {
        return $this->getProofOfExistenceUrl();
    }

    // ================================
    // SOCIAL MEDIA METHODS
    // ================================

    /**
     * Get the organization's social media links.
     */
    public function getSocialMediaLinks(): array
    {
        return array_filter([
            'facebook' => $this->facebook_url,
            'twitter' => $this->twitter_url,
            'linkedin' => $this->linkedin_url,
            'instagram' => $this->instagram_url,
        ]);
    }

    /**
     * Check if organization has social media presence.
     */
    public function hasSocialMedia(): bool
    {
        return !empty($this->getSocialMediaLinks());
    }

    // ================================
    // USER ACCESS METHODS
    // ================================

    /**
     * Check if user has access to this organization.
     */
    public function userHasAccess(int $userId): bool
    {
        return $this->users()
                    ->where('user_id', $userId)
                    ->where('status', 'active')
                    ->exists();
    }

    /**
     * Get user's role in this organization.
     */
    public function getUserRole(int $userId): ?string
    {
        $user = $this->users()
                     ->where('user_id', $userId)
                     ->first();

        return $user?->pivot->role;
    }

    // ================================
    // COUNT METHODS
    // ================================

    /**
     * Get active members count.
     */
    public function getActiveMembersCount(): int
    {
        return $this->users()
                    ->wherePivot('status', 'active')
                    ->count();
    }

    /**
     * Get total members count (including inactive).
     */
    public function getTotalMembersCount(): int
    {
        return $this->users()->count();
    }

    /**
     * Get alumni count.
     */
    public function getAlumniCount(): int
    {
        return $this->alumni()->count();
    }

    /**
     * Get upcoming events count.
     */
    public function getUpcomingEventsCount(): int
    {
        return $this->events()
                    ->where('start_date', '>', now())
                    ->where('status', 'active')
                    ->count();
    }

    /**
     * Get published news count.
     */
    public function getPublishedNewsCount(): int
    {
        return $this->news()
                    ->where('status', 'published')
                    ->count();
    }

    /**
     * Get published blogs count.
     */
    public function getPublishedBlogsCount(): int
    {
        return $this->blogs()
                    ->where('status', 'published')
                    ->count();
    }

    /**
     * Get published resources count.
     */
    public function getPublishedResourcesCount(): int
    {
        return $this->resources()
                    ->where('status', 'published')
                    ->count();
    }

    // ================================
    // LOCATION & ADDRESS METHODS
    // ================================

    /**
     * Get organization's full address.
     */
    public function getFullAddress(): string
    {
        $addressParts = array_filter([
            $this->address,
            $this->city?->name,
            $this->country?->name
        ]);
        
        return implode(', ', $addressParts);
    }

    /**
     * Check if organization has location coordinates.
     */
    public function hasLocation(): bool
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    /**
     * Get organization's coordinates as array.
     */
    public function getCoordinates(): ?array
    {
        if ($this->hasLocation()) {
            return [
                'latitude' => (float) $this->latitude,
                'longitude' => (float) $this->longitude,
            ];
        }
        
        return null;
    }

    // ================================
    // ORGANIZATION INFO METHODS
    // ================================

    /**
     * Get organization's age in years.
     */
    public function getAge(): ?int
    {
        return $this->established_year ? now()->year - $this->established_year : null;
    }

    /**
     * Get organization's age with text.
     */
    public function getAgeText(): string
    {
        $age = $this->getAge();
        if (!$age) {
            return 'Not specified';
        }
        
        return $age === 1 ? '1 year old' : "{$age} years old";
    }

    // ================================
    // VOLUNTEER & SURVEY METHODS
    // ================================

    /**
     * Get total volunteer count (male + female).
     */
    public function getTotalVolunteersCount(): int
    {
        return ($this->volunteers_male ?? 0) + ($this->volunteers_female ?? 0);
    }

    /**
     * Get volunteer gender distribution percentage.
     */
    public function getVolunteerGenderDistribution(): array
    {
        $total = $this->getTotalVolunteersCount();
        
        if ($total === 0) {
            return ['male' => 0, 'female' => 0];
        }

        return [
            'male' => round((($this->volunteers_male ?? 0) / $total) * 100, 1),
            'female' => round((($this->volunteers_female ?? 0) / $total) * 100, 1),
        ];
    }

    /**
     * Get volunteer gender distribution with counts.
     */
    public function getVolunteerGenderStats(): array
    {
        return [
            'male_count' => $this->volunteers_male ?? 0,
            'female_count' => $this->volunteers_female ?? 0,
            'total_count' => $this->getTotalVolunteersCount(),
            'distribution' => $this->getVolunteerGenderDistribution(),
        ];
    }

    /**
     * Check if organization has engagement in specific area.
     */
    public function hasEngagementArea(string $areaName): bool
    {
        return $this->engagementAreas()
                    ->where('name', $areaName)
                    ->exists();
    }

    /**
     * Check if organization has complete survey data.
     */
    public function hasSurveyData(): bool
    {
        return !is_null($this->volunteers_engaged) &&
               !is_null($this->people_served_per_year) &&
               !is_null($this->average_volunteer_hours);
    }

    /**
     * Check if organization has volunteer data.
     */
    public function hasVolunteerData(): bool
    {
        return !is_null($this->volunteers_engaged) ||
               !is_null($this->volunteers_male) ||
               !is_null($this->volunteers_female);
    }

    /**
     * Get survey completion percentage.
     */
    public function getSurveyCompletionPercentage(): float
    {
        $fields = [
            'volunteers_engaged',
            'volunteers_male',
            'volunteers_female',
            'people_served_per_year',
            'average_volunteer_hours',
        ];

        $completedFields = 0;
        foreach ($fields as $field) {
            if (!is_null($this->$field)) {
                $completedFields++;
            }
        }

        return round(($completedFields / count($fields)) * 100, 1);
    }

    // ================================
    // SCOPES
    // ================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('organization_category_id', $categoryId);
    }

    public function scopeByInstitutionType($query, int $institutionTypeId)
    {
        return $query->where('institution_type_id', $institutionTypeId);
    }

    public function scopeByCountry($query, int $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    public function scopeByCity($query, int $cityId)
    {
        return $query->where('city_id', $cityId);
    }

    public function scopeWithLocation($query)
    {
        return $query->whereNotNull('latitude')
                    ->whereNotNull('longitude');
    }

    public function scopeByEngagementArea($query, int $engagementAreaId)
    {
        return $query->whereHas('engagementAreas', function($q) use ($engagementAreaId) {
            $q->where('engagement_areas.id', $engagementAreaId);
        });
    }

    public function scopeWithSurveyData($query)
    {
        return $query->whereNotNull('volunteers_engaged')
                    ->whereNotNull('people_served_per_year')
                    ->whereNotNull('average_volunteer_hours');
    }

    public function scopeWithVolunteers($query)
    {
        return $query->where(function($q) {
            $q->whereNotNull('volunteers_male')
              ->orWhereNotNull('volunteers_female')
              ->orWhereNotNull('volunteers_engaged');
        });
    }

    public function scopeEstablishedBetween($query, int $startYear, int $endYear)
    {
        return $query->whereBetween('established_year', [$startYear, $endYear]);
    }

    public function scopeByEmployeeCount($query, string $range)
    {
        switch ($range) {
            case 'small': // 1-10
                return $query->whereBetween('employee_count', [1, 10]);
            case 'medium': // 11-50
                return $query->whereBetween('employee_count', [11, 50]);
            case 'large': // 51-200
                return $query->whereBetween('employee_count', [51, 200]);
            case 'enterprise': // 200+
                return $query->where('employee_count', '>', 200);
            default:
                return $query;
        }
    }

    // ================================
    // STATISTICS & REPORTING
    // ================================

    /**
     * Get comprehensive organization statistics.
     */
    public function getStatistics(): array
    {
        return [
            // Basic stats
            'active_members' => $this->getActiveMembersCount(),
            'total_members' => $this->getTotalMembersCount(),
            'alumni' => $this->getAlumniCount(),
            
            // Content stats
            'upcoming_events' => $this->getUpcomingEventsCount(),
            'published_news' => $this->getPublishedNewsCount(),
            'published_blogs' => $this->getPublishedBlogsCount(),
            'published_resources' => $this->getPublishedResourcesCount(),
            
            // Volunteer stats
            'volunteers_engaged' => $this->volunteers_engaged ?? 0,
            'volunteers_by_gender' => $this->getVolunteerGenderStats(),
            'people_served_per_year' => $this->people_served_per_year ?? 0,
            'average_volunteer_hours' => $this->average_volunteer_hours ?? 0,
            
            // Engagement stats
            'engagement_areas_count' => $this->engagementAreas()->count(),
            'survey_completion' => $this->getSurveyCompletionPercentage(),
            
            // Organization info
            'age_years' => $this->getAge(),
            'employee_count' => $this->employee_count ?? 0,
            'has_location' => $this->hasLocation(),
            'has_social_media' => $this->hasSocialMedia(),
        ];
    }

    /**
     * Get organization summary for dashboards.
     */
    public function getSummary(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->status,
            'is_verified' => $this->is_verified,
            'is_featured' => $this->is_featured,
            'logo_url' => $this->getLogoUrl(),
            'category' => $this->category?->name,
            'location' => $this->getFullAddress(),
            'age' => $this->getAgeText(),
            'members_count' => $this->getActiveMembersCount(),
            'volunteers_count' => $this->getTotalVolunteersCount(),
            'engagement_areas_count' => $this->engagementAreas()->count(),
        ];
    }

    /**
     * Get the policies published by this organization.
     */
    public function policies(): HasMany
    {
        return $this->hasMany(Policy::class);
    }
}