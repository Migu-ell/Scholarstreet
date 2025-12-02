@extends('layouts.admin')

@section('title','Compose Notification - ScholarStreet')

@section('content')
<div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <div class="breadcrumb-modern mb-6 text-sm">
        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-red-600 transition">Dashboard</a>
        <span class="text-gray-400 mx-2">/</span>
        <a href="{{ route('notifications.index') }}" class="text-gray-600 hover:text-red-600 transition">Notifications</a>
        <span class="text-gray-400 mx-2">/</span>
        <span class="text-gray-900 font-semibold">Compose</span>
    </div>

    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center gap-4 mb-3">
            <div class="bg-red-100 p-3 rounded-lg">
                <i class="fas fa-envelope text-red-600 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Compose Notification</h1>
                <p class="text-gray-600 mt-1 text-sm">Send announcements to scholars via Email and/or SMS</p>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3 animate-pulse">
            <i class="fas fa-check-circle text-green-600 text-xl"></i>
            <span class="text-green-700 font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-red-600 text-xl"></i>
            <span class="text-red-700 font-medium">{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center gap-2 mb-3">
                <i class="fas fa-exclamation-circle text-red-600 text-xl"></i>
                <strong class="text-red-700">Please fix the following errors:</strong>
            </div>
            <ul class="list-disc list-inside text-red-700 text-sm space-y-1 ml-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Form Container -->
    <div class="max-w-4xl mx-auto px-4 py-8">
        <form action="{{ route('notifications.store') }}" method="POST" class="space-y-8" id="notificationForm">
            @csrf
            <input type="hidden" name="send_immediately" value="1">
            
            <!-- Message Composition Section -->
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-red-50 to-transparent px-8 py-8 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="bg-red-100 p-2.5 rounded-lg">
                            <i class="fas fa-pen-fancy text-red-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Message Details</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Compose your notification message</p>
                        </div>
                    </div>
                </div>
                
                <div class="px-8 py-8 space-y-6">
                    <!-- Subject Field -->
                    <div class="pb-4">
                        <label for="subject" class="block text-sm font-semibold text-gray-900 mb-3">
                            Subject <span class="text-red-600">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="subject" 
                                name="subject" 
                                maxlength="120" 
                                value="{{ old('subject') }}" 
                                required 
                                placeholder="e.g., Scholarship Payment Ready"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition bg-white text-gray-900 placeholder-gray-400"
                            >
                            <span class="absolute right-4 top-3.5 text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                <span id="subject-count">0</span>/120
                            </span>
                        </div>
                        @error('subject')<span class="text-red-600 text-xs mt-2 inline-block">{{ $message }}</span>@enderror
                    </div>
                    
                    <!-- Message Field -->
                    <div class="pb-4">
                        <div class="flex justify-between items-center mb-3">
                            <label for="message" class="block text-sm font-semibold text-gray-900">
                                Message <span class="text-red-600">*</span>
                            </label>
                            <div class="text-xs text-gray-600 space-x-3">
                                <span><i class="fas fa-font text-gray-400 mr-1"></i>Characters: <strong id="char-count" class="text-gray-900">0</strong></span>
                                <span id="sms-info" class="hidden"><i class="fas fa-mobile-alt text-gray-400 mr-1"></i>Segments: <strong id="sms-count" class="text-gray-900">0</strong></span>
                            </div>
                        </div>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="10" 
                            required 
                            placeholder="Compose your message here... (Consider using templates below for quick start)"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition bg-white text-gray-900 placeholder-gray-400 resize-none"
                        >{{ old('message') }}</textarea>
                        @error('message')<span class="text-red-600 text-xs mt-2 inline-block">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
            
            <!-- Recipients Section -->
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-transparent px-8 py-8 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-100 p-2.5 rounded-lg">
                            <i class="fas fa-users text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Recipients</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Choose who to send this notification to</p>
                        </div>
                    </div>
                </div>
                
                <div class="px-8 py-8 space-y-6">
                    <!-- Two-column grid for recipients and method -->
                    <div class="grid md:grid-cols-2 gap-6 pb-4">
                        <div>
                            <label for="recipient_type" class="block text-sm font-semibold text-gray-900 mb-3">
                                Send To <span class="text-red-600">*</span>
                                <span id="totalRecipientCount" class="ml-2 px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-bold rounded-full"></span>
                            </label>
                            <select 
                                id="recipient_type" 
                                name="recipient_type" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white text-gray-900"
                            >
                                <option value="all_active">All Active Scholars</option>
                                <option value="all_graduated">All Graduated Scholars</option>
                                <option value="all_inactive">All Inactive/Suspended</option>
                                <option value="all_scholars">All Scholars</option>
                                <option value="by_scholarship">Filter by Scholarship Type</option>
                                <option value="specific">Select Specific Individuals</option>
                            </select>
                            <!-- Hidden container for actual recipient IDs -->
                            <div id="recipientIdsContainer"></div>
                        </div>
                        
                        <div>
                            <label for="send_method" class="block text-sm font-semibold text-gray-900 mb-3">
                                Send Via <span class="text-red-600">*</span>
                            </label>
                            <select 
                                id="send_method" 
                                name="type" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white text-gray-900"
                            >
                                <option value="email">📧 Email Only</option>
                                <option value="sms">📱 SMS Only</option>
                                <option value="both">📧 Both Email & SMS</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Scholarship Type Filter -->
                    <div id="scholarshipTypeFilter" class="hidden pt-6 border-t border-gray-200">
                        <div class="mb-4">
                            <label class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                                <i class="fas fa-filter text-blue-600"></i>Select Scholarship Type(s)
                            </label>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach(config('scholarships.types') as $type)
                                <label class="flex items-center gap-2 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg cursor-pointer border border-blue-200 transition">
                                    <input type="checkbox" name="scholarship_types[]" value="{{ $type }}" class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                                    <span class="text-sm font-medium text-gray-700">{{ $type }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Individual Scholar Selection -->
                    <div id="scholarSelector" class="hidden pt-6 border-t border-gray-200">
                        <div class="mb-4">
                            <label class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                                <i class="fas fa-user-check text-green-600"></i>Individual Scholar Selection
                            </label>
                        </div>
                        
                        <input 
                            type="text" 
                            id="scholarSearch" 
                            placeholder="Search by name, ID, or email..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition mb-4 text-gray-900 placeholder-gray-400"
                        >
                        
                        <div class="grid md:grid-cols-2 gap-3 mb-4">
                            <select id="statusFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm bg-white text-gray-900">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="graduated">Graduated</option>
                                <option value="suspended">Suspended</option>
                            </select>
                            <select id="typeFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm bg-white text-gray-900">
                                <option value="">All Scholarship Types</option>
                                @foreach(config('scholarships.types') as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="max-h-80 overflow-y-auto space-y-1 bg-gray-50 border border-gray-300 rounded-lg p-3 mb-4">
                            @foreach(\App\Models\Scholar::orderBy('first_name')->get() as $scholar)
                                <label 
                                    class="flex items-center gap-3 p-3 hover:bg-green-100 rounded-lg cursor-pointer scholar-item transition" 
                                    data-status="{{ $scholar->status }}" 
                                    data-type="{{ $scholar->scholarship_type }}"
                                    data-search="{{ strtolower($scholar->first_name . ' ' . $scholar->last_name . ' ' . $scholar->student_id . ' ' . $scholar->email) }}"
                                >
                                    <input type="checkbox" name="scholar_ids[]" value="{{ $scholar->id }}" class="scholar-checkbox w-4 h-4 text-green-600 border-gray-300 rounded">
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-semibold text-gray-900">{{ $scholar->full_name }}</div>
                                        <div class="text-xs text-gray-600 flex items-center gap-2 mt-1">
                                            <span>{{ $scholar->student_id }}</span>
                                            <span>•</span>
                                            <span>{{ $scholar->scholarship_type ?? 'N/A' }}</span>
                                            <span class="ml-auto px-2.5 py-1 rounded text-xs font-semibold
                                                @if($scholar->status === 'active') bg-green-100 text-green-700
                                                @elseif($scholar->status === 'graduated') bg-blue-100 text-blue-700
                                                @else bg-amber-100 text-amber-700 @endif">
                                                {{ ucfirst($scholar->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        
                        <div class="flex flex-wrap gap-2 justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <div class="flex gap-2">
                                <button type="button" onclick="selectAllScholars()" class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition">
                                    <i class="fas fa-check-double mr-2"></i>Select All
                                </button>
                                <button type="button" onclick="deselectAllScholars()" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-times mr-2"></i>Deselect All
                                </button>
                            </div>
                            <span class="text-sm font-semibold text-gray-700">Selected: <span id="selectedCount" class="text-green-600">0</span></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Message Templates Section -->
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-transparent px-8 py-6 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="bg-purple-100 p-2.5 rounded-lg">
                            <i class="fas fa-file-lines text-purple-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Message Templates</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Quick start with pre-written templates</p>
                        </div>
                    </div>
                </div>
                
                <div class="px-8 py-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <button 
                            type="button" 
                            onclick="useTemplate('payment')" 
                            class="group p-6 border border-gray-200 rounded-xl hover:border-red-300 hover:bg-red-50 transition duration-200 text-left"
                        >
                            <div class="text-3xl font-bold text-red-600 mb-3">
                                <svg class="w-8 h-8 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1.5C6.204 1.5 1.5 6.204 1.5 12c0 5.796 4.704 10.5 10.5 10.5s10.5-4.704 10.5-10.5c0-5.796-4.704-10.5-10.5-10.5zm0 1.5c4.968 0 9 4.032 9 9s-4.032 9-9 9-9-4.032-9-9 4.032-9 9-9zm2.25 6.75h-1.5v3.75h1.5v-3.75zm-4.5 0h1.5v3.75h-1.5v-3.75zm2.25 5.25h-1.5v1.5h1.5v-1.5z"/></svg>
                            </div>
                            <div class="font-semibold text-gray-900 text-sm mb-1">Payment Ready</div>
                            <p class="text-xs text-gray-600">For payment pickup notifications</p>
                        </button>
                        
                        <button 
                            type="button" 
                            onclick="useTemplate('deadline')" 
                            class="group p-6 border border-gray-200 rounded-xl hover:border-orange-300 hover:bg-orange-50 transition duration-200 text-left"
                        >
                            <div class="text-3xl font-bold text-orange-600 mb-3">
                                <svg class="w-8 h-8 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                            </div>
                            <div class="font-semibold text-gray-900 text-sm mb-1">Deadline Reminder</div>
                            <p class="text-xs text-gray-600">Remind about important deadlines</p>
                        </button>
                        
                        <button 
                            type="button" 
                            onclick="useTemplate('document')" 
                            class="group p-6 border border-gray-200 rounded-xl hover:border-blue-300 hover:bg-blue-50 transition duration-200 text-left"
                        >
                            <div class="text-3xl font-bold text-blue-600 mb-3">
                                <svg class="w-8 h-8 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"/></svg>
                            </div>
                            <div class="font-semibold text-gray-900 text-sm mb-1">Document Required</div>
                            <p class="text-xs text-gray-600">Request required documents</p>
                        </button>
                        
                        <button 
                            type="button" 
                            onclick="useTemplate('status')" 
                            class="group p-6 border border-gray-200 rounded-xl hover:border-purple-300 hover:bg-purple-50 transition duration-200 text-left"
                        >
                            <div class="text-3xl font-bold text-purple-600 mb-3">
                                <svg class="w-8 h-8 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                            </div>
                            <div class="font-semibold text-gray-900 text-sm mb-1">Status Update</div>
                            <p class="text-xs text-gray-600">Update on application status</p>
                        </button>
                        
                        <button 
                            type="button" 
                            onclick="useTemplate('visit')" 
                            class="group p-6 border border-gray-200 rounded-xl hover:border-indigo-300 hover:bg-indigo-50 transition duration-200 text-left"
                        >
                            <div class="text-3xl font-bold text-indigo-600 mb-3">
                                <svg class="w-8 h-8 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                            </div>
                            <div class="font-semibold text-gray-900 text-sm mb-1">Office Visit</div>
                            <p class="text-xs text-gray-600">Request office visit</p>
                        </button>
                        
                        <button 
                            type="button" 
                            onclick="useTemplate('congrats')" 
                            class="group p-6 border border-gray-200 rounded-xl hover:border-green-300 hover:bg-green-50 transition duration-200 text-left"
                        >
                            <div class="text-3xl font-bold text-green-600 mb-3">
                                <svg class="w-8 h-8 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <div class="font-semibold text-gray-900 text-sm mb-1">Congratulations</div>
                            <p class="text-xs text-gray-600">Celebrate achievements</p>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Live Preview Section -->
            <div id="live-preview" class="hidden bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-amber-50 to-transparent px-8 py-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="bg-amber-100 p-2.5 rounded-lg">
                                <i class="fas fa-eye text-amber-600 text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Live Preview</h3>
                                <p class="text-sm text-gray-600 mt-0.5">See how your message will look</p>
                            </div>
                        </div>
                        <button 
                            type="button" 
                            onclick="togglePreview()" 
                            class="text-gray-400 hover:text-gray-600 transition"
                        >
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>
                </div>
                
                <div class="px-8 py-8">
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <div class="mb-4">
                            <div class="text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Subject</div>
                            <p class="font-bold text-gray-900 text-base" id="preview-subject">-</p>
                        </div>
                        <div class="pt-4 border-t border-gray-300">
                            <div class="text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Message</div>
                            <p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed" id="preview-message">-</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Toggle Preview Button -->
            <button 
                type="button" 
                id="toggle-preview" 
                onclick="togglePreview()" 
                class="px-4 py-2.5 text-red-600 hover:text-red-700 font-semibold text-sm flex items-center gap-2 hover:bg-red-50 rounded-lg transition"
            >
                <i class="fas fa-eye"></i>Show Live Preview
            </button>
            
            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-3 pt-8 border-t border-gray-200">
                <button 
                    type="submit" 
                    class="px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 active:scale-95 transition duration-200 flex items-center gap-2 shadow-sm"
                >
                    <i class="fas fa-paper-plane"></i>Send Notification
                </button>
                <a 
                    href="{{ route('notifications.index') }}" 
                    class="px-6 py-3 bg-gray-200 text-gray-900 font-semibold rounded-lg hover:bg-gray-300 transition duration-200 flex items-center gap-2"
                >
                    <i class="fas fa-arrow-left"></i>Cancel
                </a>
                <button 
                    type="button" 
                    onclick="checkSMSBalance()" 
                    class="px-6 py-3 bg-gray-100 text-gray-900 font-semibold rounded-lg hover:bg-gray-200 transition duration-200 flex items-center gap-2 border border-gray-300"
                >
                    <i class="fas fa-mobile-alt"></i>Check SMS Balance
                </button>
            </div>
        </form>
    </div>
</div>


<!-- Improved Styles -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    /* Smooth transitions */
    .transition {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Focus states for inputs */
    select:focus,
    textarea:focus,
    input[type="text"]:focus,
    input[type="email"]:focus {
        outline: none;
    }
    
    /* Scrollbar styling for scholar list */
    #scholarSelector .max-h-80::-webkit-scrollbar {
        width: 6px;
    }
    
    #scholarSelector .max-h-80::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 10px;
    }
    
    #scholarSelector .max-h-80::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 10px;
    }
    
    #scholarSelector .max-h-80::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }
</style>

<script>
const subject = document.getElementById('subject');
const message = document.getElementById('message');
const recipientTypeSelect = document.getElementById('recipient_type');
const sendMethod = document.getElementById('send_method');

// Scholar data for different selection types (from PHP)
const allScholars = @json(\App\Models\Scholar::select('id', 'status', 'scholarship_type')->get());

// Counter for subject
subject.addEventListener('input', () => {
    document.getElementById('subject-count').textContent = subject.value.length;
});

// Counter for message
message.addEventListener('input', () => {
    const len = message.value.length;
    document.getElementById('char-count').textContent = len;
    
    if (sendMethod.value === 'sms' || sendMethod.value === 'both') {
        const segments = Math.ceil(len / 160);
        document.getElementById('sms-info').classList.remove('hidden');
        document.getElementById('sms-count').textContent = segments;
    }
});

// Toggle recipient filters
recipientTypeSelect.addEventListener('change', function() {
    document.getElementById('scholarshipTypeFilter').classList.toggle('hidden', this.value !== 'by_scholarship');
    document.getElementById('scholarSelector').classList.toggle('hidden', this.value !== 'specific');
    updateRecipientIds();
});

// Get scholar IDs based on selection type
function getScholarIdsByType(type, scholarshipTypes = []) {
    switch(type) {
        case 'all_active':
            return allScholars.filter(s => s.status === 'active').map(s => s.id);
        case 'all_graduated':
            return allScholars.filter(s => s.status === 'graduated').map(s => s.id);
        case 'all_inactive':
            return allScholars.filter(s => s.status === 'suspended' || s.status === 'inactive').map(s => s.id);
        case 'all_scholars':
            return allScholars.map(s => s.id);
        case 'by_scholarship':
            return allScholars.filter(s => scholarshipTypes.includes(s.scholarship_type)).map(s => s.id);
        case 'specific':
            return Array.from(document.querySelectorAll('.scholar-checkbox:checked')).map(cb => parseInt(cb.value));
        default:
            return [];
    }
}

// Update hidden recipient IDs inputs
function updateRecipientIds() {
    const container = document.getElementById('recipientIdsContainer');
    const countDisplay = document.getElementById('totalRecipientCount');
    const type = recipientTypeSelect.value;
    
    let scholarshipTypes = [];
    if (type === 'by_scholarship') {
        scholarshipTypes = Array.from(document.querySelectorAll('input[name="scholarship_types[]"]:checked')).map(cb => cb.value);
    }
    
    const ids = getScholarIdsByType(type, scholarshipTypes);
    
    // Clear and repopulate hidden inputs
    container.innerHTML = '';
    ids.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'recipients[]';
        input.value = id;
        container.appendChild(input);
    });
    
    // Update count display
    if (ids.length > 0) {
        countDisplay.textContent = ids.length + ' recipient' + (ids.length !== 1 ? 's' : '');
        countDisplay.classList.remove('hidden');
    } else {
        countDisplay.textContent = '0 recipients';
        countDisplay.classList.add('text-red-600', 'bg-red-100');
        countDisplay.classList.remove('text-blue-700', 'bg-blue-100');
    }
}

// Update recipient IDs when scholarship type checkboxes change
document.querySelectorAll('input[name="scholarship_types[]"]').forEach(cb => {
    cb.addEventListener('change', updateRecipientIds);
});

// Scholar search and filter
document.getElementById('scholarSearch').addEventListener('input', filterScholars);
document.getElementById('statusFilter').addEventListener('change', filterScholars);
document.getElementById('typeFilter').addEventListener('change', filterScholars);

function filterScholars() {
    const search = document.getElementById('scholarSearch').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    const type = document.getElementById('typeFilter').value;
    
    document.querySelectorAll('.scholar-item').forEach(item => {
        const matches = (!search || item.dataset.search.includes(search)) &&
                       (!status || item.dataset.status === status) &&
                       (!type || item.dataset.type === type);
        item.classList.toggle('hidden', !matches);
    });
}

function selectAllScholars() {
    document.querySelectorAll('.scholar-item:not(.hidden) .scholar-checkbox').forEach(cb => cb.checked = true);
    updateSelectedCount();
    updateRecipientIds();
}

function deselectAllScholars() {
    document.querySelectorAll('.scholar-checkbox').forEach(cb => cb.checked = false);
    updateSelectedCount();
    updateRecipientIds();
}

function updateSelectedCount() {
    const count = document.querySelectorAll('.scholar-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = count;
}

document.querySelectorAll('.scholar-checkbox').forEach(cb => {
    cb.addEventListener('change', () => {
        updateSelectedCount();
        updateRecipientIds();
    });
});

// Initialize recipient IDs on page load
document.addEventListener('DOMContentLoaded', updateRecipientIds);

// Form validation before submit
document.getElementById('notificationForm').addEventListener('submit', function(e) {
    const recipientInputs = document.querySelectorAll('input[name="recipients[]"]');
    if (recipientInputs.length === 0) {
        e.preventDefault();
        showWarning('Please select at least one recipient before sending the notification.', 'No Recipients Selected');
        return false;
    }
});

// Message templates
const templates = {
    payment: {
        subject: "Scholarship Payment Ready for Pickup",
        message: "Dear Scholar,\n\nYour scholarship payment is now ready for pickup at our office.\n\nPlease visit us during office hours (9 AM - 5 PM, Monday to Friday) with a valid ID.\n\nThank you!"
    },
    deadline: {
        subject: "Important Deadline Reminder",
        message: "Dear Scholar,\n\nThis is a reminder that the deadline for submitting required documents is approaching.\n\nPlease ensure all documents are submitted before the deadline.\n\nThank you!"
    },
    document: {
        subject: "Required Documents Needed",
        message: "Dear Scholar,\n\nWe require the following documents to continue your scholarship:\n\n• Original ID\n• Certificate of Enrollment\n• Proof of Residency\n\nPlease submit these at your earliest convenience.\n\nThank you!"
    },
    status: {
        subject: "Your Application Status Update",
        message: "Dear Scholar,\n\nYour scholarship application has been reviewed and is being processed.\n\nYou will receive further updates soon. Thank you for your patience!\n\nBest regards,\nScholarStreet Admin"
    },
    visit: {
        subject: "Please Visit Our Office",
        message: "Dear Scholar,\n\nWe kindly request that you visit our office for important matters regarding your scholarship.\n\nOffice Hours: 9 AM - 5 PM, Monday to Friday\nPlease bring your valid ID.\n\nThank you!"
    },
    congrats: {
        subject: "Congratulations!",
        message: "Dear Scholar,\n\nCongratulations on your outstanding achievement! We are proud of your accomplishment.\n\nKeep up the excellent work!\n\nBest regards,\nScholarStreet Admin"
    }
};

function useTemplate(templateKey) {
    if (templates[templateKey]) {
        document.getElementById('subject').value = templates[templateKey].subject;
        document.getElementById('message').value = templates[templateKey].message;
        document.getElementById('subject').dispatchEvent(new Event('input'));
        document.getElementById('message').dispatchEvent(new Event('input'));
    }
}

function togglePreview() {
    const preview = document.getElementById('live-preview');
    const toggle = document.getElementById('toggle-preview');
    
    if (preview.classList.contains('hidden')) {
        preview.classList.remove('hidden');
        toggle.innerHTML = '<i class="fas fa-eye-slash mr-1"></i>Hide Live Preview';
        updatePreview();
    } else {
        preview.classList.add('hidden');
        toggle.innerHTML = '<i class="fas fa-eye mr-1"></i>Show Live Preview';
    }
}

function updatePreview() {
    document.getElementById('preview-subject').textContent = document.getElementById('subject').value || '-';
    document.getElementById('preview-message').textContent = document.getElementById('message').value || '-';
}

document.getElementById('subject').addEventListener('input', updatePreview);
document.getElementById('message').addEventListener('input', updatePreview);

function checkSMSBalance() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';
    btn.disabled = true;
    
    fetch('{{ route("notifications.sms-balance") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(`Credits: ${data.credits}\n\n${data.message}`, `${data.provider} - Balance Check`);
            } else {
                showError(data.message, `${data.provider} - Error`);
            }
        })
        .catch(error => {
            showError('Error checking SMS balance. Please try again.', 'Connection Error');
            console.error('SMS Balance Error:', error);
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
}
</script>
@endsection
