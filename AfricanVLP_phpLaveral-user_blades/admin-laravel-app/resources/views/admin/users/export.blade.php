@extends('layouts.admin')

@section('title', 'Export Users')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6">Export Users</h2>
    <div class="bg-white p-6 rounded shadow-md">
        <form action="{{ route('admin.users.export.csv') }}" method="GET">
            <div class="mb-4">
                <label for="status" class="block text-gray-700">Status</label>
                <select name="status" id="status" class="form-select mt-1 block w-full">
                    <option value="">All</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="country_id" class="block text-gray-700">Country</label>
                <select name="country_id" id="country_id" class="form-select mt-1 block w-full">
                    <option value="">All</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Export CSV</button>
        </form>
    </div>
</div>
@endsection
