<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\BestPractice;
use Illuminate\Http\Request;

class BestPracticesController extends Controller
{
    public function index(Request $request)
    {
    $query = BestPractice::with('organization');
        // Filtering logic as in ResourceController
        // ...
        $perPage = $request->input('per_page', 15);
        $bestPractices = $query->paginate($perPage);
        return view('client.best_practices.index', compact('bestPractices'));
    }
    public function download($bpId)
    {
        $file = \App\Models\BestPracticeFile::where('best_practice_id', $bpId)->latest()->first();
        if (!$file) {
            abort(404);
        }
        return \Storage::disk('s3')->download($file->file_path, $file->filename);
    }
}
