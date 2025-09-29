<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\OrganizationCategory;
use App\Models\Country;
use App\Models\Organization;
use App\Models\InstitutionType;
use App\Models\EngagementArea;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OrganizationController extends Controller
{
    /**
     * Display organization dashboard.
     */
    public function dashboard(Organization $organization)
    {
        // Check if user has access to this organization
        if (!Auth::user()->belongsToOrganization($organization->id)) {
            abort(403, 'You do not have access to this organization.');
        }

        $organization->load(['country', 'city', 'categoryOfOrganization']);

        // Get organization statistics
        $stats = [
            'total_members' => $organization->getActiveMembersCount(),
            'upcoming_events' => $organization->getUpcomingEventsCount(),
            'forum_threads' => $organization->forumThreads()->where('status', 'active')->count(),
            'volunteering_opportunities' => $organization->volunteeringOpportunities()->where('status', 'active')->count(),
        ];

        // Get recent activity
        $recentNews = $organization->news()
                                 ->where('status', 'published')
                                 ->latest('published_at')
                                 ->take(5)
                                 ->get();

        $upcomingEvents = $organization->events()
                                     ->where('status', 'active')
                                     ->where('start_date', '>', now())
                                     ->orderBy('start_date')
                                     ->take(5)
                                     ->get();

        $recentForumThreads = $organization->forumThreads()
                                         ->where('status', 'active')
                                         ->with('user')
                                         ->latest('last_post_at')
                                         ->take(5)
                                         ->get();

        return view('client.organization.dashboard', compact(
            'organization', 
            'stats', 
            'recentNews', 
            'upcomingEvents', 
            'recentForumThreads'
        ));
    }

    /**
     * Display organization members.
     */
    public function members(Organization $organization, Request $request)
    {
        // Check if user has access to this organization
        if (!Auth::user()->belongsToOrganization($organization->id)) {
            abort(403, 'You do not have access to this organization.');
        }

        $query = $organization->users()->wherePivot('status', 'active');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->filled('role')) {
            $query->wherePivot('role', $request->role);
        }

        $members = $query->withPivot('role', 'joined_date')
                        ->orderBy('organization_users.joined_date', 'desc')
                        ->paginate(20)
                        ->withQueryString();

        $roles = ['admin', 'member', 'moderator', 'viewer'];

        return view('client.organization.members', compact('organization', 'members', 'roles'));
    }

    /**
     * Display organization events.
     */
    public function events(Organization $organization, Request $request)
    {
        // Check if user has access to this organization
        if (!Auth::user()->belongsToOrganization($organization->id)) {
            abort(403, 'You do not have access to this organization.');
        }

        $query = $organization->events()->where('status', 'active');

        // Filter by upcoming/past
        if ($request->get('filter') === 'upcoming') {
            $query->where('start_date', '>', now());
        } elseif ($request->get('filter') === 'past') {
            $query->where('end_date', '<', now());
        }

        $events = $query->orderBy('start_date', 'desc')
                       ->paginate(12)
                       ->withQueryString();

        return view('client.organization.events', compact('organization', 'events'));
    }

    /**
     * Display organization news.
     */
    public function news(Organization $organization, Request $request)
    {
        // Check if user has access to this organization
        if (!Auth::user()->belongsToOrganization($organization->id)) {
            abort(403, 'You do not have access to this organization.');
        }

        $query = $organization->news()->where('status', 'published');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $news = $query->orderBy('published_at', 'desc')
                     ->paginate(10)
                     ->withQueryString();

        return view('client.organization.news', compact('organization', 'news'));
    }

    /**
     * Show organization management page (for organization admins).
     */
    public function manage(Organization $organization)
    {
        // Check if user is admin of this organization
        $userRole = $organization->users()
                                ->where('user_id', Auth::id())
                                ->first()
                                ->pivot
                                ->role ?? null;

        if ($userRole !== 'admin') {
            abort(403, 'You do not have admin access to this organization.');
        }

        $organization->load(['country', 'city', 'categoryOfOrganization', 'institutionType']);

        // Get pending invitations
        $pendingInvitations = $organization->temporaryUserInvitations()
                                         ->where('status', 'pending')
                                         ->latest('created')
                                         ->get();

        return view('client.organization.manage', compact('organization', 'pendingInvitations'));
    }

    /**
     * Update organization information.
     */
    public function update(Request $request, Organization $organization)
    {
        // Check if user is admin of this organization
        $userRole = $organization->users()
                                ->where('user_id', Auth::id())
                                ->first()
                                ->pivot
                                ->role ?? null;

        if ($userRole !== 'admin') {
            abort(403, 'You do not have admin access to this organization.');
        }

        $validator = Validator::make($request->all(), [
            'description' => 'nullable|string|max:5000',
            'email' => 'nullable|string|email|max:100',
            'phone_number' => 'nullable|string|max:20|regex:/^[\+]?[0-9\s\-\(\)]+$/',
            'website' => 'nullable|string|url|max:255',
            'address' => 'nullable|string|max:500',
            'facebook_url' => 'nullable|string|url|max:255',
            'twitter_url' => 'nullable|string|url|max:255',
            'linkedin_url' => 'nullable|string|url|max:255',
            'instagram_url' => 'nullable|string|url|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $organization->update([
            'description' => $request->description,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'website' => $request->website,
            'address' => $request->address,
            'facebook_url' => $request->facebook_url,
            'twitter_url' => $request->twitter_url,
            'linkedin_url' => $request->linkedin_url,
            'instagram_url' => $request->instagram_url,
            'modified' => now(),
        ]);

        return back()->with('success', 'Organization information updated successfully!');
    }

    /**
     * Invite a user to the organization.
     */
    public function inviteUser(Request $request, Organization $organization)
    {
        // Check if user is admin of this organization
        $userRole = $organization->users()
                                ->where('user_id', Auth::id())
                                ->first()
                                ->pivot
                                ->role ?? null;

        if ($userRole !== 'admin') {
            abort(403, 'You do not have admin access to this organization.');
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:100',
            'role' => 'required|in:admin,member,moderator,viewer',
            'message' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->with('error', 'User with this email does not exist.');
        }

        // Check if user is already a member
        if ($organization->users()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'User is already a member of this organization.');
        }

        // Check if invitation already exists
        if ($organization->temporaryUserInvitations()
                         ->where('email', $request->email)
                         ->where('status', 'pending')
                         ->exists()) {
            return back()->with('error', 'An invitation has already been sent to this email.');
        }

        // Create invitation
        $organization->temporaryUserInvitations()->create([
            'email' => $request->email,
            'role' => $request->role,
            'message' => $request->message,
            'invited_by' => Auth::id(),
            'status' => 'pending',
            'token' => \Str::random(60),
            'expires_at' => now()->addDays(7),
            'created' => now(),
            'modified' => now(),
        ]);

        // Here you would send the invitation email
        // For now, we'll just show a success message

        return back()->with('success', 'Invitation sent successfully!');
    }

    /**
     * Remove a user from the organization.
     */
    public function removeUser(Organization $organization, User $user)
    {
        // Check if user is admin of this organization
        $userRole = $organization->users()
                                ->where('user_id', Auth::id())
                                ->first()
                                ->pivot
                                ->role ?? null;

        if ($userRole !== 'admin') {
            abort(403, 'You do not have admin access to this organization.');
        }

        // Cannot remove yourself
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot remove yourself from the organization.');
        }

        // Remove user from organization
        $organization->users()->detach($user->id);

        return back()->with('success', 'User removed from organization successfully!');
    }

    /**
     * Search organizations via AJAX.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $organizations = Organization::where('status', 'active')
                                   ->where('name', 'like', "%{$query}%")
                                   ->limit(10)
                                   ->get(['id', 'name', 'description']);

        return response()->json($organizations);
    }

    /**
     * Display public organizations (for non-authenticated users).
     */
    public function publicIndex(Request $request)
    {
        // Show all organizations, including inactive ones (we'll indicate status in the view)
        $query = Organization::with(['country', 'city', 'category', 'engagementAreas']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('organization_category_id', $request->category_id);
        }

        // Country filter
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        // Institution type filter
        if ($request->filled('institution_type_id')) {
            $query->where('institution_type_id', $request->institution_type_id);
        }

        // Engagement area filter
        if ($request->filled('engagement_area_id')) {
            $query->byEngagementArea($request->engagement_area_id);
        }

        // Sorting
        switch($request->get('sort', 'name')) {
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'members':
                $query->withCount('users')->orderBy('users_count', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $organizations = $query->paginate(12)->withQueryString();

        // Get filter options with counts
        $categories = OrganizationCategory::active()->ordered()->get();
        
        // Get countries with organization counts (including inactive for transparency)
        $countries = Country::withCount('organizations')
            ->having('organizations_count', '>', 0)
            ->orderBy('name')
            ->get();
        
        $institutionTypes = InstitutionType::active()->orderBy('name')->get();
        $engagementAreas = EngagementArea::active()->orderBy('name')->get();

        return view('client.organization.public', compact(
            'organizations', 
            'categories', 
            'countries', 
            'institutionTypes', 
            'engagementAreas'
        ));
    }

    /**
     * Display public organization details.
     */
    public function publicShow(Organization $organization)
    {
        // Check if organization is active and verified for public access
        if (!$organization->isActive() || !$organization->isVerified()) {
            abort(404);
        }

        // Load relationships
        $organization->load([
            'country', 
            'city', 
            'category', 
            'institutionType', 
            'engagementAreas'
        ]);

        // Get related organizations (same category or country)
        $relatedOrganizations = Organization::active()
            ->verified()
            ->where('id', '!=', $organization->id)
            ->where(function($query) use ($organization) {
                $query->where('organization_category_id', $organization->organization_category_id)
                    ->orWhere('country_id', $organization->country_id);
            })
            ->with(['country', 'city', 'category'])
            ->take(3)
            ->get();

        return view('client.organization.public-show', compact('organization', 'relatedOrganizations'));
    }

    public function map(Request $request)
    {
        // Build query with filters for both list and map consistency
        $query = Organization::whereNotNull(['latitude', 'longitude'])
            ->with(['country', 'city', 'category']);

        // Apply search filter if provided
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply category filter if provided
        if ($request->filled('category_id')) {
            $query->where('organization_category_id', $request->category_id);
        }

        // Apply country filter if provided
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        // Get paginated organizations for the list display
        $organizations = $query->orderBy('name')
                              ->paginate(20)
                              ->withQueryString();

        // Transform current page organizations data for JavaScript map display
        $organizationsData = $organizations->map(function($org) {
            return [
                'id' => $org->id,
                'name' => $org->name,
                'description' => $org->description,
                'category' => $org->category?->name,
                'category_id' => $org->organization_category_id,
                'country' => $org->country?->name,
                'country_id' => $org->country_id,
                'city' => $org->city?->name,
                'latitude' => $org->latitude ? (float)$org->latitude : null,
                'longitude' => $org->longitude ? (float)$org->longitude : null,
                'logo_url' => $org->getLogoUrl(),
                'website' => $org->website,
                'email' => $org->email,
                'phone' => $org->phone_number,
                'address' => $org->getFullAddress(),
                'type' => $this->getOrgType($org),
                'members_count' => $org->getActiveMembersCount(),
                'established_year' => $org->established_year,
                'is_verified' => $org->is_verified,
                'is_active' => $org->isActive(),
            ];
        });
        
        $categories = OrganizationCategory::active()->ordered()->get();
        $countries = Country::orderBy('name')->get();
        
        return view('client.organization.map', compact('organizations', 'categories', 'countries', 'organizationsData'));
    }

    // Helper method for organization type classification
    private function getOrgType($organization) 
    {
        $name = strtolower($organization->name);
        if (strpos($name, 'headquarters') !== false) return 'headquarters';
        if (strpos($name, 'regional') !== false) return 'regional';  
        if (strpos($name, 'agency') !== false) return 'subagency';
        return 'partner';
    }
}