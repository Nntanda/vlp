@extends('admin.layouts.app')

@section('title', 'Edit Volunteer: ' . $volunteer->full_name)

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
            <div class="flex items-center">
                <a href="{{ route('admin.volunteers.show', $volunteer) }}" class="text-blue-600 hover:text-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <h1 class="ml-3 text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    Edit Volunteer
                </h1>
            </div>
            <p class="mt-1 text-sm text-gray-500">
                Update volunteer information and settings
            </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
            <a href="{{ route('admin.volunteers.show', $volunteer) }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                View
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <form action="{{ route('admin.volunteers.update', $volunteer) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="px-4 py-5 sm:p-6">
                <div class="space-y-6">
                    <!-- Personal Information Section -->
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Personal Information</h3>
                        <p class="mt-1 text-sm text-gray-500">Basic information about the volunteer.</p>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="first_name" class="block text-sm font-medium text-gray-700">First name</label>
                            <input type="text" name="first_name" id="first_name" autocomplete="given-name"
                                   value="{{ old('first_name', $volunteer->first_name) }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @error('first_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="last_name" class="block text-sm font-medium text-gray-700">Last name</label>
                            <input type="text" name="last_name" id="last_name" autocomplete="family-name"
                                   value="{{ old('last_name', $volunteer->last_name) }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @error('last_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-4">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                            <input type="email" name="email" id="email" autocomplete="email"
                                   value="{{ old('email', $volunteer->email) }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text" name="phone_number" id="phone_number" autocomplete="tel"
                                   value="{{ old('phone_number', $volunteer->phone_number) }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @error('phone_number')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth"
                                   value="{{ old('date_of_birth', $volunteer->date_of_birth ? $volunteer->date_of_birth->format('Y-m-d') : '') }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @error('date_of_birth')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                            <select id="gender" name="gender" autocomplete="gender"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">Select gender</option>
                                <option value="male" {{ old('gender', $volunteer->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $volunteer->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $volunteer->gender) === 'other' ? 'selected' : '' }}>Other</option>
                                <option value="prefer_not_to_say" {{ old('gender', $volunteer->gender) === 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                            </select>
                            @error('gender')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-8 border-t border-gray-200 pt-8">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Location</h3>
                        <p class="mt-1 text-sm text-gray-500">Where is this volunteer located?</p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="country_id" class="block text-sm font-medium text-gray-700">Country</label>
                            <select id="country_id" name="country_id" autocomplete="country"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">Select a country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('country_id', $volunteer->country_id) == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="city_id" class="block text-sm font-medium text-gray-700">City</label>
                            <select id="city_id" name="city_id" autocomplete="city"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">Select a city</option>
                                @if($cities->isNotEmpty())
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}" {{ old('city_id', $volunteer->city_id) == $city->id ? 'selected' : '' }}>
                                            {{ $city->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('city_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-8 border-t border-gray-200 pt-8">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Account Settings</h3>
                        <p class="mt-1 text-sm text-gray-500">Manage account status and security.</p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="status" class="block text-sm font-medium text-gray-700">Account Status</label>
                            <select id="status" name="status"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="active" {{ old('status', $volunteer->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $volunteer->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="pending" {{ old('status', $volunteer->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="suspended" {{ old('status', $volunteer->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="password" class="block text-sm font-medium text-gray-700">Change Password</label>
                            <input type="password" name="password" id="password" autocomplete="new-password"
                                   placeholder="Leave blank to keep current password"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-6">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="mt-8 border-t border-gray-200 pt-8">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Additional Information</h3>
                        <p class="mt-1 text-sm text-gray-500">Optional details about the volunteer.</p>
                    </div>

                    <div class="mt-6">
                        <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                        <div class="mt-1">
                            <textarea id="bio" name="bio" rows="3" 
                                      class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full border border-gray-300 rounded-md sm:text-sm">{{ old('bio', $volunteer->bio) }}</textarea>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">A brief description of the volunteer.</p>
                        @error('bio')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                @isset($skills)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Skills</label>
                    @php($selectedSkills = old('skills', ($volunteer->skills ?? collect())->pluck('id')->toArray()))
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                        @foreach($skills as $skill)
                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="skill-{{ $skill->id }}" name="skills[]" type="checkbox" value="{{ $skill->id }}"
                                           {{ in_array($skill->id, $selectedSkills) ? 'checked' : '' }}
                                           class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="skill-{{ $skill->id }}" class="font-medium text-gray-700">{{ $skill->name }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('skills')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                @endisset

                @isset($interests)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Interests</label>
                    @php($selectedInterests = old('interests', ($volunteer->interests ?? collect())->pluck('id')->toArray()))
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                        @foreach($interests as $interest)
                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="interest-{{ $interest->id }}" name="interests[]" type="checkbox" value="{{ $interest->id }}"
                                           {{ in_array($interest->id, $selectedInterests) ? 'checked' : '' }}
                                           class="focus:ring-purple-500 h-4 w-4 text-purple-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="interest-{{ $interest->id }}" class="font-medium text-gray-700">{{ $interest->name }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('interests')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                @endisset
            </div>

            <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                <button type="button" 
                        onclick="window.location='{{ route('admin.volunteers.show', $volunteer) }}'"
                        class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancel
                </button>
                <button type="submit" 
                        class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Dynamic city loading based on selected country
    document.getElementById('country_id').addEventListener('change', function() {
        const countryId = this.value;
        const citySelect = document.getElementById('city_id');
        
        if (!countryId) {
            citySelect.innerHTML = '<option value="">Select a city</option>';
            return;
        }
        
        // Show loading state
        citySelect.disabled = true;
        citySelect.innerHTML = '<option value="">Loading cities...</option>';
        
        // Fetch cities for the selected country
        fetch(`/api/countries/${countryId}/cities`)
            .then(response => response.json())
            .then(data => {
                let options = '<option value="">Select a city</option>';
                data.forEach(city => {
                    options += `<option value="${city.id}">${city.name}</option>`;
                });
                citySelect.innerHTML = options;
                citySelect.disabled = false;
                
                // Set the previously selected city if any
                const oldCityId = '{{ old('city_id', $volunteer->city_id) }}';
                if (oldCityId) {
                    citySelect.value = oldCityId;
                }
            })
            .catch(error => {
                console.error('Error loading cities:', error);
                citySelect.innerHTML = '<option value="">Error loading cities</option>';
                citySelect.disabled = false;
            });
    });
    
    // Trigger change event on page load if country is already selected
    document.addEventListener('DOMContentLoaded', function() {
        const countrySelect = document.getElementById('country_id');
        if (countrySelect.value) {
            countrySelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
@endsection
