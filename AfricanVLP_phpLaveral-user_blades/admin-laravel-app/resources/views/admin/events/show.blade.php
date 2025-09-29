@extends('layouts.app')

@section('title', $event->title)
@section('page_title', 'Event Details')

@section('content')
<div class="flex flex-col lg:flex-row gap-6 p-4">
    <!-- Main Content -->
    <div class="lg:w-2/3">
        <div class="bg-white shadow-md rounded-lg p-6">
            <!-- Header Section -->
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-2xl font-bold mb-2">{{ $event->title }}</h1>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="inline-flex items-center px-2 py-1 text-sm font-medium rounded bg-{{ $statusColors[$event->status] ?? 'gray-500' }} text-white">
                            {{ ucfirst($event->status) }}
                        </span>
                        @if($event->featured)
                        <span class="inline-flex items-center px-2 py-1 text-sm font-medium rounded bg-yellow-400 text-black">
                            <i class="fas fa-star mr-1"></i>Featured
                        </span>
                        @endif
                        @if($event->is_virtual)
                        <span class="inline-flex items-center px-2 py-1 text-sm font-medium rounded bg-blue-500 text-white">
                            <i class="fas fa-video mr-1"></i>Virtual Event
                        </span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.events.ui.edit', $event) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200">
                        <i class="fas fa-arrow-left mr-1"></i>Back
                    </a>
                </div>
            </div>

            <!-- Meta Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-building text-gray-500 mr-2"></i>
                    <div>
                        <span class="block text-sm text-gray-500">Organization</span>
                        <span class="font-semibold">{{ $event->organization->name ?? '—' }}</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-map-marker-alt text-gray-500 mr-2"></i>
                    <div>
                        <span class="block text-sm text-gray-500">Location</span>
                        <span class="font-semibold">{{ $event->location ?? '—' }}</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-globe-americas text-gray-500 mr-2"></i>
                    <div>
                        <span class="block text-sm text-gray-500">Region</span>
                        <span class="font-semibold">{{ $event->region->name ?? '—' }}</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-flag text-gray-500 mr-2"></i>
                    <div>
                        <span class="block text-sm text-gray-500">Country</span>
                        <span class="font-semibold">{{ $event->country->name ?? '—' }}</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-city text-gray-500 mr-2"></i>
                    <div>
                        <span class="block text-sm text-gray-500">City</span>
                        <span class="font-semibold">{{ $event->city->name ?? '—' }}</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-users text-gray-500 mr-2"></i>
                    <div>
                        <span class="block text-sm text-gray-500">Max Participants</span>
                        <span class="font-semibold">{{ $event->max_participants ?? 'Unlimited' }}</span>
                    </div>
                </div>
            </div>

            <!-- Event Dates -->
            <div class="bg-gray-100 rounded-lg p-4 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                    <div class="border-r border-gray-300 last:border-r-0">
                        <span class="block text-sm text-gray-500">Start Date</span>
                        <span class="font-bold">{{ optional($event->start_date)->format('M d, Y') ?? '—' }}</span>
                        <span class="block text-sm text-gray-500">{{ optional($event->start_date)->format('h:i A') ?? '—' }}</span>
                    </div>
                    <div class="border-r border-gray-300 last:border-r-0">
                        <span class="block text-sm text-gray-500">End Date</span>
                        <span class="font-bold">{{ optional($event->end_date)->format('M d, Y') ?? '—' }}</span>
                        <span class="block text-sm text-gray-500">{{ optional($event->end_date)->format('h:i A') ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-sm text-gray-500">Registration Deadline</span>
                        <span class="font-bold">{{ optional($event->registration_deadline)->format('M d, Y') ?? '—' }}</span>
                        <span class="block text-sm text-gray-500">{{ optional($event->registration_deadline)->format('h:i A') ?? '—' }}</span>
                    </div>
                </div>
            </div>

            <!-- Featured Image -->
            @if($event->image)
            <div class="mb-6">
                <img src="{{ $event->image }}" alt="{{ $event->title }}" class="w-full h-auto max-h-96 object-cover rounded-lg">
            </div>
            @endif

            <!-- Description -->
            <div class="mb-6">
                <h5 class="text-lg font-semibold mb-3">Description</h5>
                <div class="border-l-4 border-blue-600 pl-3 event-content">
                    {!! $event->description !!}
                </div>
            </div>

            <!-- Content -->
            @if($event->content)
            <div class="mb-6">
                <h5 class="text-lg font-semibold mb-3">Content</h5>
                <div class="bg-gray-100 p-4 rounded-lg event-content">
                    {!! $event->content !!}
                </div>
            </div>
            @endif

            <!-- Virtual Event Details -->
            @if($event->is_virtual && $event->virtual_link)
            <div class="bg-white shadow-md rounded-lg mb-6">
                <div class="bg-blue-500 text-white p-3 rounded-t-lg">
                    <i class="fas fa-video mr-1"></i> Virtual Event Access
                </div>
                <div class="p-4">
                    <p class="mb-2">Join this event virtually using the link below:</p>
                    <a href="{{ $event->virtual_link }}" target="_blank" class="inline-flex items-center px-3 py-1 text-sm font-medium text-blue-600 border border-blue-600 rounded hover:bg-blue-50">
                        <i class="fas fa-external-link-alt mr-1"></i> Join Virtual Event
                    </a>
                </div>
            </div>
            @endif

            <!-- Contact Information -->
            @if($event->contact_email || $event->contact_phone || $event->website_url)
            <div class="bg-white shadow-md rounded-lg mb-6">
                <div class="p-3 border-b border-gray-200">
                    <h6 class="text-base font-semibold mb-0">Contact Information</h6>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @if($event->contact_email)
                        <div>
                            <span class="block text-sm text-gray-500">Email</span>
                            <a href="mailto:{{ $event->contact_email }}" class="text-blue-600 hover:underline">{{ $event->contact_email }}</a>
                        </div>
                        @endif
                        @if($event->contact_phone)
                        <div>
                            <span class="block text-sm text-gray-500">Phone</span>
                            <a href="tel:{{ $event->contact_phone }}" class="text-blue-600 hover:underline">{{ $event->contact_phone }}</a>
                        </div>
                        @endif
                        @if($event->website_url)
                        <div>
                            <span class="block text-sm text-gray-500">Website</span>
                            <a href="{{ $event->website_url }}" target="_blank" class="text-blue-600 hover:underline">Visit Website</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Tags -->
            @if($event->tags)
            <div class="mb-6">
                <h6 class="text-base font-semibold mb-2">Tags</h6>
                <div class="flex flex-wrap gap-2">
                    @foreach(explode(',', $event->tags) as $tag)
                    <span class="inline-flex px-2 py-1 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded">{{ trim($tag) }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Sidebar -->
    <div class="lg:w-1/3">
        <!-- Statistics Card -->
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="p-3 border-b border-gray-200">
                <h6 class="text-base font-semibold mb-0">Event Details</h6>
            </div>
            <div class="p-4">
                <div class="mb-3">
                    <span class="block text-sm text-gray-500">Created</span>
                    <span class="font-semibold">{{ $event->created_at->format('M d, Y H:i') }}</span>
                </div>
                <div class="mb-3">
                    <span class="block text-sm text-gray-500">Last Updated</span>
                    <span class="font-semibold">{{ $event->updated_at->format('M d, Y H:i') }}</span>
                </div>
                <div class="mb-3">
                    <span class="block text-sm text-gray-500">Slug</span>
                    <span class="text-gray-600">{{ $event->slug }}</span>
                </div>
                @if($event->latitude && $event->longitude)
                <div class="mb-3">
                    <span class="block text-sm text-gray-500">Coordinates</span>
                    <span class="text-gray-600 text-sm">{{ $event->latitude }}, {{ $event->longitude }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- SEO Information -->
        @if($event->meta_title || $event->meta_description || $event->meta_keywords)
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="p-3 border-b border-gray-200">
                <h6 class="text-base font-semibold mb-0">SEO Information</h6>
            </div>
            <div class="p-4">
                @if($event->meta_title)
                <div class="mb-2">
                    <span class="block text-sm text-gray-500">Meta Title</span>
                    <span class="font-semibold">{{ $event->meta_title }}</span>
                </div>
                @endif
                @if($event->meta_description)
                <div class="mb-2">
                    <span class="block text-sm text-gray-500">Meta Description</span>
                    <span class="text-gray-600">{{ $event->meta_description }}</span>
                </div>
                @endif
                @if($event->meta_keywords)
                <div class="mb-2">
                    <span class="block text-sm text-gray-500">Meta Keywords</span>
                    <span class="text-gray-600">{{ $event->meta_keywords }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="bg-white shadow-md rounded-lg">
            <div class="p-3 border-b border-gray-200">
                <h6 class="text-base font-semibold mb-0">Quick Actions</h6>
            </div>
            <div class="p-4">
                <div class="flex flex-col gap-2">
                    <a href="{{ route('admin.events.ui.edit', $event) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">
                        <i class="fas fa-edit mr-1"></i>Edit Event
                    </a>
                    <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 border border-red-600 rounded hover:bg-red-50">
                        <i class="fas fa-trash mr-1"></i>Delete Event
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.event-content {
    line-height: 1.8;
}

.event-content h1,
.event-content h2,
.event-content h3,
.event-content h4,
.event-content h5,
.event-content h6 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}

.event-content p {
    margin-bottom: 1rem;
}

.event-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
}
</style>

@php
$statusColors = [
    'draft' => 'gray-500',
    'scheduled' => 'blue-500',
    'ongoing' => 'green-500',
    'completed' => 'blue-600',
    'cancelled' => 'red-500'
];
@endphp

@endsection