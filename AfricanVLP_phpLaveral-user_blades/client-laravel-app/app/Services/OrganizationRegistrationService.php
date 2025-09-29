<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\City;
use App\Models\Country;
use App\Models\OrganizationCategory;
use App\Models\InstitutionType;
use App\Models\EngagementArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Exception;

class OrganizationRegistrationService
{
    public function __construct(
        private FileUploadService $fileUploadService
    ) {}

    /**
     * Register a new organization
     *
     * @param Request $request
     * @return array
     */
    public function registerOrganization(Request $request): array
    {
        try {
            DB::beginTransaction();

            // Create the organization
            $organization = $this->createOrganization($request);

            // Handle engagement areas
            $this->handleEngagementAreas($organization, $request);

            // Handle file uploads
            $this->handleFileUploads($organization, $request);

            // Send verification email
            $this->sendVerificationEmail($organization);

            DB::commit();

            Log::info('Organization registration completed successfully', [
                'organization_id' => $organization->id,
                'organization_email' => $organization->email
            ]);

            return [
                'success' => true,
                'message' => 'Organization registration completed successfully! Please check your email for verification instructions.',
                'organization' => $organization,
                'redirect_url' => route('registration.organization.success')
            ];

        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Organization registration failed', [
                'error' => $e->getMessage(),
                'organization_name' => $request->name ?? 'unknown',
                'organization_email' => $request->email ?? 'unknown'
            ]);

            return [
                'success' => false,
                'message' => 'Registration failed. Please try again.',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Create the organization record
     */
    private function createOrganization(Request $request): Organization
    {
        // Validate required fields
        $this->validateOrganizationData($request);

        $organizationData = [
            'name' => $request->name,
            'description' => $request->description,
            'email' => strtolower(trim($request->email)),
            'phone_number' => $request->phone_number,
            'website' => $request->website,
            'address' => $request->address,
            'city_id' => $request->city_id,
            'country_id' => $request->country_id,
            'organization_category_id' => $request->organization_category_id,
            'institution_type_id' => $request->institution_type_id,
            'established_year' => $request->established_year,
            'employee_count' => $request->employee_count,
            
            // Survey fields
            'volunteers_engaged' => $request->volunteers_engaged,
            'volunteers_male' => $request->volunteers_male,
            'volunteers_female' => $request->volunteers_female,
            'people_served_per_year' => $request->people_served_per_year,
            'average_volunteer_hours' => $request->average_volunteer_hours,
            
            // Social media
            'facebook_url' => $request->facebook_url,
            'twitter_url' => $request->twitter_url,
            'linkedin_url' => $request->linkedin_url,
            'instagram_url' => $request->instagram_url,
            
            // Location
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            
            // Status
            'status' => 'pending', // Will be active after admin approval
            'is_verified' => false,
            'is_featured' => false,
            'email_verification_token' => Str::random(60),
        ];

        return Organization::create($organizationData);
    }

    /**
     * Handle engagement areas assignment
     */
    private function handleEngagementAreas(Organization $organization, Request $request): void
    {
        if ($request->has('engagement_areas') && is_array($request->engagement_areas)) {
            $engagementAreas = array_filter($request->engagement_areas);
            if (!empty($engagementAreas)) {
                // Validate that engagement areas exist
                $validAreas = EngagementArea::whereIn('id', $engagementAreas)
                    ->where('is_active', true)
                    ->pluck('id')
                    ->toArray();
                
                // Attach engagement areas
                $organization->engagementAreas()->attach($validAreas);
            }
        }
    }

    /**
     * Handle file uploads (logo and proof of existence)
     */
    private function handleFileUploads(Organization $organization, Request $request): void
    {
        try {
            // Handle logo upload
            if ($request->hasFile('logo')) {
                $logoResult = $this->fileUploadService->uploadFile($request->file('logo'), 'organization-logos', [
                    'Metadata' => [
                        'organization-id' => (string)$organization->id,
                        'type' => 'logo',
                        'uploaded-by' => 'registration'
                    ]
                ]);

                if ($logoResult['success']) {
                    $organization->update(['logo' => $logoResult['key']]);
                }
            }

            // Handle proof of existence upload
            if ($request->hasFile('proof_of_existence')) {
                $proofResult = $this->fileUploadService->uploadFile($request->file('proof_of_existence'), 'proof-documents', [
                    'Metadata' => [
                        'organization-id' => (string)$organization->id,
                        'type' => 'proof-of-existence',
                        'uploaded-by' => 'registration'
                    ]
                ]);

                if ($proofResult['success']) {
                    $organization->update(['proof_of_existence' => $proofResult['key']]);
                }
            }
        } catch (Exception $e) {
            Log::warning('File upload failed during organization registration', [
                'organization_id' => $organization->id,
                'error' => $e->getMessage()
            ]);
            // Don't fail registration if file upload fails
        }
    }

    /**
     * Send verification email to organization
     */
    private function sendVerificationEmail(Organization $organization): void
    {
        try {
            Mail::send('emails.organization.verify-email', [
                'organization' => $organization,
                'verificationUrl' => route('organization.verification.verify', [
                    'id' => $organization->id,
                    'hash' => sha1($organization->email),
                    'token' => $organization->email_verification_token
                ])
            ], function ($message) use ($organization) {
                $message->to($organization->email)
                    ->subject('Verify Your Organization Email - AU-VLP');
            });

            // Send notification to admins about new organization registration
            Mail::send('emails.organization.registration-notification', [
                'organization' => $organization,
                'adminUrl' => url('/admin/organizations/' . $organization->id)
            ], function ($message) {
                $message->to(config('mail.admin_email'))
                    ->subject('New Organization Registration - AU-VLP');
            });
        } catch (Exception $e) {
            Log::error('Failed to send organization verification email', [
                'organization_id' => $organization->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Validate organization registration data
     */
    private function validateOrganizationData(Request $request): void
    {
        $rules = [
            // Organization details
            'name' => 'required|string|max:255|unique:organizations,name',
            'description' => 'required|string|min:50',
            'email' => 'required|email|max:100|unique:organizations,email',
            'phone_number' => 'required|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'required|string',
            'city_id' => 'required|exists:cities,id',
            'country_id' => 'required|exists:countries,id',
            'organization_category_id' => 'required|exists:organization_categories,id',
            'institution_type_id' => 'nullable|exists:institution_types,id',
            'established_year' => 'required|integer|min:1800|max:' . date('Y'),
            'employee_count' => 'nullable|integer|min:0',

            // Survey fields
            'volunteers_engaged' => 'required|integer|min:0',
            'volunteers_male' => 'required|integer|min:0',
            'volunteers_female' => 'required|integer|min:0',
            'people_served_per_year' => 'required|integer|min:0',
            'average_volunteer_hours' => 'required|numeric|min:0',

            // Engagement areas
            'engagement_areas' => 'required|array|min:1',
            'engagement_areas.*' => 'exists:engagement_areas,id',

            // Files
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048', // 2MB max
            'proof_of_existence' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', // 5MB max

            // Social media (optional)
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',

            // Location (optional)
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',

            // Terms
            'terms_accepted' => 'required|accepted'
        ];

        $messages = [
            'name.required' => 'Organization name is required',
            'name.unique' => 'An organization with this name already exists',
            'description.required' => 'Organization description is required',
            'description.min' => 'Organization description must be at least 50 characters',
            'email.unique' => 'This email address is already registered',
            'established_year.max' => 'Established year cannot be in the future',
            'volunteers_engaged.required' => 'Number of volunteers engaged is required',
            'volunteers_male.required' => 'Number of male volunteers is required',
            'volunteers_female.required' => 'Number of female volunteers is required',
            'people_served_per_year.required' => 'Number of people served per year is required',
            'average_volunteer_hours.required' => 'Average volunteer hours is required',
            'engagement_areas.required' => 'Please select at least one area of engagement',
            'engagement_areas.min' => 'Please select at least one area of engagement',
            'proof_of_existence.required' => 'Proof of existence document is required',
            'logo.max' => 'Logo file size must not exceed 2MB',
            'proof_of_existence.max' => 'Proof document file size must not exceed 5MB',
            'terms_accepted.required' => 'You must accept the terms and conditions'
        ];

        $request->validate($rules, $messages);
    }

    /**
     * Check if organization name is available
     */
    public function isOrganizationNameAvailable(string $name): bool
    {
        return !Organization::where('name', trim($name))->exists();
    }

    /**
     * Check if organization email is available
     */
    public function isOrganizationEmailAvailable(string $email): bool
    {
        return !Organization::where('email', strtolower(trim($email)))->exists();
    }

    /**
     * Get countries for registration form
     */
    public function getCountries()
    {
        return Country::orderBy('name')->get(['id', 'name', 'code']);
    }

    /**
     * Get cities by country for registration form
     */
    public function getCitiesByCountry(int $countryId)
    {
        return City::where('country_id', $countryId)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * Get organization categories
     */
    public function getOrganizationCategories()
    {
        return OrganizationCategory::active()
            ->orderBy('name')
            ->get(['id', 'name', 'description']);
    }

    /**
     * Get institution types
     */
    public function getInstitutionTypes()
    {
        return InstitutionType::active()
            ->orderBy('name')
            ->get(['id', 'name', 'description']);
    }

    /**
     * Get engagement areas
     */
    public function getEngagementAreas()
    {
        return EngagementArea::active()
            ->orderBy('name')
            ->get(['id', 'name', 'description']);
    }

    /**
     * Complete organization registration process
     */
    public function completeRegistration(Organization $organization): void
    {
        $organization->update([
            'status' => 'active',
            'is_verified' => true
        ]);

        // Send welcome email
        $this->sendWelcomeEmail($organization);
    }

    /**
     * Send welcome email to organization
     */
    private function sendWelcomeEmail(Organization $organization): void
    {
        try {
            Mail::send('emails.organization.welcome', [
                'organization' => $organization
            ], function ($message) use ($organization) {
                $message->to($organization->email)
                    ->subject('Welcome to AU-VLP - Your Organization Account is Now Active!');
            });
        } catch (Exception $e) {
            Log::error('Failed to send welcome email to organization', [
                'organization_id' => $organization->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}