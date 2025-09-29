<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AU VLP') }} - Organization Registration</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .font-inter { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%); }
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .input-focus {
            @apply transition-all duration-300;
        }
        .input-focus:focus {
            @apply transform -translate-y-0.5 shadow-md shadow-green-500/15;
        }
        .form-step {
            transition: all 0.5s ease-in-out;
            opacity: 0;
            transform: translateX(30px);
            height: 0;
            overflow: hidden;
        }
        .form-step.active {
            opacity: 1;
            transform: translateX(0);
            height: auto;
        }
        .progress-line {
            transition: all 0.5s ease-in-out;
        }
        .step-indicator {
            transition: all 0.3s ease;
        }
        .step-indicator.active {
            @apply bg-green-600 transform scale-110;
        }
        .step-indicator.completed {
            @apply bg-green-600;
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        #form-container {
            position: relative;
            min-height: 800px;
        }
        .field-error {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dropzone {
            border: 2px dashed #cbd5e0;
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
        }
        .dropzone.active {
            border-color: #16a34a;
            background-color: #f0fdf4;
        }
    </style>
</head>
<body class="font-inter antialiased bg-gray-50 min-h-screen">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-32 h-32 bg-green-100 rounded-full animate-float opacity-50"></div>
        <div class="absolute bottom-32 right-16 w-24 h-24 bg-yellow-100 rounded-full animate-float opacity-50" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 right-8 w-20 h-20 bg-green-200 rounded-full animate-float opacity-50" style="animation-delay: 4s;"></div>
    </div>

    <div class="min-h-screen relative z-10">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 px-6 py-4">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold">
                        <img src="{{ asset('img/au-logo.svg') }}" alt="AU Logo" class="h-10">
                    </h1>
                    <span class="text-gray-500">|</span>
                    <span class="text-gray-700 font-medium">Organization Registration</span>
                </div>
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="bg-white border-b border-gray-200 px-6 py-4">
            <div class="max-w-4xl mx-auto">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center">
                        <div class="step-indicator active w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-white text-sm font-semibold mr-2">
                            1
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Organization Details</p>
                            <p class="text-xs text-gray-500">Basic information and contact details</p>
                        </div>
                    </div>

                    <div class="flex-1 mx-4">
                        <div class="progress-line w-full bg-gray-200 rounded-full h-1">
                            <div class="bg-green-600 h-1 rounded-full transition-all duration-500" style="width: 33%"></div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <div class="step-indicator w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-white text-sm font-semibold mr-2">
                            2
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Engagement Areas</p>
                            <p class="text-xs text-gray-500">Select areas of operation</p>
                        </div>
                    </div>

                    <div class="flex-1 mx-4">
                        <div class="progress-line w-full bg-gray-200 rounded-full h-1"></div>
                    </div>

                    <div class="flex items-center">
                        <div class="step-indicator w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-white text-sm font-semibold mr-2">
                            3
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Survey & Documents</p>
                            <p class="text-xs text-gray-500">Additional information and proof</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 px-6 py-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-3 gap-4">
                    <!-- Left Sidebar - Summary/Info -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-sm p-4 sticky top-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Register Your Organization</h3>
                            <div class="space-y-2">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Join the AU Volunteer Platform
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Access to thousands of volunteers
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Post opportunities and events
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Track your impact
                                </div>
                            </div>

                            <!-- Progress Summary -->
                            <div class="mt-4 pt-2 border-t border-gray-200">
                                <h4 class="text-sm font-semibold text-gray-900 mb-1">Registration Progress</h4>
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs">
                                        <span class="text-gray-600">Progress</span>
                                        <span class="text-gray-900 font-medium" id="progress-text">33%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                                        <div class="bg-green-600 h-1.5 rounded-full transition-all duration-500" id="sidebar-progress" style="width: 33%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Content - Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm">
                            <!-- Form -->
                            <form id="registration-form" method="POST" action="{{ route('registration.organization.register') }}" enctype="multipart/form-data">
                                @csrf
                                
                                <div id="form-container">
                                    <!-- Global Error Display -->
                                    @if($errors->any())
                                        <div class="error-message bg-red-50 border border-red-200 rounded-lg p-4 mb-4 mx-4 mt-4 fade-in">
                                            <div class="flex items-start">
                                                <svg class="w-5 h-5 text-red-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <div class="flex-1">
                                                    <h3 class="text-sm font-medium text-red-800 mb-2">Please correct the following errors:</h3>
                                                    <ul class="text-sm text-red-700 space-y-1">
                                                        @foreach($errors->all() as $error)
                                                            <li class="flex items-start">
                                                                <span class="mr-2">•</span>
                                                                <span>{{ $error }}</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if(session('success'))
                                        <div class="success-message bg-green-50 border border-green-200 rounded-lg p-4 mb-4 mx-4 mt-4 fade-in">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if(session('error'))
                                        <div class="error-message bg-red-50 border border-red-200 rounded-lg p-4 mb-4 mx-4 mt-4 fade-in">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Step 1: Organization Details -->
                                    <div class="form-step p-4 active" id="step-1">
                                        <div class="flex items-center mb-2">
                                            <button type="button" id="back-btn" class="mr-2 p-1 text-gray-400 hover:text-gray-600 transition-colors" style="display: none;">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                                </svg>
                                            </button>
                                            <h2 class="text-2xl font-bold text-gray-900">Organization Details</h2>
                                        </div>

                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Organization Name*</label>
                                                <input type="text" name="name" required value="{{ old('name') }}"
                                                       class="input-focus block w-full px-3 py-3 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                       placeholder="Enter organization name">
                                                @error('name')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                                <div id="name-feedback" class="text-xs mt-1"></div>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Profile Description*</label>
                                                <textarea name="description" rows="3" required
                                                          class="input-focus block w-full px-3 py-3 border {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                          placeholder="Brief description of your organization">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address*</label>
                                                <input type="email" name="email" required value="{{ old('email') }}"
                                                       class="input-focus block w-full px-3 py-3 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                       placeholder="Enter organization email address">
                                                @error('email')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                                <div id="email-feedback" class="text-xs mt-1"></div>
                                            </div>
                                            
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number*</label>
                                                    <input type="tel" name="phone_number" required value="{{ old('phone_number') }}"
                                                           class="input-focus block w-full px-3 py-3 border {{ $errors->has('phone_number') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                           placeholder="Enter phone number">
                                                    @error('phone_number')
                                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                                                    <input type="url" name="website" value="{{ old('website') }}"
                                                           class="input-focus block w-full px-3 py-3 border {{ $errors->has('website') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                           placeholder="https://example.com">
                                                    @error('website')
                                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Country*</label>
                                                    <select name="country_id" id="country_id" required
                                                            class="input-focus block w-full px-3 py-3 border {{ $errors->has('country_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                        <option value="">Select Country</option>
                                                        @foreach($countries as $country)
                                                            <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('country_id')
                                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">City*</label>
                                                    <select name="city_id" id="city_id" required
                                                            class="input-focus block w-full px-3 py-3 border {{ $errors->has('city_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                        <option value="">Select City</option>
                                                        @if(old('country_id'))
                                                            @foreach($cities as $city)
                                                                @if($city->country_id == old('country_id'))
                                                                    <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                    @error('city_id')
                                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Address*</label>
                                                <textarea name="address" rows="2" required
                                                          class="input-focus block w-full px-3 py-3 border {{ $errors->has('address') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                          placeholder="Enter full address">{{ old('address') }}</textarea>
                                                @error('address')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Organization Category*</label>
                                                <select name="organization_category_id" required
                                                        class="input-focus block w-full px-3 py-3 border {{ $errors->has('organization_category_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                    <option value="">Select Category</option>
                                                    @foreach($organizationCategories as $category)
                                                        <option value="{{ $category->id }}" {{ old('organization_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('organization_category_id')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Establishment*</label>
                                                <div class="grid grid-cols-3 gap-4">
                                                    <div>
                                                        <select name="established_year" required
                                                                class="input-focus block w-full px-3 py-3 border {{ $errors->has('established_year') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                            <option value="">Year</option>
                                                            @for($year = date('Y'); $year >= 1800; $year--)
                                                                <option value="{{ $year }}" {{ old('established_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <select name="established_month" required
                                                                class="input-focus block w-full px-3 py-3 border {{ $errors->has('established_month') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                            <option value="">Month</option>
                                                            @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                                                <option value="{{ $index + 1 }}" {{ old('established_month') == $index + 1 ? 'selected' : '' }}>{{ $month }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <select name="established_day" required
                                                                class="input-focus block w-full px-3 py-3 border {{ $errors->has('established_day') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                            <option value="">Day</option>
                                                            @for($day = 1; $day <= 31; $day++)
                                                                <option value="{{ $day }}" {{ old('established_day') == $day ? 'selected' : '' }}>{{ $day }}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                </div>
                                                @error('established_year')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Number of Employees</label>
                                                <input type="number" name="employee_count" min="0" value="{{ old('employee_count') }}"
                                                       class="input-focus block w-full px-3 py-3 border {{ $errors->has('employee_count') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                       placeholder="Enter number of employees">
                                                @error('employee_count')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <!-- Social Media URLs -->
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Social Media (Optional)</h3>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                                                        <input type="url" name="facebook_url" value="{{ old('facebook_url') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('facebook_url') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                               placeholder="https://facebook.com/yourorganization">
                                                        @error('facebook_url')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Twitter URL</label>
                                                        <input type="url" name="twitter_url" value="{{ old('twitter_url') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('twitter_url') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                               placeholder="https://twitter.com/yourorganization">
                                                        @error('twitter_url')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn URL</label>
                                                        <input type="url" name="linkedin_url" value="{{ old('linkedin_url') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('linkedin_url') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                               placeholder="https://linkedin.com/company/yourorganization">
                                                        @error('linkedin_url')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                                                        <input type="url" name="instagram_url" value="{{ old('instagram_url') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('instagram_url') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                               placeholder="https://instagram.com/yourorganization">
                                                        @error('instagram_url')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Location Coordinates -->
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Location Coordinates (Optional)</h3>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                                                        <input type="number" name="latitude" step="0.000001" value="{{ old('latitude') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('latitude') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                               placeholder="e.g., 6.7924">
                                                        @error('latitude')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                                                        <input type="number" name="longitude" step="0.000001" value="{{ old('longitude') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('longitude') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                               placeholder="e.g., 39.2085">
                                                        @error('longitude')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Step 2: Engagement Areas -->
                                    <div class="form-step p-4" id="step-2">
                                        <div class="flex items-center mb-2">
                                            <button type="button" id="back-btn-2" class="mr-2 p-1 text-gray-400 hover:text-gray-600 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                                </svg>
                                            </button>
                                            <h2 class="text-2xl font-bold text-gray-900">Areas of Engagement</h2>
                                        </div>

                                        <div class="space-y-4">
                                            <p class="text-sm text-gray-600">Select all areas that your organization is engaged in:</p>
                                            
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto p-2">
                                                @foreach($engagementAreas as $area)
                                                <label class="flex items-start p-3 border {{ $errors->has('engagement_areas') ? 'border-red-500' : 'border-gray-200' }} rounded-lg hover:border-green-500 transition-colors cursor-pointer">
                                                    <input type="checkbox" name="engagement_areas[]" value="{{ $area->id }}" 
                                                           {{ in_array($area->id, old('engagement_areas', [])) ? 'checked' : '' }}
                                                           class="rounded border-gray-300 text-green-600 focus:ring-green-500 mr-3 mt-1 flex-shrink-0">
                                                    <div>
                                                        <span class="text-sm font-medium text-gray-900">{{ $area->name }}</span>
                                                        @if($area->description)
                                                            <p class="text-xs text-gray-500 mt-1">{{ $area->description }}</p>
                                                        @endif
                                                    </div>
                                                </label>
                                                @endforeach
                                            </div>
                                            @error('engagement_areas')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Step 3: Survey & Documents -->
                                    <div class="form-step p-4" id="step-3">
                                        <div class="flex items-center mb-2">
                                            <button type="button" id="back-btn-3" class="mr-2 p-1 text-gray-400 hover:text-gray-600 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                                </svg>
                                            </button>
                                            <h2 class="text-2xl font-bold text-gray-900">Survey & Documents</h2>
                                        </div>

                                        <div class="space-y-6">
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Volunteer Information</h3>
                                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Volunteers Engaged*</label>
                                                        <input type="number" name="volunteers_engaged" min="0" required value="{{ old('volunteers_engaged') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('volunteers_engaged') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                        @error('volunteers_engaged')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Male Volunteers*</label>
                                                        <input type="number" name="volunteers_male" min="0" required value="{{ old('volunteers_male') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('volunteers_male') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                        @error('volunteers_male')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Female Volunteers*</label>
                                                        <input type="number" name="volunteers_female" min="0" required value="{{ old('volunteers_female') }}"
                                                               class="input-focus block w-full px-3 py-3 border {{ $errors->has('volunteers_female') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                        @error('volunteers_female')
                                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">People Served per Year*</label>
                                                    <input type="number" name="people_served_per_year" min="0" required value="{{ old('people_served_per_year') }}"
                                                           class="input-focus block w-full px-3 py-3 border {{ $errors->has('people_served_per_year') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                    @error('people_served_per_year')
                                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Average Volunteer Hours*</label>
                                                    <input type="number" name="average_volunteer_hours" min="0" step="0.1" required value="{{ old('average_volunteer_hours') }}"
                                                           class="input-focus block w-full px-3 py-3 border {{ $errors->has('average_volunteer_hours') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                    @error('average_volunteer_hours')
                                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Organization Logo</h3>
                                                <input type="file" name="logo" accept="image/*"
                                                       class="input-focus block w-full px-3 py-3 border {{ $errors->has('logo') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                                <p class="text-xs text-gray-500 mt-1">JPG, PNG, or SVG files only. Max size: 2MB</p>
                                                @error('logo')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Proof of Existence*</h3>
                                                <div class="dropzone" id="proof-dropzone">
                                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                                    </svg>
                                                    <p class="text-sm text-gray-600 mb-2">Drag & drop files here or click to browse</p>
                                                    <p class="text-xs text-gray-500">PDF, DOC, DOCX, JPG, PNG files. Max size: 5MB</p>
                                                    <input type="file" name="proof_of_existence" id="proof_of_existence" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required
                                                           class="hidden">
                                                </div>
                                                @error('proof_of_existence')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <!-- Terms -->
                                            <div class="pt-4 border-t border-gray-200">
                                                <label class="flex items-start">
                                                    <input type="checkbox" name="terms_accepted" required 
                                                           class="mt-1 rounded border-gray-300 text-green-600 focus:ring-green-500 {{ $errors->has('terms_accepted') ? 'border-red-500' : '' }}">
                                                    <span class="ml-3 text-sm text-gray-600">
                                                        I agree to the <a href="#" class="text-green-600 hover:text-green-700 underline">Terms of Service</a> 
                                                        and <a href="#" class="text-green-600 hover:text-green-700 underline">Privacy Policy</a>
                                                    </span>
                                                </label>
                                                @error('terms_accepted')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <!-- Footer Actions -->
                            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-xl flex justify-between items-center">
                                <div class="text-sm text-gray-500">
                                    <span id="step-info">Step 1 of 3</span>
                                </div>
                                
                                <div class="flex space-x-3">
                                    <button type="button" id="prev-btn" 
                                            class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition-colors" 
                                            style="display: none;">
                                        Previous
                                    </button>
                                    
                                    <button type="button" id="next-btn" 
                                            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                                        Continue
                                    </button>
                                    
                                    <button type="submit" id="submit-btn" 
                                            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
                                            style="display: none;">
                                        Complete Registration
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Login Link -->
                        <div class="mt-6 text-center text-sm text-gray-600">
                            Already have an account? 
                            <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-medium">
                                Sign in here
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentStep = 1;
            const totalSteps = 3;
    
            // Get DOM elements
            const formSteps = document.querySelectorAll('.form-step');
            const stepIndicators = document.querySelectorAll('.step-indicator');
            const progressLines = document.querySelectorAll('.progress-line div');
            const sidebarProgress = document.getElementById('sidebar-progress');
            const progressText = document.getElementById('progress-text');
            const stepInfo = document.getElementById('step-info');
            
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const submitBtn = document.getElementById('submit-btn');
            const backBtns = document.querySelectorAll('[id^="back-btn"]');
            const form = document.getElementById('registration-form');
    
            // Country/City functionality
            const countrySelect = document.getElementById('country_id');
            const citySelect = document.getElementById('city_id');
    
            if (countrySelect && citySelect) {
                countrySelect.addEventListener('change', function() {
                    const countryId = this.value;
                    citySelect.innerHTML = '<option value="">Select City</option>';
                    
                    if (countryId) {
                        citySelect.innerHTML = '<option value="">Loading cities...</option>';
                        
                        fetch(`/api/countries/${countryId}/cities`, {
                            method: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            }
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            return response.json();
                        })
                        .then(cities => {
                            citySelect.innerHTML = '<option value="">Select City</option>';
                            cities.forEach(city => {
                                const option = document.createElement('option');
                                option.value = city.id;
                                option.textContent = city.name;
                                option.setAttribute('data-country-id', city.country_id);
                                citySelect.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching cities:', error);
                            citySelect.innerHTML = '<option value="">Select City</option><option value="">Error loading cities</option>';
                        });
                    }
                });
            }
    
            // Dropzone functionality
            const dropzone = document.getElementById('proof-dropzone');
            const fileInput = document.getElementById('proof_of_existence');
    
            if (dropzone && fileInput) {
                dropzone.addEventListener('click', () => fileInput.click());
                
                dropzone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropzone.classList.add('active');
                });
                
                dropzone.addEventListener('dragleave', () => {
                    dropzone.classList.remove('active');
                });
                
                dropzone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('active');
                    fileInput.files = e.dataTransfer.files;
                    fileInput.dispatchEvent(new Event('change'));
                });
                
                fileInput.addEventListener('change', () => {
                    if (fileInput.files.length > 0) {
                        dropzone.querySelector('p').textContent = fileInput.files[0].name;
                    } else {
                        dropzone.querySelector('p').textContent = 'Drag & drop files here or click to browse';
                    }
                });
            }
    
            // Update UI based on current step
            function updateUI() {
                formSteps.forEach((step, index) => {
                    const stepNum = index + 1;
                    step.classList.remove('active');
                    if (stepNum === currentStep) {
                        setTimeout(() => {
                            step.classList.add('active');
                        }, 10);
                    }
                });
    
                stepIndicators.forEach((indicator, index) => {
                    const stepNum = index + 1;
                    indicator.classList.remove('active', 'completed');
                    
                    if (stepNum === currentStep) {
                        indicator.classList.add('active');
                    } else if (stepNum < currentStep) {
                        indicator.classList.add('completed');
                        indicator.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
                    } else {
                        indicator.textContent = stepNum;
                    }
                });
    
                const progress = (currentStep / totalSteps) * 100;
                progressLines.forEach((line, index) => {
                    if (index === 0) {
                        line.style.width = Math.min(progress, 50) + '%';
                    } else {
                        line.style.width = Math.max(0, progress - 50) + '%';
                    }
                });
                
                sidebarProgress.style.width = progress + '%';
                progressText.textContent = Math.round(progress) + '%';
                stepInfo.textContent = `Step ${currentStep} of ${totalSteps}`;
    
                prevBtn.style.display = currentStep > 1 ? 'block' : 'none';
                nextBtn.style.display = currentStep < totalSteps ? 'block' : 'none';
                submitBtn.style.display = currentStep === totalSteps ? 'block' : 'none';
            }
    
            // Validate current step
            function validateCurrentStep() {
                const currentStepEl = document.getElementById(`step-${currentStep}`);
                const requiredInputs = currentStepEl.querySelectorAll('[required]');
                let errors = [];
    
                // Clear existing field errors
                clearFieldErrors(currentStepEl);
    
                // Step 1: Organization Details
                if (currentStep === 1) {
                    const name = currentStepEl.querySelector('[name="name"]');
                    const description = currentStepEl.querySelector('[name="description"]');
                    const email = currentStepEl.querySelector('[name="email"]');
                    const phoneNumber = currentStepEl.querySelector('[name="phone_number"]');
                    const website = currentStepEl.querySelector('[name="website"]');
                    const countryId = currentStepEl.querySelector('[name="country_id"]');
                    const cityId = currentStepEl.querySelector('[name="city_id"]');
                    const address = currentStepEl.querySelector('[name="address"]');
                    const organizationCategoryId = currentStepEl.querySelector('[name="organization_category_id"]');
                    const establishedYear = currentStepEl.querySelector('[name="established_year"]');
                    const establishedMonth = currentStepEl.querySelector('[name="established_month"]');
                    const establishedDay = currentStepEl.querySelector('[name="established_day"]');
                    const employeeCount = currentStepEl.querySelector('[name="employee_count"]');
                    const facebookUrl = currentStepEl.querySelector('[name="facebook_url"]');
                    const twitterUrl = currentStepEl.querySelector('[name="twitter_url"]');
                    const linkedinUrl = currentStepEl.querySelector('[name="linkedin_url"]');
                    const instagramUrl = currentStepEl.querySelector('[name="instagram_url"]');
                    const latitude = currentStepEl.querySelector('[name="latitude"]');
                    const longitude = currentStepEl.querySelector('[name="longitude"]');
    
                    // Organization Name
                    if (!name.value.trim()) {
                        errors.push({ field: name, message: 'Organization name is required.' });
                    } else if (name.value.length > 255) {
                        errors.push({ field: name, message: 'Organization name must not exceed 255 characters.' });
                    }
    
                    // Description
                    if (!description.value.trim()) {
                        errors.push({ field: description, message: 'Organization description is required.' });
                    } else if (description.value.length < 50) {
                        errors.push({ field: description, message: 'Description must be at least 50 characters.' });
                    }
    
                    // Email
                    if (!email.value.trim()) {
                        errors.push({ field: email, message: 'Email address is required.' });
                    } else if (!isValidEmail(email.value)) {
                        errors.push({ field: email, message: 'Please enter a valid email address.' });
                    } else if (email.value.length > 100) {
                        errors.push({ field: email, message: 'Email address must not exceed 100 characters.' });
                    }
    
                    // Phone Number
                    if (!phoneNumber.value.trim()) {
                        errors.push({ field: phoneNumber, message: 'Phone number is required.' });
                    } else if (!/^[\+]?[0-9\s\-\(\)]+$/.test(phoneNumber.value)) {
                        errors.push({ field: phoneNumber, message: 'Please enter a valid phone number.' });
                    } else if (phoneNumber.value.length > 20) {
                        errors.push({ field: phoneNumber, message: 'Phone number must not exceed 20 characters.' });
                    }
    
                    // Website
                    if (website.value && !isValidUrl(website.value)) {
                        errors.push({ field: website, message: 'Please enter a valid URL.' });
                    }
    
                    // Country and City
                    if (!countryId.value) {
                        errors.push({ field: countryId, message: 'Country is required.' });
                    }
                    if (!cityId.value) {
                        errors.push({ field: cityId, message: 'City is required.' });
                    }
    
                    // Address
                    if (!address.value.trim()) {
                        errors.push({ field: address, message: 'Address is required.' });
                    }
    
                    // Organization Category
                    if (!organizationCategoryId.value) {
                        errors.push({ field: organizationCategoryId, message: 'Organization category is required.' });
                    }
    
                    // Date of Establishment
                    if (!establishedYear.value || !establishedMonth.value || !establishedDay.value) {
                        errors.push({ field: establishedYear, message: 'Complete date of establishment is required.' });
                    } else {
                        const year = parseInt(establishedYear.value);
                        const month = parseInt(establishedMonth.value);
                        const day = parseInt(establishedDay.value);
                        const currentYear = new Date().getFullYear();
                        if (year < 1800 || year > currentYear) {
                            errors.push({ field: establishedYear, message: `Year must be between 1800 and ${currentYear}.` });
                        }
                        if (month < 1 || month > 12) {
                            errors.push({ field: establishedMonth, message: 'Invalid month.' });
                        }
                        if (day < 1 || day > 31) {
                            errors.push({ field: establishedDay, message: 'Invalid day.' });
                        }
                    }
    
                    // Employee Count
                    if (employeeCount.value && employeeCount.value < 0) {
                        errors.push({ field: employeeCount, message: 'Employee count cannot be negative.' });
                    }
    
                    // Social Media URLs
                    if (facebookUrl.value && !isValidUrl(facebookUrl.value)) {
                        errors.push({ field: facebookUrl, message: 'Please enter a valid Facebook URL.' });
                    }
                    if (twitterUrl.value && !isValidUrl(twitterUrl.value)) {
                        errors.push({ field: twitterUrl, message: 'Please enter a valid Twitter URL.' });
                    }
                    if (linkedinUrl.value && !isValidUrl(linkedinUrl.value)) {
                        errors.push({ field: linkedinUrl, message: 'Please enter a valid LinkedIn URL.' });
                    }
                    if (instagramUrl.value && !isValidUrl(instagramUrl.value)) {
                        errors.push({ field: instagramUrl, message: 'Please enter a valid Instagram URL.' });
                    }
    
                    // Location Coordinates
                    if (latitude.value) {
                        const lat = parseFloat(latitude.value);
                        if (lat < -90 || lat > 90) {
                            errors.push({ field: latitude, message: 'Latitude must be between -90 and 90.' });
                        }
                    }
                    if (longitude.value) {
                        const lon = parseFloat(longitude.value);
                        if (lon < -180 || lon > 180) {
                            errors.push({ field: longitude, message: 'Longitude must be between -180 and 180.' });
                        }
                    }
                }
    
                // Step 2: Engagement Areas
                if (currentStep === 2) {
                    const engagementAreas = currentStepEl.querySelectorAll('[name="engagement_areas[]"]:checked');
                    if (engagementAreas.length === 0) {
                        errors.push({ field: currentStepEl.querySelector('[name="engagement_areas[]"]'), message: 'Please select at least one area of engagement.' });
                    }
                }
    
                // Step 3: Survey & Documents
                if (currentStep === 3) {
                    const volunteersEngaged = currentStepEl.querySelector('[name="volunteers_engaged"]');
                    const volunteersMale = currentStepEl.querySelector('[name="volunteers_male"]');
                    const volunteersFemale = currentStepEl.querySelector('[name="volunteers_female"]');
                    const peopleServedPerYear = currentStepEl.querySelector('[name="people_served_per_year"]');
                    const averageVolunteerHours = currentStepEl.querySelector('[name="average_volunteer_hours"]');
                    const logo = currentStepEl.querySelector('[name="logo"]');
                    const proofOfExistence = currentStepEl.querySelector('[name="proof_of_existence"]');
                    const termsAccepted = currentStepEl.querySelector('[name="terms_accepted"]:checked');
    
                    // Volunteer Information
                    if (!volunteersEngaged.value || volunteersEngaged.value < 0) {
                        errors.push({ field: volunteersEngaged, message: 'Total volunteers engaged is required and cannot be negative.' });
                    }
                    if (!volunteersMale.value || volunteersMale.value < 0) {
                        errors.push({ field: volunteersMale, message: 'Number of male volunteers is required and cannot be negative.' });
                    }
                    if (!volunteersFemale.value || volunteersFemale.value < 0) {
                        errors.push({ field: volunteersFemale, message: 'Number of female volunteers is required and cannot be negative.' });
                    }
                    if (!peopleServedPerYear.value || peopleServedPerYear.value < 0) {
                        errors.push({ field: peopleServedPerYear, message: 'Number of people served per year is required and cannot be negative.' });
                    }
                    if (!averageVolunteerHours.value || averageVolunteerHours.value < 0) {
                        errors.push({ field: averageVolunteerHours, message: 'Average volunteer hours is required and cannot be negative.' });
                    }
    
                    // Logo
                    if (logo.files.length > 0) {
                        const file = logo.files[0];
                        const allowedMimes = ['image/jpeg', 'image/png', 'image/svg+xml'];
                        if (!allowedMimes.includes(file.type)) {
                            errors.push({ field: logo, message: 'Logo must be a JPEG, PNG, or SVG file.' });
                        }
                        if (file.size > 2 * 1024 * 1024) { // 2MB
                            errors.push({ field: logo, message: 'Logo file size must not exceed 2MB.' });
                        }
                    }
    
                    // Proof of Existence
                    if (!proofOfExistence.files.length) {
                        errors.push({ field: proofOfExistence, message: 'Proof of existence document is required.' });
                    } else {
                        const file = proofOfExistence.files[0];
                        const allowedMimes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png'];
                        if (!allowedMimes.includes(file.type)) {
                            errors.push({ field: proofOfExistence, message: 'Proof of existence must be a PDF, DOC, DOCX, JPG, or PNG file.' });
                        }
                        if (file.size > 5 * 1024 * 1024) { // 5MB
                            errors.push({ field: proofOfExistence, message: 'Proof document file size must not exceed 5MB.' });
                        }
                    }
    
                    // Terms Accepted
                    if (!termsAccepted) {
                        errors.push({ field: currentStepEl.querySelector('[name="terms_accepted"]'), message: 'You must accept the terms and conditions to proceed.' });
                    }
                }
    
                // Display errors
                if (errors.length > 0) {
                    displayFieldErrors(errors);
                    showError('Please correct the errors below.');
                    return false;
                }
    
                return true;
            }
    
            function isValidEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }
    
            function isValidUrl(url) {
                try {
                    new URL(url);
                    return true;
                } catch (e) {
                    return false;
                }
            }
    
            function clearFieldErrors(stepElement) {
                stepElement.querySelectorAll('.field-error').forEach(el => el.remove());
                stepElement.querySelectorAll('.border-red-500').forEach(el => {
                    el.classList.remove('border-red-500');
                    el.classList.add('border-gray-300');
                });
            }
    
            function displayFieldErrors(errors) {
                errors.forEach(error => {
                    const field = error.field;
                    if (field) {
                        field.classList.remove('border-gray-300');
                        field.classList.add('border-red-500');
                        
                        const errorEl = document.createElement('p');
                        errorEl.className = 'field-error text-red-500 text-xs mt-1';
                        errorEl.textContent = error.message;
                        
                        if (field.nextSibling) {
                            field.parentNode.insertBefore(errorEl, field.nextSibling);
                        } else {
                            field.parentNode.appendChild(errorEl);
                        }
                    }
                });
    
                // Focus and scroll to the first error
                if (errors.length > 0 && errors[0].field) {
                    errors[0].field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    errors[0].field.focus();
                }
            }
    
            function showError(message) {
                const existingError = document.querySelector('.error-message:not([class*="mx-4"])');
                if (existingError) {
                    existingError.remove();
                }
    
                const errorEl = document.createElement('div');
                errorEl.className = 'error-message bg-red-50 border border-red-200 rounded-lg p-3 mb-4 fade-in';
                errorEl.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-medium text-red-800">${message}</p>
                    </div>
                `;
                
                const currentStepEl = document.getElementById(`step-${currentStep}`);
                currentStepEl.insertBefore(errorEl, currentStepEl.firstChild.nextSibling);
                
                setTimeout(() => {
                    if (errorEl && errorEl.parentNode) {
                        errorEl.remove();
                    }
                }, 5000);
            }
    
            function showSuccess(message) {
                const successEl = document.createElement('div');
                successEl.className = 'success-message bg-green-50 border border-green-200 rounded-lg p-3 mb-4 fade-in';
                successEl.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-medium text-green-800">${message}</p>
                    </div>
                `;
                
                const currentStepEl = document.getElementById(`step-${currentStep}`);
                currentStepEl.insertBefore(successEl, currentStepEl.firstChild.nextSibling);
            }
    
            // Navigation event listeners
            nextBtn.addEventListener('click', function() {
                if (validateCurrentStep()) {
                    if (currentStep < totalSteps) {
                        currentStep++;
                        updateUI();
                        saveProgress();
                    }
                }
            });
    
            prevBtn.addEventListener('click', function() {
                if (currentStep > 1) {
                    currentStep--;
                    updateUI();
                }
            });
    
            backBtns.forEach((btn) => {
                btn.addEventListener('click', function() {
                    if (currentStep > 1) {
                        currentStep--;
                        updateUI();
                    }
                });
            });
    
            // Form submission handlers
            submitBtn.addEventListener('click', function(e) {
                e.preventDefault();
                handleFormSubmission();
            });
    
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                handleFormSubmission();
            });
    
            function handleFormSubmission() {
                if (!validateCurrentStep()) {
                    return;
                }
    
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Submitting...
                `;
                submitBtn.disabled = true;
    
                const formData = new FormData(form);
                
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(errorData => {
                            throw { isHttpError: true, status: response.status, data: errorData };
                        }).catch(() => {
                            throw { isHttpError: true, status: response.status, data: null };
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        try {
                            sessionStorage.removeItem('registration_progress');
                        } catch (e) {
                            console.warn('Could not clear saved progress:', e);
                        }
                        showSuccess(data.message || 'Registration successful!');
                        
                        setTimeout(() => {
                            window.location.href = data.redirect_url || '/dashboard';
                        }, 2000);
                    } else {
                        if (data.errors) {
                            displayServerErrors(data.errors);
                            let errorMessages = [];
                            Object.values(data.errors).forEach(errorArray => {
                                if (Array.isArray(errorArray)) {
                                    errorMessages = errorMessages.concat(errorArray);
                                } else {
                                    errorMessages.push(errorArray);
                                }
                            });
                            showError(errorMessages[0] || 'Please correct the errors below.');
                        } else {
                            showError(data.message || 'Registration failed. Please try again.');
                        }
                        resetSubmitButton();
                    }
                })
                .catch(error => {
                    console.error('Registration error:', error);
                    
                    if (error.isHttpError && error.data) {
                        if (error.data.errors) {
                            displayServerErrors(error.data.errors);
                            let errorMessages = [];
                            Object.values(error.data.errors).forEach(errorArray => {
                                if (Array.isArray(errorArray)) {
                                    errorMessages = errorMessages.concat(errorArray);
                                } else {
                                    errorMessages.push(errorArray);
                                }
                            });
                            showError(errorMessages[0] || 'Please correct the errors below.');
                        } else {
                            showError(error.data.message || `Registration failed (${error.status}). Please try again.`);
                        }
                    } else if (error.isHttpError) {
                        showError(`Registration failed (${error.status}). Please try again.`);
                    } else {
                        showError('Network error. Please check your connection and try again.');
                    }
                    
                    resetSubmitButton();
                });
            }
    
            function resetSubmitButton() {
                submitBtn.innerHTML = 'Complete Registration';
                submitBtn.disabled = false;
            }
    
            function displayServerErrors(errors) {
                const formattedErrors = Object.keys(errors).map(fieldName => {
                    const field = form.querySelector(`[name="${fieldName}"]`);
                    const errorMessages = Array.isArray(errors[fieldName]) ? errors[fieldName] : [errors[fieldName]];
                    return { field, message: errorMessages[0] };
                }).filter(error => error.field);
    
                displayFieldErrors(formattedErrors);
    
                // Navigate to the step containing the first error
                const firstErrorField = form.querySelector('.border-red-500');
                if (firstErrorField) {
                    for (let step = 1; step <= totalSteps; step++) {
                        const stepElement = document.getElementById(`step-${step}`);
                        if (stepElement && stepElement.contains(firstErrorField)) {
                            currentStep = step;
                            updateUI();
                            setTimeout(() => {
                                firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                try {
                                    firstErrorField.focus();
                                } catch (e) {
                                    console.log('Could not focus on field:', e);
                                }
                            }, 300);
                            break;
                        }
                    }
                }
            }
    
            function saveProgress() {
                const formData = new FormData(form);
                const data = {};
                for (let [key, value] of formData.entries()) {
                    if (data[key]) {
                        if (Array.isArray(data[key])) {
                            data[key].push(value);
                        } else {
                            data[key] = [data[key], value];
                        }
                    } else {
                        data[key] = value;
                    }
                }
                
                try {
                    sessionStorage.setItem('registration_progress', JSON.stringify({
                        step: currentStep,
                        data: data,
                        timestamp: new Date().toISOString()
                    }));
                } catch (e) {
                    console.warn('Could not save progress:', e);
                }
            }
    
            function loadProgress() {
                try {
                    const saved = sessionStorage.getItem('registration_progress');
                    if (saved) {
                        const progress = JSON.parse(saved);
                        
                        Object.entries(progress.data).forEach(([name, value]) => {
                            const input = form.querySelector(`[name="${name}"]`);
                            if (input) {
                                if (input.type === 'checkbox' || input.type === 'radio') {
                                    if (Array.isArray(value)) {
                                        value.forEach(v => {
                                            const specificInput = form.querySelector(`[name="${name}"][value="${v}"]`);
                                            if (specificInput) specificInput.checked = true;
                                        });
                                    } else {
                                        const specificInput = form.querySelector(`[name="${name}"][value="${value}"]`);
                                        if (specificInput) specificInput.checked = true;
                                    }
                                } else {
                                    input.value = value;
                                }
                            }
                        });
                        
                        if (progress.step > 1) {
                            currentStep = progress.step;
                            updateUI();
                        }
                    }
                } catch (e) {
                    console.warn('Could not load progress:', e);
                }
            }
    
            function handleServerSideErrors() {
                const errorElements = document.querySelectorAll('.text-red-500, .border-red-500');
                
                if (errorElements.length > 0) {
                    let errorStep = 1;
                    
                    for (let step = 1; step <= totalSteps; step++) {
                        const stepElement = document.getElementById(`step-${step}`);
                        const stepErrors = stepElement.querySelectorAll('.text-red-500, .border-red-500');
                        
                        if (stepErrors.length > 0) {
                            errorStep = step;
                            break;
                        }
                    }
                    
                    currentStep = errorStep;
                    updateUI();
                    
                    setTimeout(() => {
                        const firstError = document.querySelector('.text-red-500');
                        if (firstError) {
                            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }, 100);
                }
            }
    
            // Remote validation for organization name
            const nameInput = form.querySelector('[name="name"]');
            if (nameInput) {
                let nameCheckTimeout;
                nameInput.addEventListener('input', function() {
                    clearTimeout(nameCheckTimeout);
                    const name = this.value.trim();
                    
                    if (name) {
                        nameCheckTimeout = setTimeout(() => {
                            checkOrganizationNameAvailability(name);
                        }, 500);
                    } else {
                        const parent = nameInput.parentElement;
                        const existingFeedback = parent.querySelector('#name-feedback');
                        if (existingFeedback) {
                            existingFeedback.remove();
                        }
                    }
                });
            }
    
            function checkOrganizationNameAvailability(name) {
                fetch('{{ route('register.check-organization-name') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ name: name })
                })
                .then(response => response.json())
                .then(data => {
                    const nameInput = form.querySelector('[name="name"]');
                    const parent = nameInput.parentElement;
                    
                    const existingFeedback = parent.querySelector('#name-feedback');
                    if (existingFeedback) {
                        existingFeedback.remove();
                    }
                    
                    const feedback = document.createElement('p');
                    feedback.id = 'name-feedback';
                    feedback.className = 'text-xs mt-1';
                    
                    if (data.available) {
                        feedback.className += ' text-green-600';
                        feedback.innerHTML = '✓ Organization name is available';
                    } else {
                        feedback.className += ' text-red-600';
                        feedback.innerHTML = '✗ This organization name is already registered';
                    }
                    
                    parent.appendChild(feedback);
                })
                .catch(error => {
                    console.error('Organization name check error:', error);
                });
            }
    
            // Remote validation for organization email
            const emailInput = form.querySelector('[name="email"]');
            if (emailInput) {
                let emailCheckTimeout;
                emailInput.addEventListener('input', function() {
                    clearTimeout(emailCheckTimeout);
                    const email = this.value.trim();
                    
                    const existingFeedback = this.parentElement.querySelector('#email-feedback');
                    if (existingFeedback) {
                        existingFeedback.remove();
                    }
                    
                    if (email && isValidEmail(email)) {
                        emailCheckTimeout = setTimeout(() => {
                            checkOrganizationEmailAvailability(email);
                        }, 500);
                    }
                });
            }
    
            function checkOrganizationEmailAvailability(email) {
                fetch('{{ route('register.check-organization-email') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => response.json())
                .then(data => {
                    const emailInput = form.querySelector('[name="email"]');
                    const parent = emailInput.parentElement;
                    
                    const existingFeedback = parent.querySelector('#email-feedback');
                    if (existingFeedback) {
                        existingFeedback.remove();
                    }
                    
                    const feedback = document.createElement('p');
                    feedback.id = 'email-feedback';
                    feedback.className = 'text-xs mt-1';
                    
                    if (data.available) {
                        feedback.className += ' text-green-600';
                        feedback.innerHTML = '✓ Email address is available';
                    } else {
                        feedback.className += ' text-red-600';
                        feedback.innerHTML = '✗ This email address is already registered';
                    }
                    
                    parent.appendChild(feedback);
                })
                .catch(error => {
                    console.error('Organization email check error:', error);
                    const emailInput = form.querySelector('[name="email"]');
                    const parent = emailInput.parentElement;
                    
                    const feedback = document.createElement('p');
                    feedback.id = 'email-feedback';
                    feedback.className = 'text-xs mt-1 text-red-600';
                    feedback.innerHTML = '✗ Error checking email availability';
                    parent.appendChild(feedback);
                });
            }
    
            // Initialize form
            loadProgress();
            handleServerSideErrors();
            updateUI();
    
            // Autosave on input change
            form.addEventListener('input', saveProgress);
            form.addEventListener('change', saveProgress);
    
            // Prevent accidental navigation away
            window.addEventListener('beforeunload', function(e) {
                const savedProgress = sessionStorage.getItem('registration_progress');
                if (savedProgress && currentStep < totalSteps) {
                    e.preventDefault();
                    e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                }
            });
        });
    </script>