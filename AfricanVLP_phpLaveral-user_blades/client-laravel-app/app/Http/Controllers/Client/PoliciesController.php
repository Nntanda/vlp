<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use App\Models\PolicyFile;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PoliciesController extends Controller
{
    protected $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    public function index(Request $request)
    {
        $query = Policy::with(['organization', 'files']);

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('content', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('organization', function($orgQuery) use ($searchTerm) {
                      $orgQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // Organization filter
        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        // Language filter
        if ($request->filled('language')) {
            $query->where('language', $request->language);
        }

        // Date filter
        if ($request->filled('date_from')) {
            $query->where('published_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('published_date', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->input('sort', 'latest');
        switch ($sortBy) {
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'organization':
                $query->leftJoin('organizations', 'policies.organization_id', '=', 'organizations.id')
                      ->orderBy('organizations.name', 'asc')
                      ->select('policies.*');
                break;
            case 'oldest':
                $query->orderBy('published_date', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('published_date', 'desc');
                break;
        }

        // Only show published policies
        $query->where('status', 'published');

        $perPage = $request->input('per_page', 12);
        $policies = $query->paginate($perPage);

        // Get organizations for filter dropdown
        $organizations = \App\Models\Organization::whereHas('policies', function($q) {
            $q->where('status', 'published');
        })->orderBy('name')->get();

        // Get available languages for filter
        $languages = Policy::where('status', 'published')
                          ->whereNotNull('language')
                          ->distinct()
                          ->pluck('language')
                          ->filter()
                          ->sort()
                          ->values();

        return view('client.policies.index', compact('policies', 'organizations', 'languages'));
    }

    public function download($policyId, $fileId = null)
    {
        try {
            // Find the policy by ID
            $policy = Policy::where('id', $policyId)
                           ->where('status', 'published')
                           ->firstOrFail();

            // If file ID is provided, use that specific file
            if ($fileId) {
                $file = PolicyFile::where('id', $fileId)
                                ->where('policy_id', $policyId)
                                ->firstOrFail();
            } else {
                // Otherwise get the latest file for this policy
                $file = PolicyFile::where('policy_id', $policyId)->latest()->first();
            }
            
            if ($file) {
                // Use FileUploadService for S3 files
                if (!$this->fileUploadService->fileExists($file->file_path)) {
                    Log::error('Policy file not found on S3', [
                        'policy_id' => $policyId,
                        'file_id' => $file->id,
                        'file_path' => $file->file_path
                    ]);
                    
                    return back()->with('error', 'File not found. Please contact support.');
                }

                // Generate presigned URL for secure download
                $downloadUrl = $this->fileUploadService->getPresignedUrl($file->file_path, '+1 hour');

                // Log download activity
                Log::info('Policy file downloaded', [
                    'policy_id' => $policyId,
                    'file_id' => $file->id,
                    'filename' => $file->filename,
                    'user_id' => auth()->id(),
                    'ip_address' => request()->ip()
                ]);

                // Increment download count
                $file->increment('download_count');
                $policy->increment('download_count');

                // Redirect to presigned URL for download
                return redirect($downloadUrl);
            }

            // Fallback to external URL if no file found
            if ($policy->external_url) {
                $policy->increment('download_count');
                return redirect($policy->external_url);
            }

            return back()->with('error', 'No downloadable file available for this policy.');

        } catch (\Exception $e) {
            Log::error('Policy download failed', [
                'policy_id' => $policyId,
                'file_id' => $fileId,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return back()->with('error', 'Download failed. Please try again.');
        }
    }

    public function preview($policyId, $fileId)
    {
        try {
            // Find the policy by ID
            $policy = Policy::where('id', $policyId)
                           ->where('status', 'published')
                           ->firstOrFail();

            // Find the specific file
            $file = PolicyFile::where('id', $fileId)
                            ->where('policy_id', $policyId)
                            ->firstOrFail();

            // Check if file exists on S3
            if (!$this->fileUploadService->fileExists($file->file_path)) {
                Log::error('Policy file not found for preview', [
                    'policy_id' => $policyId,
                    'file_id' => $fileId,
                    'file_path' => $file->file_path
                ]);
                
                return back()->with('error', 'File not found for preview.');
            }

            // Generate presigned URL for preview (longer expiry for viewing)
            $previewUrl = $this->fileUploadService->getPresignedUrl($file->file_path, '+4 hours');

            // Log preview activity
            Log::info('Policy file previewed', [
                'policy_id' => $policyId,
                'file_id' => $fileId,
                'filename' => $file->filename,
                'user_id' => auth()->id(),
                'ip_address' => request()->ip()
            ]);

            // Increment view count
            $policy->increment('view_count');

            // Redirect to presigned URL for preview
            return redirect($previewUrl);

        } catch (\Exception $e) {
            Log::error('Policy preview failed', [
                'policy_id' => $policyId,
                'file_id' => $fileId,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return back()->with('error', 'Preview failed. Please try again.');
        }
    }

    public function fileInfo($policyId, $fileId)
    {
        try {
            $policy = Policy::where('id', $policyId)
                           ->where('status', 'published')
                           ->firstOrFail();

            $file = PolicyFile::where('id', $fileId)
                            ->where('policy_id', $policyId)
                            ->firstOrFail();

            return response()->json([
                'success' => true,
                'file' => [
                    'filename' => $file->filename,
                    'size_human' => $this->formatFileSize($file->file_size),
                    'type' => $file->mime_type ?? 'PDF',
                    'upload_date' => $file->created_at->format('M d, Y'),
                    'download_count' => $file->download_count ?? 0,
                    'exists' => $this->fileUploadService->fileExists($file->file_path)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'File information not available'
            ], 404);
        }
    }

    /**
     * Format file size in human readable format
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}