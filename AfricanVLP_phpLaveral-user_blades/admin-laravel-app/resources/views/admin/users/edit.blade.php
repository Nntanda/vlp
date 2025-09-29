@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6">Edit User</h2>
    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white p-6 rounded shadow-md">
        @csrf
        @method('PUT')
        @include('admin.users.partials.form', ['user' => $user, 'countries' => $countries])
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update User</button>
            <a href="{{ route('admin.users.index') }}" class="ml-4 text-gray-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
