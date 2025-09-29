
@extends('layouts.app')
@section('title','Admin Reports')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Reports</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Organization</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
                <tr>
                    <td>{{ $report->title }}</td>
                    <td>{{ Str::limit($report->description, 80) }}</td>
                    <td>{{ $report->organization?->name ?? '—' }}</td>
                    <td>{{ $report->status }}</td>
                    <td>
                        <a href="{{ route('reports.index', $report->id) }}" class="btn btn-sm btn-primary">Upload File</a>
                        <!-- Removed Edit and Delete buttons -->
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No reports found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div>{{ $reports->links() }}</div>
</div>
@endsection
