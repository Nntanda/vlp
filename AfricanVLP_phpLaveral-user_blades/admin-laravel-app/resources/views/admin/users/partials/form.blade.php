<div class="mb-4">
    <label for="first_name" class="block text-gray-700">First Name</label>
    <input type="text" name="first_name" id="first_name" class="form-input mt-1 block w-full" required value="{{ old('first_name', $user->first_name ?? '') }}">
    @error('first_name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
</div>
<div class="mb-4">
    <label for="last_name" class="block text-gray-700">Last Name</label>
    <input type="text" name="last_name" id="last_name" class="form-input mt-1 block w-full" required value="{{ old('last_name', $user->last_name ?? '') }}">
    @error('last_name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
</div>
<div class="mb-4">
    <label for="email" class="block text-gray-700">Email</label>
    <input type="email" name="email" id="email" class="form-input mt-1 block w-full" required value="{{ old('email', $user->email ?? '') }}">
    @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
</div>
<div class="mb-4">
    <label for="phone_number" class="block text-gray-700">Phone Number</label>
    <input type="text" name="phone_number" id="phone_number" class="form-input mt-1 block w-full" value="{{ old('phone_number', $user->phone_number ?? '') }}">
    @error('phone_number')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
</div>
<div class="mb-4">
    <label for="country_id" class="block text-gray-700">Country</label>
    <select name="country_id" id="country_id" class="form-select mt-1 block w-full">
        <option value="">Select Country</option>
        @foreach($countries as $country)
            <option value="{{ $country->id }}" {{ old('country_id', $user->country_id ?? '') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
        @endforeach
    </select>
    @error('country_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
</div>
<div class="mb-4">
    <label for="city_id" class="block text-gray-700">City</label>
    <input type="text" name="city_id" id="city_id" class="form-input mt-1 block w-full" value="{{ old('city_id', $user->city_id ?? '') }}">
    @error('city_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
</div>
<div class="mb-4">
    <label for="status" class="block text-gray-700">Status</label>
    <select name="status" id="status" class="form-select mt-1 block w-full" required>
        <option value="active" {{ old('status', $user->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ old('status', $user->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        <option value="pending" {{ old('status', $user->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="suspended" {{ old('status', $user->status ?? '') == 'suspended' ? 'selected' : '' }}>Suspended</option>
    </select>
    @error('status')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
</div>
<div class="mb-4">
    <label for="is_admin" class="inline-flex items-center">
        <input type="checkbox" name="is_admin" id="is_admin" class="form-checkbox" value="1" {{ old('is_admin', $user->is_admin ?? false) ? 'checked' : '' }}>
        <span class="ml-2">Is Admin?</span>
    </label>
</div>
