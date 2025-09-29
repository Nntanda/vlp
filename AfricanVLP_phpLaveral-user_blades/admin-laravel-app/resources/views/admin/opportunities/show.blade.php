@extends('layouts.app')

@section('title', 'Opportunity Details')
@section('page_title', 'Opportunity Details')

@section('content')
<div class="max-w-4xl mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex items-start justify-between">
      <div class="flex-1 min-w-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $opportunity->title }}</h1>
        <div class="flex items-center text-sm text-gray-600 mb-4">
          <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
          </svg>
          <span class="font-medium">{{ $opportunity->organization->name ?? 'No organization' }}</span>
          @if($opportunity->category)
            <span class="mx-2">•</span>
            <span>{{ $opportunity->category->name }}</span>
          @endif
        </div>
        <div class="flex items-center space-x-3">
          <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
            {{ ucfirst($opportunity->type) }}
          </span>
          <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
            @if($opportunity->status === 'active') bg-green-100 text-green-800
            @elseif($opportunity->status === 'draft') bg-yellow-100 text-yellow-800
            @elseif($opportunity->status === 'paused') bg-orange-100 text-orange-800
            @elseif($opportunity->status === 'closed') bg-red-100 text-red-800
            @else bg-gray-100 text-gray-800 @endif">
            {{ ucfirst($opportunity->status) }}
          </span>
          @if($opportunity->featured)
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
              <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
              Featured
            </span>
          @endif
          @if($opportunity->remote_allowed)
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
              <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              Remote
            </span>
          @endif
        </div>
      </div>
      <div class="flex items-center space-x-3 ml-6">
        <a href="{{ route('admin.opportunities.ui.edit', $opportunity) }}" 
           class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
          Edit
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

  <!-- Main Content -->
  <div class="bg-white shadow-sm rounded-lg border border-gray-200">
    <!-- Quick Info Section -->
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="flex items-center">
          <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m12-10v10m-2-6h-8m8-4h-8"/>
          </svg>
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Application Deadline</div>
            <div class="text-sm text-gray-900">
              {{ optional($opportunity->application_deadline)->format('M d, Y') ?? '—' }}
            </div>
          </div>
        </div>

        @if($opportunity->location)
          <div class="flex items-center">
            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <div>
              <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Location</div>
              <div class="text-sm text-gray-900">{{ $opportunity->location }}</div>
            </div>
          </div>
        @endif

        @if($opportunity->duration)
          <div class="flex items-center">
            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
              <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Duration</div>
              <div class="text-sm text-gray-900">{{ $opportunity->duration }}</div>
            </div>
          </div>
        @endif

        @if($opportunity->experience_level)
          <div class="flex items-center">
            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <div>
              <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Experience Level</div>
              <div class="text-sm text-gray-900">{{ ucfirst($opportunity->experience_level) }}</div>
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- Main Content Tabs/Sections -->
    <div class="px-6 py-6">
      <!-- Description -->
      <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Description</h2>
        <div class="prose prose-sm max-w-none text-gray-700">
          @if($opportunity->description)
            {!! nl2br(e($opportunity->description)) !!}
          @else
            <p class="text-gray-500 italic">No description provided.</p>
          @endif
        </div>
      </div>

      <!-- Requirements, Responsibilities, Benefits Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Requirements -->
        @if($opportunity->requirements)
          <div>
            <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center">
              <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              Requirements
            </h3>
            <div class="text-sm text-gray-600">
              {!! nl2br(e($opportunity->requirements)) !!}
            </div>
          </div>
        @endif

        <!-- Responsibilities -->
        @if($opportunity->responsibilities)
          <div>
            <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center">
              <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
              </svg>
              Responsibilities
            </h3>
            <div class="text-sm text-gray-600">
              {!! nl2br(e($opportunity->responsibilities)) !!}
            </div>
          </div>
        @endif

        <!-- Benefits -->
        @if($opportunity->benefits)
          <div>
            <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center">
              <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
              </svg>
              Benefits
            </h3>
            <div class="text-sm text-gray-600">
              {!! nl2br(e($opportunity->benefits)) !!}
            </div>
          </div>
        @endif
      </div>

      <!-- Additional Details -->
      <div class="border-t border-gray-200 pt-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Additional Details</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Dates & Times -->
          <div class="space-y-4">
            <h3 class="text-base font-medium text-gray-900">Timeline</h3>
            <dl class="space-y-2">
              @if($opportunity->start_date)
                <div class="flex">
                  <dt class="text-sm font-medium text-gray-500 w-32">Start Date:</dt>
                  <dd class="text-sm text-gray-900">{{ $opportunity->start_date->format('M d, Y') }}</dd>
                </div>
              @endif
              @if($opportunity->end_date)
                <div class="flex">
                  <dt class="text-sm font-medium text-gray-500 w-32">End Date:</dt>
                  <dd class="text-sm text-gray-900">{{ $opportunity->end_date->format('M d, Y') }}</dd>
                </div>
              @endif
              @if($opportunity->time_commitment)
                <div class="flex">
                  <dt class="text-sm font-medium text-gray-500 w-32">Time Commitment:</dt>
                  <dd class="text-sm text-gray-900">{{ $opportunity->time_commitment }}</dd>
                </div>
              @endif
            </dl>
          </div>

          <!-- Requirements -->
          <div class="space-y-4">
            <h3 class="text-base font-medium text-gray-900">Other Requirements</h3>
            <dl class="space-y-2">
              @if($opportunity->age_requirements)
                <div class="flex">
                  <dt class="text-sm font-medium text-gray-500 w-32">Age:</dt>
                  <dd class="text-sm text-gray-900">{{ $opportunity->age_requirements }}</dd>
                </div>
              @endif
              @if($opportunity->education_requirements)
                <div class="flex">
                  <dt class="text-sm font-medium text-gray-500 w-32">Education:</dt>
                  <dd class="text-sm text-gray-900">{{ $opportunity->education_requirements }}</dd>
                </div>
              @endif
              @if($opportunity->max_applicants)
                <div class="flex">
                  <dt class="text-sm font-medium text-gray-500 w-32">Max Applicants:</dt>
                  <dd class="text-sm text-gray-900">{{ $opportunity->max_applicants }}</dd>
                </div>
              @endif
            </dl>
          </div>
        </div>
      </div>

      <!-- Contact Information -->
      @if($opportunity->contact_email || $opportunity->contact_phone || $opportunity->external_url)
        <div class="border-t border-gray-200 pt-8">
          <h2 class="text-lg font-semibold text-gray-900 mb-6">Contact Information</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if($opportunity->contact_email)
              <div class="flex items-center">
                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <div>
                  <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Email</div>
                  <a href="mailto:{{ $opportunity->contact_email }}" 
                     class="text-sm text-indigo-600 hover:text-indigo-500">
                    {{ $opportunity->contact_email }}
                  </a>
                </div>
              </div>
            @endif

            @if($opportunity->contact_phone)
              <div class="flex items-center">
                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <div>
                  <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Phone</div>
                  <a href="tel:{{ $opportunity->contact_phone }}" 
                     class="text-sm text-indigo-600 hover:text-indigo-500">
                    {{ $opportunity->contact_phone }}
                  </a>
                </div>
              </div>
            @endif

            @if($opportunity->external_url)
              <div class="flex items-center">
                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <div>
                  <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Website</div>
                  <a href="{{ $opportunity->external_url }}" 
                     target="_blank"
                     class="text-sm text-indigo-600 hover:text-indigo-500">
                    Apply Online
                    <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                  </a>
                </div>
              </div>
            @endif
          </div>
        </div>
      @endif

      <!-- Meta Information -->
      <div class="border-t border-gray-200 pt-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">System Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
          <div>
            <dt class="font-medium text-gray-500">Created</dt>
            <dd class="text-gray-900">{{ $opportunity->created_at->format('M d, Y \a\t g:i A') }}</dd>
          </div>
          <div>
            <dt class="font-medium text-gray-500">Last Updated</dt>
            <dd class="text-gray-900">{{ $opportunity->updated_at->format('M d, Y \a\t g:i A') }}</dd>
          </div>
          @if($opportunity->slug)
            <div>
              <dt class="font-medium text-gray-500">Slug</dt>
              <dd class="text-gray-900 font-mono">{{ $opportunity->slug }}</dd>
            </div>
          @endif
          <div>
            <dt class="font-medium text-gray-500">ID</dt>
            <dd class="text-gray-900 font-mono">#{{ $opportunity->id }}</dd>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection