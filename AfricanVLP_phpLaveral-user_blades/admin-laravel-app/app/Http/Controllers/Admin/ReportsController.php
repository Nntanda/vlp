<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
    $query = Report::with('organization');
        // Filtering logic as in ResourceController
        // ...
        $perPage = $request->input('per_page', 15);
        $reports = $query->paginate($perPage);
        return response()->json(['success' => true, 'data' => $reports]);
    }
    // Only allow file upload
    public function upload(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:reports,id',
            'file' => 'required|file',
        ]);
    $file = $request->file('file');
    $path = $file->store('report_files', 's3');
        // Save file info to ReportFile model
        \App\Models\ReportFile::create([
            'report_id' => $request->report_id,
            'filename' => $file->getClientOriginalName(),
            'path' => $path,
        ]);
        return response()->json(['success' => true, 'message' => 'File uploaded successfully.']);
    }
}
