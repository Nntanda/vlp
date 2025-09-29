@extends('layouts.app')

@section('title', 'Opportunities')
@section('page_title', 'Opportunities')

@section('content')
<div class="max-w-7xl mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Opportunities</h1>
        <p class="mt-2 text-sm text-gray-600">Manage all opportunity listings and applications</p>
      </div>
      <a href="{{ route('admin.opportunities.ui.create') }}" 
         class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        New Opportunity
      </a>
    </div>
  </div>

  <!-- Filters Section -->
  <div class="bg-white shadow-sm rounded-lg border border-gray-200 mb-6">
    <form method="get" class="p-6">
      <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
        <!-- Search -->
        <div class="md:col-span-2">
          <label for="search" class="block text-xs font-medium text-gray-700 mb-1">Search</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
            <input type="text" 
                   id="search"
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search title or description..."
                   class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md text-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
          </div>
        </div>

        <!-- Organization Filter -->
        <div>
          <label for="organization_id" class="block text-xs font-medium text-gray-700 mb-1">Organization</label>
          <select id="organization_id" 
                  name="organization_id" 
                  class="block w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">All Organizations</option>
            @foreach(($filters['organizations'] ?? []) as $o)
              <option value="{{ $o->id }}" @selected(request('organization_id')==$o->id)>
                {{ $o->name }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Category Filter -->
        <div>
          <label for="category_id" class="block text-xs font-medium text-gray-700 mb-1">Category</label>
          <select id="category_id" 
                  name="category_id" 
                  class="block w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">All Categories</option>
            @foreach(($filters['categories'] ?? []) as $c)
              <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>
                {{ $c->name }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Type Filter -->
        <div>
          <label for="type" class="block text-xs font-medium text-gray-700 mb-1">Type</label>
          <select id="type" 
                  name="type" 
                  class="block w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Any Type</option>
            @foreach(['volunteer','internship','job','fellowship','scholarship','grant','competition'] as $t)
              <option value="{{ $t }}" @selected(request('type')==$t)>
                {{ ucfirst($t) }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Status Filter -->
        <div>
          <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Status</label>
          <select id="status" 
                  name="status" 
                  class="block w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Any Status</option>
            @foreach(['draft','active','paused','closed','archived'] as $s)
              <option value="{{ $s }}" @selected(request('status')==$s)>
                {{ ucfirst($s) }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <!-- Filter Actions -->
      <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
        <div class="flex items-center space-x-4">
          <button type="submit" 
                  class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            Apply Filters
          </button>
          @if(request()->hasAny(['search', 'organization_id', 'category_id', 'type', 'status']))
            <a href="{{ route('admin.opportunities.ui.index') }}" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
              Clear Filters
            </a>
          @endif
        </div>
        
        <!-- Results Count -->
        @if(method_exists($opportunities, 'total'))
          <div class="text-sm text-gray-500">
            Showing {{ $opportunities->firstItem() ?? 0 }} to {{ $opportunities->lastItem() ?? 0 }} 
            of {{ $opportunities->total() }} results
          </div>
        @endif
      </div>
    </form>
  </div>

  <!-- Table Section -->
  <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Title
            </th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Organization
            </th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Category
            </th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Type
            </th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Status
            </th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Deadline
            </th>
            <th scope="col" class="relative px-6 py-3">
              <span class="sr-only">Actions</span>
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @forelse($opportunities as $opp)
            <tr class="hover:bg-gray-50 transition-colors duration-150">
              <!-- Title -->
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div>
                    <div class="text-sm font-medium text-gray-900">
                      {{ Str::limit($opp->title, 50) }}
                    </div>
                    @if($opp->featured)
                      <div class="flex items-center mt-1">
                        <svg class="w-3 h-3 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="text-xs text-yellow-600 font-medium">Featured</span>
                      </div>
                    @endif
                  </div>
                </div>
              </td>

              <!-- Organization -->
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">
                  {{ $opp->organization->name ?? '—' }}
                </div>
              </td>

              <!-- Category -->
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">
                  {{ $opp->category->name ?? '—' }}
                </div>
              </td>

              <!-- Type -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  {{ ucfirst($opp->type) }}
                </span>
              </td>

              <!-- Status -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                  @if($opp->status === 'active') bg-green-100 text-green-800
                  @elseif($opp->status === 'draft') bg-yellow-100 text-yellow-800
                  @elseif($opp->status === 'paused') bg-orange-100 text-orange-800
                  @elseif($opp->status === 'closed') bg-red-100 text-red-800
                  @else bg-gray-100 text-gray-800 @endif">
                  <svg class="w-1.5 h-1.5 mr-1.5 
                    @if($opp->status === 'active') text-green-400
                    @elseif($opp->status === 'draft') text-yellow-400
                    @elseif($opp->status === 'paused') text-orange-400
                    @elseif($opp->status === 'closed') text-red-400
                    @else text-gray-400 @endif" fill="currentColor" viewBox="0 0 8 8">
                    <circle cx="4" cy="4" r="3"/>
                  </svg>
                  {{ ucfirst($opp->status) }}
                </span>
              </td>

              <!-- Deadline -->
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">
                  @if($opp->application_deadline)
                    {{ $opp->application_deadline->format('M j, Y') }}
                    @if($opp->application_deadline->isPast())
                      <span class="block text-xs text-red-500 font-medium">Expired</span>
                    @elseif($opp->application_deadline->diffInDays() <= 7)
                      <span class="block text-xs text-orange-500 font-medium">Soon</span>
                    @endif
                  @else
                    <span class="text-gray-500">—</span>
                  @endif
                </div>
              </td>

              <!-- Actions -->
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end space-x-2">
                  <a href="{{ route('admin.opportunities.ui.show', $opp) }}" 
                     class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-indigo-500 transition-colors duration-200">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    View
                  </a>
                  <a href="{{ route('admin.opportunities.ui.edit', $opp) }}" 
                     class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-md text-xs font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-indigo-500 transition-colors duration-200">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center">
                  <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                  </svg>
                  <h3 class="text-lg font-medium text-gray-900 mb-2">No opportunities found</h3>
                  <p class="text-gray-500 mb-6">Try adjusting your search or filter criteria.</p>
                  <a href="{{ route('admin.opportunities.ui.create') }}" 
                     class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Create First Opportunity
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if(method_exists($opportunities,'links'))
      <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
        <div class="flex-1 flex justify-between sm:hidden">
          @if($opportunities->onFirstPage())
            <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-default">
              Previous
            </span>
          @else
            <a href="{{ $opportunities->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
              Previous
            </a>
          @endif

          @if($opportunities->hasMorePages())
            <a href="{{ $opportunities->nextPageUrl() }}" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
              Next
            </a>
          @else
            <span class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-default">
              Next
            </span>
          @endif
        </div>
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
          <div>
            <p class="text-sm text-gray-700">
              Showing
              <span class="font-medium">{{ $opportunities->firstItem() ?? 0 }}</span>
              to
              <span class="font-medium">{{ $opportunities->lastItem() ?? 0 }}</span>
              of
              <span class="font-medium">{{ $opportunities->total() }}</span>
              results
            </p>
          </div>
          <div>
            {{ $opportunities->appends(request()->query())->links() }}
          </div>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection