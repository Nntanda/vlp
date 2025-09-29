<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PoliciesController extends Controller
{
    public function index(Request $request)
    {
        $query = Policy::with('organization');
        
        // Apply filters
        if ($request->has('organization_id')) {
            $query->where('organization_id', $request->input('organization_id'));
        }

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $perPage = $request->input('per_page', 15);
        $policies = $query->paginate($perPage);
        
        // Get organizations for filter dropdown
        $organizations = \App\Models\Organization::orderBy('name')->get();
        
        return view('admin.policies.index', compact('policies', 'organizations'));
    }
    // Only allow file upload
    public function upload(Request $request)
    {
        $request->validate([
            'policy_id' => 'required|exists:policies,id',
            'file' => 'required|file',
        ]);
    $file = $request->file('file');
    $path = $file->store('policy_files', 's3');
        // Save file info to PolicyFile model
        \App\Models\PolicyFile::create([
            'policy_id' => $request->policy_id,
            'filename' => $file->getClientOriginalName(),
            'path' => $path,
        ]);
        return response()->json(['success' => true, 'message' => 'File uploaded successfully.']);
    }
}
