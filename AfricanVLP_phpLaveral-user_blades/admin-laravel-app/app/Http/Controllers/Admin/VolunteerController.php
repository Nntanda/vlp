<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Country;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Services\ActivityLogService;
use App\Models\ActivityLog;

class VolunteerController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    /**
     * Display a listing of volunteers.
     */
    public function index(Request $request)
    {
        // Only get users who are not associated with any organization
        $query = User::whereDoesntHave('organizations')
            ->where('is_admin', false)
            ->with(['country', 'city']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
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

        // Sort
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        $volunteers = $query->paginate(20)->withQueryString();

        $countries = Country::orderBy('name')->get();
        $statuses = ['active', 'inactive', 'pending', 'suspended'];

        return view('admin.volunteers.index', compact('volunteers', 'countries', 'statuses'));
    }

    /**
     * Display the specified volunteer.
     */
    public function show(User $volunteer)
    {
        // Ensure the user is a volunteer (not an admin or organization user)
        if ($volunteer->is_admin || $volunteer->organizations()->exists()) {
            abort(404);
        }

        $volunteer->load(['country', 'city']);
        
        return view('admin.volunteers.show', compact('volunteer'));
    }


    /**
     * Toggle volunteer status.
     */
    public function toggleStatus(User $volunteer)
    {
        // Ensure the user is a volunteer (not an admin or organization user)
        if ($volunteer->is_admin || $volunteer->organizations()->exists()) {
            abort(404);
        }

        $newStatus = $volunteer->status === 'active' ? 'inactive' : 'active';
        
        $volunteer->update([
            'status' => $newStatus,
            'email_verified_at' => $newStatus === 'active' ? now() : $volunteer->email_verified_at,
        ]);

        // Audit log for status change
        $this->activityLogService->log(
            ActivityLog::ACTION_UPDATED,
            'Updated Volunteer status',
            $volunteer,
            ['new_status' => $newStatus, 'section' => 'volunteers']
        );

        return back()->with('success', "Volunteer status updated to {$newStatus}.");
    }

    /**
     * Export volunteers to CSV.
     */
    public function exportCsv(Request $request)
    {
        $query = User::whereDoesntHave('organizations')
            ->where('is_admin', false)
            ->with(['country', 'city']);

        // Apply filters if any
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        $volunteers = $query->get();

        $fileName = 'volunteers_' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        // Audit log for export
        $this->activityLogService->logExport('Volunteers', [
            'filters' => $request->only(['search','status','country_id']),
            'record_count' => $volunteers->count(),
        ]);

        $callback = function() use ($volunteers) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Phone', 'Status', 'Country', 'City', 
                'Date of Birth', 'Gender', 'Created At', 'Last Login'
            ]);
            
            // Add data rows
            foreach ($volunteers as $volunteer) {
                fputcsv($file, [
                    $volunteer->id,
                    $volunteer->full_name,
                    $volunteer->email,
                    $volunteer->phone_number,
                    ucfirst($volunteer->status),
                    $volunteer->country ? $volunteer->country->name : '',
                    $volunteer->city ? $volunteer->city->name : '',
                    $volunteer->date_of_birth ? $volunteer->date_of_birth->format('Y-m-d') : '',
                    $volunteer->gender ? ucfirst($volunteer->gender) : '',
                    $volunteer->created_at->format('Y-m-d H:i:s'),
                    $volunteer->last_login_at ? $volunteer->last_login_at->format('Y-m-d H:i:s') : 'Never',
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
