@extends('layouts.app')

@section('title', 'Edit Opportunity')
@section('page_title', 'Edit Opportunity')

@section('content')
<div class="max-w-4xl mx-auto">
  <!-- Header -->
  <div class="mb-8">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Edit Opportunity</h1>
        <p class="mt-2 text-sm text-gray-600">Update the details for "{{ $opportunity->title }}"</p>
      </div>
      <div class="flex items-center space-x-3">
        <a href="{{ route('admin.opportunities.ui.show', $opportunity) }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
          View
        </a>
        <a href="{{ route('admin.opportunities.ui.index') }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
          </svg>
          Back to List
        </a>
      </div>
    </div>
  </div>

  <!-- Error Messages -->
  @if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 rounded-md p-4">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
          <div class="mt-2 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </div>
  @endif

  <!-- Success Message -->
  @if (session('status'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-md p-4">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
        </div>
        <div class="ml-3">
          <p class="text-sm font-medium text-green-800">{{ session('status') }}</p>
        </div>
      </div>
    </div>
  @endif

  <!-- Form -->
  <div class="bg-white shadow-sm rounded-lg border border-gray-200">
    <form method="post" action="{{ route('admin.opportunities.ui.update', $opportunity) }}" class="space-y-6 p-6">
      @csrf
      @method('PUT')
      
      <!-- Basic Information Section -->
      <div class="border-b border-gray-200 pb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Title -->
          <div class="md:col-span-2">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
              Title <span class="text-red-500">*</span>
            </label>
            <input type="text" 
                   id="title"
                   name="title" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('title') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('title', $opportunity->title) }}" 
                   placeholder="Enter opportunity title"
                   required>
            @error('title')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Type -->
          <div>
            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
              Type <span class="text-red-500">*</span>
            </label>
            <select id="type" 
                    name="type" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('type') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                    required>
              <option value="">Select type</option>
              @foreach(['volunteer','internship','job','fellowship','scholarship','grant','competition'] as $t)
                <option value="{{ $t }}" @selected(old('type', $opportunity->type)==$t)>
                  {{ ucfirst($t) }}
                </option>
              @endforeach
            </select>
            @error('type')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select id="status" 
                    name="status" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('status') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
              @foreach(['draft','active','paused','closed','archived'] as $s)
                <option value="{{ $s }}" @selected(old('status', $opportunity->status)==$s)>
                  {{ ucfirst($s) }}
                </option>
              @endforeach
            </select>
            @error('status')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Organization -->
          <div>
            <label for="organization_id" class="block text-sm font-medium text-gray-700 mb-2">
              Organization <span class="text-red-500">*</span>
            </label>
            <select id="organization_id" 
                    name="organization_id" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('organization_id') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                    required>
              <option value="">Select organization</option>
              @foreach(($organizations ?? []) as $o)
                <option value="{{ $o->id }}" @selected(old('organization_id', $opportunity->organization_id)==$o->id)>
                  {{ $o->name }}
                </option>
              @endforeach
            </select>
            @error('organization_id')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Category -->
          <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
            <select id="category_id" 
                    name="category_id" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('category_id') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
              <option value="">Select category</option>
              @foreach(($categories ?? []) as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $opportunity->category_id)==$c->id)>
                  {{ $c->name }}
                </option>
              @endforeach
            </select>
            @error('category_id')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- Details Section -->
      <div class="border-b border-gray-200 pb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Opportunity Details</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Location -->
          <div>
            <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
            <input type="text" 
                   id="location"
                   name="location" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('location') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('location', $opportunity->location) }}" 
                   placeholder="e.g., New York, NY or Remote">
            @error('location')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Duration -->
          <div>
            <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
            <input type="text" 
                   id="duration"
                   name="duration" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('duration') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('duration', $opportunity->duration) }}" 
                   placeholder="e.g., 3 months, 1 year">
            @error('duration')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Time Commitment -->
          <div>
            <label for="time_commitment" class="block text-sm font-medium text-gray-700 mb-2">Time Commitment</label>
            <input type="text" 
                   id="time_commitment"
                   name="time_commitment" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('time_commitment') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('time_commitment', $opportunity->time_commitment) }}" 
                   placeholder="e.g., Full-time, Part-time, 10 hours/week">
            @error('time_commitment')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Experience Level -->
          <div>
            <label for="experience_level" class="block text-sm font-medium text-gray-700 mb-2">Experience Level</label>
            <select id="experience_level" 
                    name="experience_level" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('experience_level') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
              <option value="">Select experience level</option>
              @foreach(['entry','intermediate','senior','executive'] as $level)
                <option value="{{ $level }}" @selected(old('experience_level', $opportunity->experience_level)==$level)>
                  {{ ucfirst($level) }} Level
                </option>
              @endforeach
            </select>
            @error('experience_level')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Start Date -->
          <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
            <input type="date" 
                   id="start_date"
                   name="start_date" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('start_date') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('start_date', optional($opportunity->start_date)->format('Y-m-d')) }}">
            @error('start_date')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- End Date -->
          <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
            <input type="date" 
                   id="end_date"
                   name="end_date" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('end_date') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('end_date', optional($opportunity->end_date)->format('Y-m-d')) }}">
            @error('end_date')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Application Deadline -->
          <div>
            <label for="application_deadline" class="block text-sm font-medium text-gray-700 mb-2">
              Application Deadline <span class="text-red-500">*</span>
            </label>
            <input type="date" 
                   id="application_deadline"
                   name="application_deadline" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('application_deadline') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('application_deadline', optional($opportunity->application_deadline)->format('Y-m-d')) }}"
                   required>
            @error('application_deadline')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Max Applicants -->
          <div>
            <label for="max_applicants" class="block text-sm font-medium text-gray-700 mb-2">Max Applicants</label>
            <input type="number" 
                   id="max_applicants"
                   name="max_applicants" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('max_applicants') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('max_applicants', $opportunity->max_applicants) }}" 
                   placeholder="Leave empty for unlimited"
                   min="1">
            @error('max_applicants')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <!-- Remote Work Checkbox -->
        <div class="mt-6">
          <div class="flex items-center">
            <input id="remote_allowed" 
                   name="remote_allowed" 
                   type="checkbox" 
                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                   value="1"
                   @checked(old('remote_allowed', $opportunity->remote_allowed))>
            <label for="remote_allowed" class="ml-2 block text-sm text-gray-900">
              Remote work allowed
            </label>
          </div>
          @error('remote_allowed')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <!-- Featured Checkbox -->
        <div class="mt-4">
          <div class="flex items-center">
            <input id="featured" 
                   name="featured" 
                   type="checkbox" 
                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                   value="1"
                   @checked(old('featured', $opportunity->featured))>
            <label for="featured" class="ml-2 block text-sm text-gray-900">
              Feature this opportunity
            </label>
          </div>
          @error('featured')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <!-- Description Section -->
      <div class="border-b border-gray-200 pb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Content</h2>
        
        <div class="space-y-6">
          <!-- Description -->
          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
              Description <span class="text-red-500">*</span>
            </label>
            <textarea id="description"
                      name="description" 
                      rows="6"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('description') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                      placeholder="Provide a detailed description of the opportunity..."
                      required>{{ old('description', $opportunity->description) }}</textarea>
            @error('description')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Requirements -->
          <div>
            <label for="requirements" class="block text-sm font-medium text-gray-700 mb-2">Requirements</label>
            <textarea id="requirements"
                      name="requirements" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('requirements') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                      placeholder="List the requirements for this opportunity...">{{ old('requirements', $opportunity->requirements) }}</textarea>
            @error('requirements')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Responsibilities -->
          <div>
            <label for="responsibilities" class="block text-sm font-medium text-gray-700 mb-2">Responsibilities</label>
            <textarea id="responsibilities"
                      name="responsibilities" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('responsibilities') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                      placeholder="Describe the key responsibilities...">{{ old('responsibilities', $opportunity->responsibilities) }}</textarea>
            @error('responsibilities')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Benefits -->
          <div>
            <label for="benefits" class="block text-sm font-medium text-gray-700 mb-2">Benefits</label>
            <textarea id="benefits"
                      name="benefits" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('benefits') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                      placeholder="List the benefits offered...">{{ old('benefits', $opportunity->benefits) }}</textarea>
            @error('benefits')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- Contact & Additional Info -->
      <div class="border-b border-gray-200 pb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Contact Email -->
          <div>
            <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
            <input type="email" 
                   id="contact_email"
                   name="contact_email" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('contact_email') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('contact_email', $opportunity->contact_email) }}" 
                   placeholder="contact@organization.com">
            @error('contact_email')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Contact Phone -->
          <div>
            <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Contact Phone</label>
            <input type="tel" 
                   id="contact_phone"
                   name="contact_phone" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('contact_phone') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('contact_phone', $opportunity->contact_phone) }}" 
                   placeholder="+1 (555) 123-4567">
            @error('contact_phone')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- External URL -->
          <div class="md:col-span-2">
            <label for="external_url" class="block text-sm font-medium text-gray-700 mb-2">External URL</label>
            <input type="url" 
                   id="external_url"
                   name="external_url" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('external_url') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('external_url', $opportunity->external_url) }}" 
                   placeholder="https://example.com/apply">
            @error('external_url')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- SEO Section -->
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">SEO Settings</h2>
        
        <div class="space-y-6">
          <!-- Meta Title -->
          <div>
            <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
            <input type="text" 
                   id="meta_title"
                   name="meta_title" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('meta_title') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('meta_title', $opportunity->meta_title) }}" 
                   placeholder="SEO title for search engines"
                   maxlength="255">
            @error('meta_title')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Meta Description -->
          <div>
            <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
            <textarea id="meta_description"
                      name="meta_description" 
                      rows="3"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('meta_description') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                      placeholder="Brief description for search engine results"
                      maxlength="500">{{ old('meta_description', $opportunity->meta_description) }}</textarea>
            @error('meta_description')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Meta Keywords -->
          <div>
            <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords</label>
            <input type="text" 
                   id="meta_keywords"
                   name="meta_keywords" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('meta_keywords') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('meta_keywords', $opportunity->meta_keywords) }}" 
                   placeholder="keyword1, keyword2, keyword3"
                   maxlength="500">
            @error('meta_keywords')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Age Requirements -->
          <div>
            <label for="age_requirements" class="block text-sm font-medium text-gray-700 mb-2">Age Requirements</label>
            <input type="text" 
                   id="age_requirements"
                   name="age_requirements" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('age_requirements') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('age_requirements', $opportunity->age_requirements) }}" 
                   placeholder="e.g., 18-25 years old"
                   maxlength="255">
            @error('age_requirements')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Education Requirements -->
          <div>
            <label for="education_requirements" class="block text-sm font-medium text-gray-700 mb-2">Education Requirements</label>
            <input type="text" 
                   id="education_requirements"
                   name="education_requirements" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('education_requirements') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                   value="{{ old('education_requirements', $opportunity->education_requirements) }}" 
                   placeholder="e.g., Bachelor's degree or equivalent"
                   maxlength="255">
            @error('education_requirements')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex items-center justify-between pt-6 border-t border-gray-200">
        <div class="flex items-center text-sm text-gray-500">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          Last updated: {{ $opportunity->updated_at->format('M j, Y \a\t g:i A') }}
        </div>
        <div class="flex items-center space-x-4">
          <a href="{{ route('admin.opportunities.ui.index') }}" 
             class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
            Cancel
          </a>
          <button type="submit" 
                  class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            Update Opportunity
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection