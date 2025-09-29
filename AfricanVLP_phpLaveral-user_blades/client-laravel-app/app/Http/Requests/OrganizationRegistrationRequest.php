<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use App\Models\Organization;

class OrganizationRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Basic Organization Information
            'name' => 'required|string|max:255|unique:organizations,name',
            'description' => 'required|string|min:50|max:2000',
            'email' => 'required|email:rfc,dns|max:100|unique:organizations,email',
            'phone_number' => 'required|string|max:20|regex:/^[\+]?[0-9\s\-\(\)]+$/',
            'website' => 'nullable|url|max:255|regex:/^https?:\/\/.+/',

            // Location Information
            'address' => 'required|string|max:500',
            'city_id' => 'required|exists:cities,id',
            'country_id' => 'required|exists:countries,id',

            // Organization Classification
            'organization_category_id' => 'required|exists:organization_categories,id',
            'institution_type_id' => 'nullable|exists:institution_types,id',

            // Organization Details
            'established_year' => 'required|integer|min:1800|max:' . date('Y'),
            'employee_count' => 'nullable|integer|min:0|max:1000000',

            // Survey/Volunteering Data
            'volunteers_engaged' => 'required|integer|min:0|max:1000000',
            'volunteers_male' => 'required|integer|min:0',
            'volunteers_female' => 'required|integer|min:0',
            'people_served_per_year' => 'required|integer|min:0|max:100000000',
            'average_volunteer_hours' => 'required|numeric|min:0|max:8760', // Max hours in a year

            // Engagement Areas
            'engagement_areas' => 'required|array|min:1|max:10',
            'engagement_areas.*' => 'exists:engagement_areas,id',

            // Social Media (Optional)
            'facebook_url' => 'nullable|url|max:255|regex:/^https?:\/\/(www\.)?facebook\.com\/.*/',
            'twitter_url' => 'nullable|url|max:255|regex:/^https?:\/\/(www\.)?(twitter\.com|x\.com)\/.*/',
            'linkedin_url' => 'nullable|url|max:255|regex:/^https?:\/\/(www\.)?linkedin\.com\/.*/',
            'instagram_url' => 'nullable|url|max:255|regex:/^https?:\/\/(www\.)?instagram\.com\/.*/',

            // Location Coordinates (Optional)
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',

            // File Uploads
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'proof_of_existence' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',

            // Terms and Conditions
            'terms_accepted' => 'required|accepted',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            // Organization Basic Information
            'name.required' => 'Organization name is required.',
            'name.unique' => 'An organization with this name already exists. Please choose a different name.',
            'name.max' => 'Organization name must not exceed 255 characters.',
            
            'description.required' => 'Organization description is required.',
            'description.min' => 'Organization description must be at least 50 characters.',
            'description.max' => 'Organization description must not exceed 2000 characters.',
            
            'email.required' => 'Organization email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered. Please use a different email.',
            
            'phone_number.required' => 'Phone number is required.',
            'phone_number.regex' => 'Please enter a valid phone number.',
            
            'website.url' => 'Please enter a valid website URL.',
            'website.regex' => 'Website URL must include http:// or https://',

            // Location
            'address.required' => 'Organization address is required.',
            'address.max' => 'Address must not exceed 500 characters.',
            'city_id.required' => 'Please select a city.',
            'city_id.exists' => 'Selected city is invalid.',
            'country_id.required' => 'Please select a country.',
            'country_id.exists' => 'Selected country is invalid.',

            // Classification
            'organization_category_id.required' => 'Please select an organization category.',
            'organization_category_id.exists' => 'Selected organization category is invalid.',
            'institution_type_id.required' => 'Please select an institution type.',
            'institution_type_id.exists' => 'Selected institution type is invalid.',

            // Organization Details
            'established_year.required' => 'Year of establishment is required.',
            'established_year.min' => 'Please enter a valid year of establishment.',
            'established_year.max' => 'Year of establishment cannot be in the future.',
            'employee_count.min' => 'Employee count cannot be negative.',
            'employee_count.max' => 'Please enter a realistic employee count.',

            // Survey Data
            'volunteers_engaged.required' => 'Number of volunteers engaged is required.',
            'volunteers_engaged.min' => 'Number of volunteers cannot be negative.',
            'volunteers_engaged.max' => 'Please enter a realistic number of volunteers.',
            
            'volunteers_male.required' => 'Number of male volunteers is required.',
            'volunteers_male.min' => 'Number of male volunteers cannot be negative.',
            
            'volunteers_female.required' => 'Number of female volunteers is required.',
            'volunteers_female.min' => 'Number of female volunteers cannot be negative.',
            
            'people_served_per_year.required' => 'Number of people served per year is required.',
            'people_served_per_year.min' => 'Number of people served cannot be negative.',
            'people_served_per_year.max' => 'Please enter a realistic number of people served.',
            
            'average_volunteer_hours.required' => 'Average volunteer hours is required.',
            'average_volunteer_hours.min' => 'Average volunteer hours cannot be negative.',
            'average_volunteer_hours.max' => 'Average volunteer hours cannot exceed hours in a year.',

            // Engagement Areas
            'engagement_areas.required' => 'Please select at least one area of engagement.',
            'engagement_areas.min' => 'Please select at least one area of engagement.',
            'engagement_areas.max' => 'You can select a maximum of 10 engagement areas.',
            'engagement_areas.*.exists' => 'One or more selected engagement areas are invalid.',

            // Social Media
            'facebook_url.regex' => 'Please enter a valid Facebook URL.',
            'twitter_url.regex' => 'Please enter a valid Twitter/X URL.',
            'linkedin_url.regex' => 'Please enter a valid LinkedIn URL.',
            'instagram_url.regex' => 'Please enter a valid Instagram URL.',

            // Location Coordinates
            'latitude.between' => 'Latitude must be between -90 and 90 degrees.',
            'longitude.between' => 'Longitude must be between -180 and 180 degrees.',

            // Files
            'logo.image' => 'Logo must be an image file.',
            'logo.mimes' => 'Logo must be a JPEG, PNG, JPG, or SVG file.',
            'logo.max' => 'Logo file size must not exceed 2MB.',
            
            'proof_of_existence.required' => 'Proof of existence document is required.',
            'proof_of_existence.file' => 'Proof of existence must be a valid file.',
            'proof_of_existence.mimes' => 'Proof of existence must be a PDF, DOC, DOCX, JPG, JPEG, or PNG file.',
            'proof_of_existence.max' => 'Proof of existence file size must not exceed 5MB.',

            // Terms
            'terms_accepted.required' => 'You must accept the terms and conditions to proceed.',
            'terms_accepted.accepted' => 'You must accept the terms and conditions to proceed.',
            'privacy_policy_accepted.required' => 'You must accept the privacy policy to proceed.',
            'privacy_policy_accepted.accepted' => 'You must accept the privacy policy to proceed.',
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'organization name',
            'description' => 'organization description',
            'email' => 'organization email',
            'phone_number' => 'organization phone number',
            'website' => 'organization website',
            'address' => 'organization address',
            'city_id' => 'city',
            'country_id' => 'country',
            'organization_category_id' => 'organization category',
            'institution_type_id' => 'institution type',
            'established_year' => 'year of establishment',
            'employee_count' => 'number of employees',
            'volunteers_engaged' => 'volunteers engaged',
            'volunteers_male' => 'male volunteers',
            'volunteers_female' => 'female volunteers',
            'people_served_per_year' => 'people served per year',
            'average_volunteer_hours' => 'average volunteer hours',
            'engagement_areas' => 'engagement areas',
            'admin_first_name' => 'admin first name',
            'admin_last_name' => 'admin last name',
            'admin_email' => 'admin email',
            'admin_password' => 'admin password',
            'admin_password_confirmation' => 'admin password confirmation',
            'admin_phone_number' => 'admin phone number',
            'admin_preferred_language' => 'admin preferred language',
            'facebook_url' => 'Facebook URL',
            'twitter_url' => 'Twitter URL',
            'linkedin_url' => 'LinkedIn URL',
            'instagram_url' => 'Instagram URL',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
            'logo' => 'organization logo',
            'proof_of_existence' => 'proof of existence',
            'terms_accepted' => 'terms and conditions',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate that volunteer gender breakdown doesn't exceed total volunteers
            $volunteersEngaged = (int) $this->volunteers_engaged;
            $volunteersMale = (int) $this->volunteers_male;
            $volunteersFemale = (int) $this->volunteers_female;
            $totalByGender = $volunteersMale + $volunteersFemale;
            
            if ($totalByGender > $volunteersEngaged) {
                $validator->errors()->add('volunteers_male', 
                    "Total volunteers by gender ({$totalByGender}) cannot exceed total volunteers engaged ({$volunteersEngaged})."
                );
            }

            // Validate that country and city match
            if ($this->country_id && $this->city_id) {
                $city = \App\Models\City::find($this->city_id);
                if ($city && $city->country_id != $this->country_id) {
                    $validator->errors()->add('city_id', 'Selected city does not belong to the selected country.');
                }
            }

            // Validate admin password strength beyond basic requirements
            if ($this->admin_password) {
                // Check for common passwords
                $commonPasswords = [
                    'password', '12345678', 'qwerty123', 'abc123456', 
                    'password123', '123456789', 'welcome123', 'admin123',
                    'organization123'
                ];
                
                if (in_array(strtolower($this->admin_password), $commonPasswords)) {
                    $validator->errors()->add('admin_password', 'This password is too common. Please choose a more secure password.');
                }

                // Check if password contains organization or admin name
                if ($this->name && stripos($this->admin_password, $this->name) !== false) {
                    $validator->errors()->add('admin_password', 'Password should not contain the organization name.');
                }
                
                if ($this->admin_first_name && stripos($this->admin_password, $this->admin_first_name) !== false) {
                    $validator->errors()->add('admin_password', 'Password should not contain the admin first name.');
                }

                if ($this->admin_email && stripos($this->admin_password, explode('@', $this->admin_email)[0]) !== false) {
                    $validator->errors()->add('admin_password', 'Password should not contain parts of the admin email address.');
                }
            }

            // Validate organization age for credibility
            if ($this->established_year) {
                $organizationAge = date('Y') - $this->established_year;
                if ($organizationAge > 200) {
                    $validator->errors()->add('established_year', 'Please verify the year of establishment.');
                }
            }

            // Validate realistic volunteer numbers
            if ($this->volunteers_engaged && $this->employee_count) {
                $volunteerToEmployeeRatio = $this->volunteers_engaged / max($this->employee_count, 1);
                if ($volunteerToEmployeeRatio > 100) {
                    $validator->errors()->add('volunteers_engaged', 
                        'The volunteer to employee ratio seems unusually high. Please verify the numbers.'
                    );
                }
            }

            // Validate people served is realistic compared to volunteers
            if ($this->volunteers_engaged && $this->people_served_per_year) {
                $peoplePerVolunteer = $this->people_served_per_year / max($this->volunteers_engaged, 1);
                if ($peoplePerVolunteer > 10000) {
                    $validator->errors()->add('people_served_per_year', 
                        'The number of people served per volunteer seems unusually high. Please verify.'
                    );
                }
            }

            // Validate average volunteer hours is realistic
            if ($this->average_volunteer_hours) {
                if ($this->average_volunteer_hours > 40) { // More than 40 hours per week on average
                    $validator->errors()->add('average_volunteer_hours', 
                        'Average volunteer hours per week seems unusually high. Please verify.'
                    );
                }
            }

            // Validate that engagement areas are not duplicated
            if ($this->engagement_areas && is_array($this->engagement_areas)) {
                $uniqueAreas = array_unique($this->engagement_areas);
                if (count($uniqueAreas) !== count($this->engagement_areas)) {
                    $validator->errors()->add('engagement_areas', 'Duplicate engagement areas are not allowed.');
                }
            }

            // Validate social media URLs are properly formatted
            $socialMediaFields = ['facebook_url', 'twitter_url', 'linkedin_url', 'instagram_url'];
            foreach ($socialMediaFields as $field) {
                if ($this->$field) {
                    // Check if URL is reachable (basic format check already done by regex)
                    $parsedUrl = parse_url($this->$field);
                    if (!$parsedUrl || !isset($parsedUrl['host'])) {
                        $validator->errors()->add($field, 'Please enter a valid ' . str_replace('_url', '', $field) . ' URL.');
                    }
                }
            }
        });
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            // Normalize email addresses
            'email' => strtolower(trim($this->email ?? '')),
            'admin_email' => strtolower(trim($this->admin_email ?? '')),
            
            // Normalize names
            'name' => trim($this->name ?? ''),
            'admin_first_name' => ucfirst(strtolower(trim($this->admin_first_name ?? ''))),
            'admin_last_name' => ucfirst(strtolower(trim($this->admin_last_name ?? ''))),
            
            // Normalize phone numbers
            'phone_number' => $this->phone_number ? preg_replace('/\s+/', ' ', trim($this->phone_number)) : null,
            'admin_phone_number' => $this->admin_phone_number ? preg_replace('/\s+/', ' ', trim($this->admin_phone_number)) : null,
            
            // Normalize URLs
            'website' => $this->website ? $this->normalizeUrl($this->website) : null,
            'facebook_url' => $this->facebook_url ? $this->normalizeUrl($this->facebook_url) : null,
            'twitter_url' => $this->twitter_url ? $this->normalizeUrl($this->twitter_url) : null,
            'linkedin_url' => $this->linkedin_url ? $this->normalizeUrl($this->linkedin_url) : null,
            'instagram_url' => $this->instagram_url ? $this->normalizeUrl($this->instagram_url) : null,
            
            // Ensure numeric fields are properly typed
            'established_year' => $this->established_year ? (int) $this->established_year : null,
            'employee_count' => $this->employee_count ? (int) $this->employee_count : null,
            'volunteers_engaged' => $this->volunteers_engaged ? (int) $this->volunteers_engaged : 0,
            'volunteers_male' => $this->volunteers_male ? (int) $this->volunteers_male : 0,
            'volunteers_female' => $this->volunteers_female ? (int) $this->volunteers_female : 0,
            'people_served_per_year' => $this->people_served_per_year ? (int) $this->people_served_per_year : 0,
            'average_volunteer_hours' => $this->average_volunteer_hours ? (float) $this->average_volunteer_hours : 0,
            
            // Normalize coordinates
            'latitude' => $this->latitude ? (float) $this->latitude : null,
            'longitude' => $this->longitude ? (float) $this->longitude : null,
            
            // Clean description
            'description' => trim($this->description ?? ''),
            'address' => trim($this->address ?? ''),
        ]);
    }

    /**
     * Normalize URL format
     */
    private function normalizeUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $url = trim($url);
        
        // Add protocol if missing
        if (!preg_match('/^https?:\/\//', $url)) {
            $url = 'https://' . $url;
        }
        
        return $url;
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if ($this->expectsJson()) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'The provided data is invalid.',
                    'errors' => $validator->errors(),
                    'error_count' => $validator->errors()->count()
                ], 422)
            );
        }

        parent::failedValidation($validator);
    }

    /**
     * Get validation rules for specific step (for multi-step validation)
     */
    public function getStepRules(string $step): array
    {
        $allRules = $this->rules();
        
        switch ($step) {
            case 'basic-info':
                return [
                    'name' => $allRules['name'],
                    'description' => $allRules['description'],
                    'email' => $allRules['email'],
                    'phone_number' => $allRules['phone_number'],
                    'website' => $allRules['website'],
                ];
                
            case 'organization-details':
                return [
                    'address' => $allRules['address'],
                    'city_id' => $allRules['city_id'],
                    'country_id' => $allRules['country_id'],
                    'organization_category_id' => $allRules['organization_category_id'],
                    'institution_type_id' => $allRules['institution_type_id'],
                    'established_year' => $allRules['established_year'],
                    'employee_count' => $allRules['employee_count'],
                    'logo' => $allRules['logo'],
                    'facebook_url' => $allRules['facebook_url'],
                    'twitter_url' => $allRules['twitter_url'],
                    'linkedin_url' => $allRules['linkedin_url'],
                    'instagram_url' => $allRules['instagram_url'],
                    'latitude' => $allRules['latitude'],
                    'longitude' => $allRules['longitude'],
                ];
                
            case 'survey-data':
                return [
                    'volunteers_engaged' => $allRules['volunteers_engaged'],
                    'volunteers_male' => $allRules['volunteers_male'],
                    'volunteers_female' => $allRules['volunteers_female'],
                    'people_served_per_year' => $allRules['people_served_per_year'],
                    'average_volunteer_hours' => $allRules['average_volunteer_hours'],
                    'engagement_areas' => $allRules['engagement_areas'],
                    'engagement_areas.*' => $allRules['engagement_areas.*'],
                    'proof_of_existence' => $allRules['proof_of_existence'],
                ];
                
            case 'admin-user':
                return [
                    'admin_first_name' => $allRules['admin_first_name'],
                    'admin_last_name' => $allRules['admin_last_name'],
                    'admin_email' => $allRules['admin_email'],
                    'admin_password' => $allRules['admin_password'],
                    'admin_password_confirmation' => $allRules['admin_password_confirmation'],
                    'admin_phone_number' => $allRules['admin_phone_number'],
                    'admin_preferred_language' => $allRules['admin_preferred_language'],
                    'terms_accepted' => $allRules['terms_accepted'],
                    'privacy_policy_accepted' => $allRules['privacy_policy_accepted'],
                ];
                
            default:
                return $allRules;
        }
    }

    /**
     * Get validation messages for specific step
     */
    public function getStepMessages(string $step): array
    {
        $allMessages = $this->messages();
        $stepRules = $this->getStepRules($step);
        
        return array_intersect_key($allMessages, $stepRules);
    }

    /**
     * Validate specific step
     */
    public function validateStep(string $step): void
    {
        $this->validate($this->getStepRules($step), $this->getStepMessages($step));
    }

    /**
     * Check if request contains all required data for completion
     */
    public function isComplete(): bool
    {
        $requiredFields = [
            'name', 'description', 'email', 'phone_number', 'address',
            'city_id', 'country_id', 'organization_category_id', 'institution_type_id',
            'established_year', 'volunteers_engaged', 'volunteers_male', 'volunteers_female',
            'people_served_per_year', 'average_volunteer_hours', 'engagement_areas',
            'admin_first_name', 'admin_last_name', 'admin_email', 'admin_password',
            'terms_accepted', 'privacy_policy_accepted'
        ];

        foreach ($requiredFields as $field) {
            if (!$this->has($field) || !$this->filled($field)) {
                return false;
            }
        }

        // Check file uploads
        if (!$this->hasFile('proof_of_existence')) {
            return false;
        }

        return true;
    }

    /**
     * Get completion percentage
     */
    public function getCompletionPercentage(): float
    {
        $allFields = array_keys($this->rules());
        $filledFields = 0;

        foreach ($allFields as $field) {
            if ($field === 'engagement_areas.*') {
                continue; // Skip array validation rules
            }
            
            if ($this->has($field) && $this->filled($field)) {
                $filledFields++;
            }
        }

        // Check file uploads separately
        if ($this->hasFile('logo')) {
            $filledFields++;
        }
        if ($this->hasFile('proof_of_existence')) {
            $filledFields++;
        }

        $totalFields = count($allFields) + 1; // +1 for required file upload
        
        return round(($filledFields / $totalFields) * 100, 2);
    }

    /**
     * Get missing required fields
     */
    public function getMissingFields(): array
    {
        $requiredFields = [
            'name' => 'Organization Name',
            'description' => 'Organization Description',
            'email' => 'Organization Email',
            'phone_number' => 'Phone Number',
            'address' => 'Address',
            'city_id' => 'City',
            'country_id' => 'Country',
            'organization_category_id' => 'Organization Category',
            'institution_type_id' => 'Institution Type',
            'established_year' => 'Year of Establishment',
            'volunteers_engaged' => 'Volunteers Engaged',
            'volunteers_male' => 'Male Volunteers',
            'volunteers_female' => 'Female Volunteers',
            'people_served_per_year' => 'People Served Per Year',
            'average_volunteer_hours' => 'Average Volunteer Hours',
            'engagement_areas' => 'Engagement Areas',
            'admin_first_name' => 'Admin First Name',
            'admin_last_name' => 'Admin Last Name',
            'admin_email' => 'Admin Email',
            'admin_password' => 'Admin Password',
            'terms_accepted' => 'Terms and Conditions',
            'privacy_policy_accepted' => 'Privacy Policy'
        ];

        $missing = [];

        foreach ($requiredFields as $field => $label) {
            if (!$this->has($field) || !$this->filled($field)) {
                $missing[$field] = $label;
            }
        }

        if (!$this->hasFile('proof_of_existence')) {
            $missing['proof_of_existence'] = 'Proof of Existence Document';
        }

        return $missing;
    }
}