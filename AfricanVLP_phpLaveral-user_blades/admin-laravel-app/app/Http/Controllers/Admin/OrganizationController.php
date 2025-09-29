<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use App\Models\Country;
use App\Models\City;
use App\Models\OrganizationCategory;
use App\Models\InstitutionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Services\ActivityLogService;
use App\Models\ActivityLog;

class OrganizationController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    /**
     * Display a listing of organizations.
     */
    public function index(Request $request)
    {
        // Only get users who are associated with an organization
        $query = User::whereHas('organizations')
            ->with(['country', 'city', 'organizations']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('organizations', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Country filter
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        $updateData = [
            'name' => $request->name,
            'description' => $request->description,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'website' => $request->website,
            'address' => $request->address,
            'country_id' => $request->country_id,
            'city_id' => $request->city_id,
            'category_id' => $request->category_id,
            'institution_type_id' => $request->institution_type_id,
            'status' => $request->status,
            'facebook_url' => $request->facebook_url,
            'twitter_url' => $request->twitter_url,
            'linkedin_url' => $request->linkedin_url,
            'instagram_url' => $request->instagram_url,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'established_year' => $request->established_year,
            'employee_count' => $request->employee_count,
            'modified' => now(),
        ];

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($organization->logo) {
                Storage::disk('public')->delete('logos/' . $organization->logo);
            }
            
            $logoPath = $request->file('logo')->store('logos', 'public');
            $updateData['logo'] = basename($logoPath);
        }

        $organization->update($updateData);

        // Audit log for update
        $this->activityLogService->logUpdated(
            $organization,
            $originalAttributes,
            ['section' => 'organizations']
        );

        return redirect()->route('admin.organizations.show', $organization)
                        ->with('success', 'Organization updated successfully.');
    }

    /**
     * Remove the specified organization.
     */
    public function destroy(Organization $organization)
    {
        // Delete logo if exists
        if ($organization->logo) {
            Storage::disk('public')->delete('logos/' . $organization->logo);
        }

        // Capture attributes before delete
        $attributes = $organization->getAttributes();

        $organization->delete();

        // Audit log for delete
        $this->activityLogService->logDeleted($organization, [
            'section' => 'organizations',
            'attributes' => $attributes
        ]);

        return redirect()->route('admin.organizations.index')
                        ->with('success', 'Organization deleted successfully.');
    }

    /**
     * Toggle organization status.
     */
    public function toggleStatus(Organization $organization)
    {
        $newStatus = $organization->status === 'active' ? 'inactive' : 'active';
        
        $organization->update([
            'status' => $newStatus,
            'modified' => now(),
        ]);

        // Audit log for status change
        $this->activityLogService->log(
            ActivityLog::ACTION_UPDATED,
            'Updated Organization status',
            $organization,
            ['new_status' => $newStatus, 'section' => 'organizations']
        );

        return back()->with('success', "Organization status changed to {$newStatus}.");
    }

    /**
     * Export organizations to CSV.
     */
    public function exportCsv(Request $request)
    {
        $query = Organization::with(['country', 'city', 'categoryOfOrganization', 'institutionType']);

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $organizations = $query->get();

        $filename = 'organizations_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        // Audit log for export
        $this->activityLogService->logExport('Organizations', [
            'filters' => $request->only(['search','status','country_id','category_id']),
            'record_count' => $organizations->count(),
        ]);

        $callback = function() use ($organizations) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Phone', 'Website', 'Address',
                'Country', 'City', 'Category', 'Institution Type', 'Status',
                'Established Year', 'Employee Count', 'Created', 'Modified'
            ]);

            // CSV data
            foreach ($organizations as $org) {
                fputcsv($file, [
                    $org->id,
                    $org->name,
                    $org->email,
                    $org->phone_number,
                    $org->website,
                    $org->address,
                    $org->country ? $org->country->name : '',
                    $org->city ? $org->city->name : '',
                    $org->categoryOfOrganization ? $org->categoryOfOrganization->name : '',
                    $org->institutionType ? $org->institutionType->name : '',
                    $org->status,
                    $org->established_year,
                    $org->employee_count,
                    $org->created->format('Y-m-d H:i:s'),
                    $org->modified->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Search organizations via AJAX.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $organizations = Organization::where('name', 'like', "%{$query}%")
                                   ->orWhere('email', 'like', "%{$query}%")
                                   ->limit(10)
                                   ->get(['id', 'name', 'email']);

        return response()->json($organizations);
    }
}