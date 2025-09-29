@extends('layouts.app')

@section('title', 'Create Opportunity')
@section('page_title', 'Create Opportunity')

@section('content')
<div class="max-w-4xl mx-auto">
  <!-- Header -->
  <div class="mb-8">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Create New Opportunity</h1>
        <p class="mt-2 text-sm text-gray-600">Fill in the details below to create a new opportunity listing.</p>
      </div>
      <a href="{{ route('admin.opportunities.index') }}" 
         class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to List
      </a>
    </div>
  </div>

  <!-- Error Messages -->
  @if ($errors->any())
    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm">
      <strong class="font-bold">Whoops!</strong> There were some problems with your input.<br><br>
      <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if (session('error'))
    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm">
      {{ session('error') }}
    </div>
  @endif

  <!-- Success Message -->
  @if (session('success'))
    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm">
      {{ session('success') }}
    </div>
  @endif

  <!-- Form -->
  <div class="bg-white shadow-sm rounded-lg border border-gray-200">
    <form method="post" action="{{ route('admin.opportunities.ui.store') }}" class="space-y-6 p-6">
      @csrf
      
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('title') border-red-500 @enderror" 
                   value="{{ old('title') }}" 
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('type') border-red-500 @enderror"
                    required>
              <option value="">Select type</option>
              @foreach(['volunteer','internship','job','fellowship','scholarship','grant','competition'] as $t)
                <option value="{{ $t }}" @selected(old('type')==$t)>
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('status') border-red-500 @enderror">
              @foreach(['draft','active','paused','closed','archived'] as $s)
                <option value="{{ $s }}" @selected(old('status', 'draft')==$s)>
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('organization_id') border-red-500 @enderror"
                    required>
              <option value="">Select organization</option>
              @foreach(($organizations ?? []) as $o)
                <option value="{{ $o->id }}" @selected(old('organization_id')==$o->id)>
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('category_id') border-red-500 @enderror">
              <option value="">Select category</option>
              @foreach(($categories ?? []) as $c)
                <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('location') border-red-500 @enderror" 
                   value="{{ old('location') }}" 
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('duration') border-red-500 @enderror" 
                   value="{{ old('duration') }}" 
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('time_commitment') border-red-500 @enderror" 
                   value="{{ old('time_commitment') }}" 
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('experience_level') border-red-500 @enderror">
              <option value="">Select experience level</option>
              @foreach(['entry','intermediate','senior','executive'] as $level)
                <option value="{{ $level }}" @selected(old('experience_level')==$level)>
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('start_date') border-red-500 @enderror" 
                   value="{{ old('start_date') }}">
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('end_date') border-red-500 @enderror" 
                   value="{{ old('end_date') }}">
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('application_deadline') border-red-500 @enderror" 
                   value="{{ old('application_deadline') }}"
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('max_applicants') border-red-500 @enderror" 
                   value="{{ old('max_applicants') }}" 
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
                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded @error('remote_allowed') border-red-500 @enderror"
                   value="1"
                   @checked(old('remote_allowed'))>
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
                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded @error('featured') border-red-500 @enderror"
                   value="1"
                   @checked(old('featured'))>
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
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('description') border-red-500 @enderror"
                      placeholder="Provide a detailed description of the opportunity..."
                      required>{{ old('description') }}</textarea>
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
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('requirements') border-red-500 @enderror"
                      placeholder="List the requirements for this opportunity...">{{ old('requirements') }}</textarea>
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
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('responsibilities') border-red-500 @enderror"
                      placeholder="Describe the key responsibilities...">{{ old('responsibilities') }}</textarea>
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
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('benefits') border-red-500 @enderror"
                      placeholder="List the benefits offered...">{{ old('benefits') }}</textarea>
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('contact_email') border-red-500 @enderror" 
                   value="{{ old('contact_email') }}" 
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('contact_phone') border-red-500 @enderror" 
                   value="{{ old('contact_phone') }}" 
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('external_url') border-red-500 @enderror" 
                   value="{{ old('external_url') }}" 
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('meta_title') border-red-500 @enderror" 
                   value="{{ old('meta_title') }}" 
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
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('meta_description') border-red-500 @enderror"
                      placeholder="Brief description for search engine results"
                      maxlength="500">{{ old('meta_description') }}</textarea>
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
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 @error('meta_keywords') border-red-500 @enderror" 
                   value="{{ old('meta_keywords') }}" 
                   placeholder="keyword1, keyword2, keyword3"
                   maxlength="500">
            @error('meta_keywords')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
        <a href="{{ route('admin.opportunities.ui.index') }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
          Cancel
        </a>
        <button type="submit" 
                class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
          </svg>
          Create Opportunity
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
                    field.classList.remove('border-gray-300');
                    
                    // Remove existing error message if any
                    const existingError = field.parentNode.querySelector('.validation-error');
                    if (existingError) existingError.remove();
                    
                    // Add new error message
                    const errorDiv = document.createElement('p');
                    errorDiv.className = 'mt-1 text-sm text-red-600 validation-error';
                    errorDiv.textContent = 'This field is required.';
                    field.parentNode.appendChild(errorDiv);
                }
            } else {
                field.classList.remove('border-red-500');
                field.classList.add('border-gray-300');
                const existingError = field.parentNode.querySelector('.validation-error');
                if (existingError) existingError.remove();
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first error field
            const firstErrorField = form.querySelector('.border-red-500');
            if (firstErrorField) {
                firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstErrorField.focus();
            }
        }
    });
    
    // Real-time validation - remove error styling when user starts typing
    const allFields = document.querySelectorAll('input, select, textarea');
    allFields.forEach(field => {
        field.addEventListener('input', function() {
            if (this.hasAttribute('required') && this.value.trim()) {
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
                const existingError = this.parentNode.querySelector('.validation-error');
                if (existingError) existingError.remove();
            }
        });
    });
});
</script>
@endpush

@push('styles')
<style>
input, select, textarea {
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}
</style>
@endpush
