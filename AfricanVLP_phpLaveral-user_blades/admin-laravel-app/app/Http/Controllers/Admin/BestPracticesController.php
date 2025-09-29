<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BestPractice;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BestPracticesController extends Controller
{
    public function index(Request $request)
    {
    $query = BestPractice::with('organization');
        // Filtering logic as in ResourceController
        // ...
        $perPage = $request->input('per_page', 15);
        $bestPractices = $query->paginate($perPage);
        return response()->json(['success' => true, 'data' => $bestPractices]);
    }
    // Only allow file upload
    public function upload(Request $request)
    {
        $request->validate([
            'best_practice_id' => 'required|exists:best_practices,id',
            'file' => 'required|file',
        ]);
    $file = $request->file('file');
    $path = $file->store('best_practice_files', 's3');
        // Save file info to BestPracticeFile model
        \App\Models\BestPracticeFile::create([
            'best_practice_id' => $request->best_practice_id,
            'filename' => $file->getClientOriginalName(),
            'path' => $path,
        ]);
        return response()->json(['success' => true, 'message' => 'File uploaded successfully.']);
    }
}
