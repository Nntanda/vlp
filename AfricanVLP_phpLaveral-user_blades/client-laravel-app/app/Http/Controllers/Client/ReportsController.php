<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
    $query = Report::with('organization');
        // Filtering logic as in ResourceController
        // ...
        $perPage = $request->input('per_page', 15);
        $reports = $query->paginate($perPage);
        return view('client.reports.index', compact('reports'));
    }
    public function download($reportId)
    {
        $file = \App\Models\ReportFile::where('report_id', $reportId)->latest()->first();
        if (!$file) {
            abort(404);
        }
        return \Storage::disk('s3')->download($file->file_path, $file->filename);
    }
}
