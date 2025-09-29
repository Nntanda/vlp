@extends('layouts.admin')

@section('title', 'Create User')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6">Create New User</h2>
    <form action="{{ route('admin.users.store') }}" method="POST" class="bg-white p-6 rounded shadow-md">
        @csrf
        <div class="mb-4">
            <label for="first_name" class="block text-gray-700">First Name</label>
            <input type="text" name="first_name" id="first_name" class="form-input mt-1 block w-full" required value="{{ old('first_name') }}">
            @error('first_name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="last_name" class="block text-gray-700">Last Name</label>
            <input type="text" name="last_name" id="last_name" class="form-input mt-1 block w-full" required value="{{ old('last_name') }}">
            @error('last_name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="email" class="block text-gray-700">Email</label>
            <input type="email" name="email" id="email" class="form-input mt-1 block w-full" required value="{{ old('email') }}">
            @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="password" class="block text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="form-input mt-1 block w-full" required>
            @error('password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="password_confirmation" class="block text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input mt-1 block w-full" required>
        </div>
        <div class="mb-4">
            <label for="phone_number" class="block text-gray-700">Phone Number</label>
            <input type="text" name="phone_number" id="phone_number" class="form-input mt-1 block w-full" value="{{ old('phone_number') }}">
            @error('phone_number')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="country_id" class="block text-gray-700">Country</label>
            <select name="country_id" id="country_id" class="form-select mt-1 block w-full">
                <option value="">Select Country</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                @endforeach
            </select>
            @error('country_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="city_id" class="block text-gray-700">City</label>
            <input type="text" name="city_id" id="city_id" class="form-input mt-1 block w-full" value="{{ old('city_id') }}">
            @error('city_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="status" class="block text-gray-700">Status</label>
            <select name="status" id="status" class="form-select mt-1 block w-full" required>
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            @error('status')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label for="is_admin" class="inline-flex items-center">
                <input type="checkbox" name="is_admin" id="is_admin" class="form-checkbox" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                <span class="ml-2">Is Admin?</span>
            </label>
        </div>
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create User</button>
            <a href="{{ route('admin.users.index') }}" class="ml-4 text-gray-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
