@extends('layouts.app')

@section('title', 'Edit Event: ' . $event->title)
@section('page_title', 'Edit Event')

@section('content')
<div class="p-4">
    <div class="max-w-7xl mx-auto">
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                <strong class="font-bold">Whoops!</strong> There were some problems with your input.<br><br>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                {{ session('error') }}
            </div>
        @endif
        
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="bg-white shadow-md rounded-lg">
        <div class="p-6">
            <form method="post" action="{{ route('admin.events.ui.update', $event) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <ul class="flex border-b border-gray-200 mb-6" id="eventTabs" role="tablist">
                    <li class="mr-2" role="presentation">
                        <button class="px-4 py-2 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600 focus:outline-none active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab">Basic Info</button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="px-4 py-2 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600 focus:outline-none" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">Event Details</button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="px-4 py-2 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600 focus:outline-none" id="media-tab" data-bs-toggle="tab" data-bs-target="#media" type="button" role="tab">Media</button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="px-4 py-2 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600 focus:outline-none" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab">SEO</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="eventTabsContent">
                    <!-- Basic Info Tab -->
                    <div class="tab-pane fade active show" id="basic" role="tabpanel">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2 lg:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                                <input type="text" name="title" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('title') border-red-500 @enderror" 
                                       value="{{ old('title', $event->title) }}" required>
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('status') border-red-500 @enderror">
                                    @foreach(['draft','scheduled','ongoing','completed','cancelled'] as $s)
                                        <option value="{{ $s }}" @selected(old('status', $event->status)==$s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-red-500">*</span></label>
                                <textarea name="description" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('description') border-red-500 @enderror" 
                                          rows="4">{{ old('description', $event->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                                <textarea name="content" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('content') border-red-500 @enderror" 
                                          rows="6">{{ old('content', $event->content) }}</textarea>
                                @error('content')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Event Details Tab -->
                    <div class="tab-pane fade" id="details" role="tabpanel">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Organization</label>
                                <select name="organization_id" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('organization_id') border-red-500 @enderror">
                                    <option value="">Select organization</option>
                                    @foreach(($organizations ?? []) as $o)
                                        <option value="{{ $o->id }}" @selected(old('organization_id', $event->organization_id)==$o->id)>{{ $o->name }}</option>
                                    @endforeach
                                </select>
                                @error('organization_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Region</label>
                                <select name="region_id" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('region_id') border-red-500 @enderror">
                                    <option value="">Select region</option>
                                    @foreach(($regions ?? []) as $r)
                                        <option value="{{ $r->id }}" @selected(old('region_id', $event->region_id)==$r->id)>{{ $r->name }}</option>
                                    @endforeach
                                </select>
                                @error('region_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <select name="country_id" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('country_id') border-red-500 @enderror">
                                    <option value="">Select country</option>
                                    @foreach(($countries ?? []) as $c)
                                        <option value="{{ $c->id }}" @selected(old('country_id', $event->country_id)==$c->id)>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                @error('country_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                <select name="city_id" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('city_id') border-red-500 @enderror">
                                    <option value="">Select city</option>
                                    @foreach(($cities ?? []) as $city)
                                        <option value="{{ $city->id }}" @selected(old('city_id', $event->city_id)==$city->id)>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                                @error('city_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Location <span class="text-red-500">*</span></label>
                                <input type="text" name="location" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('location') border-red-500 @enderror" 
                                       value="{{ old('location', $event->location) }}">
                                @error('location')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                                <input type="number" step="any" name="latitude" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('latitude') border-red-500 @enderror" 
                                       value="{{ old('latitude', $event->latitude) }}">
                                @error('latitude')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                                <input type="number" step="any" name="longitude" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('longitude') border-red-500 @enderror" 
                                       value="{{ old('longitude', $event->longitude) }}">
                                @error('longitude')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="start_date" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('start_date') border-red-500 @enderror" 
                                       value="{{ old('start_date', optional($event->start_date)->format('Y-m-d\TH:i')) }}">
                                @error('start_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="end_date" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('end_date') border-red-500 @enderror" 
                                       value="{{ old('end_date', optional($event->end_date)->format('Y-m-d\TH:i')) }}">
                                @error('end_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Registration Deadline</label>
                                <input type="datetime-local" name="registration_deadline" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('registration_deadline') border-red-500 @enderror" 
                                       value="{{ old('registration_deadline', optional($event->registration_deadline)->format('Y-m-d\TH:i')) }}">
                                @error('registration_deadline')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Max Participants</label>
                                <input type="number" name="max_participants" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('max_participants') border-red-500 @enderror" 
                                       value="{{ old('max_participants', $event->max_participants) }}" min="1">
                                @error('max_participants')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <div class="flex items-center mt-4">
                                    <input class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" type="checkbox" name="featured" value="1" 
                                           id="featuredCheck" @checked(old('featured', $event->featured))>
                                    <label class="ml-2 text-sm text-gray-700" for="featuredCheck">
                                        Featured Event
                                    </label>
                                </div>
                            </div>
                            
                            <div>
                                <div class="flex items-center mt-4">
                                    <input class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" type="checkbox" name="is_virtual" value="1" 
                                           id="virtualCheck" @checked(old('is_virtual', $event->is_virtual))>
                                    <label class="ml-2 text-sm text-gray-700" for="virtualCheck">
                                        Virtual Event
                                    </label>
                                </div>
                            </div>
                            
                            <div class="virtual-field md:col-span-2" style="display: {{ old('is_virtual', $event->is_virtual) ? 'block' : 'none' }};">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Virtual Link</label>
                                <input type="url" name="virtual_link" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('virtual_link') border-red-500 @enderror" 
                                       value="{{ old('virtual_link', $event->virtual_link) }}" placeholder="https://...">
                                @error('virtual_link')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
                                <input type="text" name="tags" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('tags') border-red-500 @enderror" 
                                       value="{{ old('tags', $event->tags) }}" placeholder="Comma separated tags">
                                @error('tags')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                                <input type="email" name="contact_email" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('contact_email') border-red-500 @enderror" 
                                       value="{{ old('contact_email', $event->contact_email) }}">
                                @error('contact_email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                                <input type="text" name="contact_phone" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('contact_phone') border-red-500 @enderror" 
                                       value="{{ old('contact_phone', $event->contact_phone) }}">
                                @error('contact_phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Website URL</label>
                                <input type="url" name="website_url" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('website_url') border-red-500 @enderror" 
                                       value="{{ old('website_url', $event->website_url) }}" placeholder="https://...">
                                @error('website_url')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Media Tab -->
                    <div class="tab-pane fade" id="media" role="tabpanel">
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Event Image</label>
                                <input type="file" name="image" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('image') border-red-500 @enderror" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif">
                                <p class="mt-1 text-sm text-gray-500">Max file size: 2MB. Allowed formats: JPEG, PNG, JPG, GIF.</p>
                                @error('image')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                
                                @if($event->image)
                                <div class="mt-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Image</label>
                                    <div>
                                        <img src="{{ $event->image }}" alt="Event image" class="rounded-md border border-gray-300 max-h-48">
                                        <div class="flex items-center mt-2">
                                            <input class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" type="checkbox" name="remove_image" value="1" id="removeImage">
                                            <label class="ml-2 text-sm text-red-600" for="removeImage">
                                                Remove current image
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- SEO Tab -->
                    <div class="tab-pane fade" id="seo" role="tabpanel">
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                                <input type="text" name="meta_title" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('meta_title') border-red-500 @enderror" 
                                       value="{{ old('meta_title', $event->meta_title) }}" maxlength="255">
                                @error('meta_title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                                <textarea name="meta_description" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('meta_description') border-red-500 @enderror" 
                                          rows="3" maxlength="500">{{ old('meta_description', $event->meta_description) }}</textarea>
                                @error('meta_description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                                <textarea name="meta_keywords" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('meta_keywords') border-red-500 @enderror" 
                                          rows="2" maxlength="500">{{ old('meta_keywords', $event->meta_keywords) }}</textarea>
                                @error('meta_keywords')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 pt-4 border-t border-gray-200 flex gap-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-1"></i>Update Event
                    </button>
                    <a href="{{ route('admin.events.ui.show', $event) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 border border-blue-600 rounded-md hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-eye mr-1"></i>View Event
                    </a>
                    <a href="{{ route('admin.events.ui.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle virtual link field based on virtual event checkbox
    const virtualCheck = document.getElementById('virtualCheck');
    const virtualField = document.querySelector('.virtual-field');
    
    function toggleVirtualField() {
        virtualField.style.display = virtualCheck.checked ? 'block' : 'none';
        if (virtualCheck.checked) {
            virtualField.querySelector('input').setAttribute('required', 'required');
        } else {
            virtualField.querySelector('input').removeAttribute('required');
        }
    }
    
    virtualCheck.addEventListener('change', toggleVirtualField);
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                if (!field.classList.contains('border-red-500')) {
                    field.classList.add('border-red-500');
                    const errorDiv = document.createElement('p');
                    errorDiv.className = 'mt-1 text-sm text-red-600';
                    errorDiv.textContent = 'This field is required.';
                    field.parentNode.appendChild(errorDiv);
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            // Switch to the first tab with errors
            const firstErrorField = form.querySelector('.border-red-500');
            if (firstErrorField) {
                const tabPane = firstErrorField.closest('.tab-pane');
                if (tabPane) {
                    const tabId = tabPane.id;
                    const tabButton = document.querySelector(`[data-bs-target="#${tabId}"]`);
                    if (tabButton) {
                        tabButton.classList.add('text-blue-600', 'border-blue-600');
                        new bootstrap.Tab(tabButton).show();
                    }
                }
            }
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.tab-content {
    padding: 1.5rem 0;
}
</style>
@endpush