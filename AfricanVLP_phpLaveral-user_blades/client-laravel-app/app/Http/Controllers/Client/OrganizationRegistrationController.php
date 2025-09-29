<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\OrganizationRegistrationService;
use App\Http\Requests\OrganizationRegistrationRequest;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class OrganizationRegistrationController extends Controller
{
    public function __construct(
        private OrganizationRegistrationService $registrationService
    ) {}

    /**
     * Show the organization registration form (single page)
     */
    public function showRegistrationForm(): View
    {
        $data = [
            'countries' => $this->registrationService->getCountries(),
            'organizationCategories' => $this->registrationService->getOrganizationCategories(),
            'engagementAreas' => $this->registrationService->getEngagementAreas(),
            'languages' => User::LANGUAGES,
        ];

        return view('client.registration.organization.register', $data);
    }

    /**
     * Handle organization registration form submission
     */
    public function register(OrganizationRegistrationRequest $request)
    {
        try {
            // Handle AJAX request
            if ($request->expectsJson()) {
                $result = $this->registrationService->registerOrganization($request);
                
                if ($result['success']) {
                    return response()->json([
                        'success' => true,
                        'message' => $result['message'],
                        'redirect_url' => $result['redirect_url']
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => $result['message'],
                        'errors' => $result['error'] ?? null
                    ], 422);
                }
            }

            // Handle regular form submission
            $result = $this->registrationService->registerOrganization($request);
            
            if ($result['success']) {
                return redirect()->route('registration.organization.success')
                    ->with('success', $result['message'])
                    ->with('organization', $result['organization']);
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $result['message']);
            }

        } catch (\Exception $e) {
            Log::error('Organization registration controller error: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration failed. Please try again.'
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }
    }

    /**
     * Show registration success page
     */
    public function success(): View
    {
        return view('client.registration.organization.success');
    }

    /**
     * Get cities by country (AJAX endpoint)
     */
    public function getCities(Request $request): JsonResponse
    {
        try {
            $countryId = $request->input('country_id');
            if (!$countryId) {
                return response()->json(['error' => 'Country ID is required'], 400);
            }

            $cities = $this->registrationService->getCitiesByCountry($countryId);
            
            return response()->json($cities);
        } catch (\Exception $e) {
            Log::error('Failed to fetch cities for organization registration', [
                'country_id' => $request->input('country_id'),
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['error' => 'Failed to load cities'], 500);
        }
    }

    /**
     * Check if organization name is available (AJAX endpoint)
     */
    public function checkOrganizationName(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $name = trim($request->name);
        $available = $this->registrationService->isOrganizationNameAvailable($name);

        return response()->json([
            'available' => $available,
            'message' => $available 
                ? 'Organization name is available' 
                : 'An organization with this name already exists'
        ]);
    }

    /**
     * Check if organization email is available (AJAX endpoint)
     */
    public function checkOrganizationEmail(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = strtolower(trim($request->email));
        $available = $this->registrationService->isOrganizationEmailAvailable($email);

        return response()->json([
            'available' => $available,
            'message' => $available 
                ? 'Email is available' 
                : 'This email is already registered'
        ]);
    }

    /**
     * Clear registration session data
     */
    public function clearSession(): JsonResponse
    {
        try {
            $this->registrationService->clearRegistrationData();
            
            return response()->json([
                'success' => true,
                'message' => 'Session data cleared'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear session'
            ], 500);
        }
    }
}