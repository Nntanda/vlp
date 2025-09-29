@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6">User Details</h2>
    <div class="bg-white p-6 rounded shadow-md">
        <p><strong>Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Phone:</strong> {{ $user->phone_number ?? '—' }}</p>
        <p><strong>Country:</strong> {{ $user->country->name ?? '—' }}</p>
        <p><strong>City:</strong> {{ $user->city->name ?? '—' }}</p>
        <p><strong>Status:</strong> {{ ucfirst($user->status) }}</p>
        <p><strong>Admin:</strong> {{ $user->is_admin ? 'Yes' : 'No' }}</p>
        <p><strong>Created At:</strong> {{ $user->created_at->format('M d, Y H:i') }}</p>
        <p><strong>Updated At:</strong> {{ $user->updated_at->format('M d, Y H:i') }}</p>
        <div class="mt-6">
            <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('admin.users.index') }}" class="ml-4 text-gray-600">Back to List</a>
        </div>
    </div>
</div>
@endsection
