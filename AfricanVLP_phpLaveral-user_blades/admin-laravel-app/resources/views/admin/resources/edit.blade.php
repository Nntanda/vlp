@extends('layouts.app')

@section('title', 'Edit Resource')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
            <nav class="flex" aria-label="Breadcrumb">
                <ol role="list" class="flex items-center space-x-4">
                    <li>
                        <div>
                            <a href="{{ route('admin.resources.index') }}" class="text-gray-400 hover:text-gray-500">
                                <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                <span class="sr-only">Resources</span>
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('admin.resources.show', $resource) }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">
                                {{ Str::limit($resource->title, 30) }}
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-4 text-sm font-medium text-gray-500">Edit</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h2 class="mt-2 text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                Edit Resource
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Update resource information and settings
            </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
            <a href="{{ route('admin.resources.show', $resource) }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Cancel
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white shadow rounded-lg">
        <form method="POST" action="{{ route('admin.resources.update', $resource) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="px-4 py-5 sm:p-6">
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    
                    <!-- Title -->
                    <div class="sm:col-span-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
                        <div class="mt-1">
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title', $resource->title) }}"
                                   required
                                   class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                        @error('title')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="sm:col-span-2">
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <div class="mt-1">
                            <select name="status" id="status" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="draft" {{ old('status', $resource->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $resource->status) === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="archived" {{ old('status', $resource->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                        @error('status')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="sm:col-span-6">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                        <div class="mt-1">
                            <textarea name="description" 
                                      id="description" 
                                      rows="3" 
                                      required
                                      class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('description', $resource->description) }}</textarea>
                        </div>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Content -->
                    <div class="sm:col-span-6">
                        <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                        <div class="mt-1">
                            <textarea name="content" 
                                      id="content" 
                                      rows="6"
                                      class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('content', $resource->content) }}</textarea>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Detailed content or body text for the resource.</p>
                        @error('content')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Organization -->
                    <div class="sm:col-span-3">
                        <label for="organization_id" class="block text-sm font-medium text-gray-700">Organization *</label>
                        <div class="mt-1">
                            <select name="organization_id" id="organization_id" required class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="">Select Organization</option>
                                @foreach($organizations as $organization)
                                    <option value="{{ $organization->id }}" {{ old('organization_id', $resource->organization_id) == $organization->id ? 'selected' : '' }}>
                                        {{ $organization->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('organization_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Resource Type -->
                    <div class="sm:col-span-3">
                        <label for="resource_type_id" class="block text-sm font-medium text-gray-700">Resource Type *</label>
                        <div class="mt-1">
                            <select name="resource_type_id" id="resource_type_id" required class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="">Select Resource Type</option>
                                @foreach($resourceTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('resource_type_id', $resource->resource_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('resource_type_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Author -->
                    <div class="sm:col-span-3">
                        <label for="author" class="block text-sm font-medium text-gray-700">Author</label>
                        <div class="mt-1">
                            <input type="text" 
                                   name="author" 
                                   id="author" 
                                   value="{{ old('author', $resource->author) }}"
                                   class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                        @error('author')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Language -->
                    <div class="sm:col-span-3">
                        <label for="language" class="block text-sm font-medium text-gray-700">Language</label>
                        <div class="mt-1">
                            <select name="language" id="language" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="en" {{ old('language', $resource->language) === 'en' ? 'selected' : '' }}>English</option>
                                <option value="fr" {{ old('language', $resource->language) === 'fr' ? 'selected' : '' }}>French</option>
                                <option value="es" {{ old('language', $resource->language) === 'es' ? 'selected' : '' }}>Spanish</option>
                                <option value="pt" {{ old('language', $resource->language) === 'pt' ? 'selected' : '' }}>Portuguese</option>
                                <option value="ar" {{ old('language', $resource->language) === 'ar' ? 'selected' : '' }}>Arabic</option>
                            </select>
                        </div>
                        @error('language')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Access Level -->
                    <div class="sm:col-span-3">
                        <label for="access_level" class="block text-sm font-medium text-gray-700">Access Level</label>
                        <div class="mt-1">
                            <select name="access_level" id="access_level" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <option value="public" {{ old('access_level', $resource->access_level) === 'public' ? 'selected' : '' }}>Public</option>
                                <option value="organization" {{ old('access_level', $resource->access_level) === 'organization' ? 'selected' : '' }}>Organization</option>
                                <option value="private" {{ old('access_level', $resource->access_level) === 'private' ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                        @error('access_level')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- External URL -->
                    <div class="sm:col-span-3">
                        <label for="external_url" class="block text-sm font-medium text-gray-700">External URL</label>
                        <div class="mt-1">
                            <input type="url" 
                                   name="external_url" 
                                   id="external_url" 
                                   value="{{ old('external_url', $resource->external_url) }}"
                                   placeholder="https://example.com"
                                   class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Optional external link related to this resource.</p>
                        @error('external_url')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Featured -->
                    <div class="sm:col-span-6">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input type="checkbox" 
                                       name="featured" 
                                       id="featured" 
                                       value="1"
                                       {{ old('featured', $resource->featured) ? 'checked' : '' }}
                                       class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="featured" class="font-medium text-gray-700">Featured Resource</label>
                                <p class="text-gray-500">Mark this resource as featured to highlight it prominently.</p>
                            </div>
                        </div>
                        @error('featured')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Current Files -->
            @if($resource->files && $resource->files->count() > 0)
            <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Current Files</h3>
                <ul role="list" class="border border-gray-200 rounded-md divide-y divide-gray-200">
                    @foreach($resource->files as $file)
                    <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                        <div class="w-0 flex-1 flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a3 3 0 00-3 3v4a5 5 0 0010 0V7a1 1 0 112 0v4a7 7 0 11-14 0V7a5 5 0 0110 0v4a3 3 0 11-6 0V7a1 1 0 012 0v4a1 1 0 102 0V7a3 3 0 00-3-3z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-2 flex-1 w-0 truncate">
                                {{ $file->original_filename }}
                                <span class="text-gray-500">({{ number_format($file->file_size / 1024, 1) }} KB)</span>
                            </span>
                        </div>
                        <div class="ml-4 flex-shrink-0 flex space-x-2">
                            <a href="{{ $file->getFileUrl() }}" target="_blank" 
                               class="font-medium text-blue-600 hover:text-blue-500">
                                View
                            </a>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Form Actions -->
            <div class="border-t border-gray-200 px-4 py-4 sm:px-6 flex justify-end space-x-3">
                <a href="{{ route('admin.resources.show', $resource) }}" 
                   class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update Resource
                </button>
            </div>
        </form>
    </div>
</div>
@endsection