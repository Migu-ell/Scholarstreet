@extends('layouts.admin')

@section('title', 'Edit Scholar - ' . $scholar->full_name)

@section('content')
    <div class="bg-blue-600 text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">✏️ Edit Scholar - {{ $scholar->full_name }}</h1>
        <p class="text-blue-100">Update scholar information in the BSU ScholarStreet system</p>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-sm">
        <form action="{{ route('scholars.update', $scholar) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Personal Information -->
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">👤 Personal Information</h3>
            
            <div class="mb-5">
                <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">🆔 Student ID *</label>
                <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $scholar->student_id) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @error('student_id')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $scholar->first_name) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('first_name')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="middle_name" class="block text-sm font-medium text-gray-700 mb-1">Middle Name</label>
                    <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $scholar->middle_name) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('middle_name')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $scholar->last_name) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('last_name')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">📧 Email Address *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $scholar->email) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('email')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-1">📱 Contact Number *</label>
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $scholar->contact_number) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('contact_number')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <!-- Address -->
            <div class="mb-6">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">🏠 Address *</label>
                <textarea id="address" name="address" rows="3" required placeholder="Complete address including barangay, city/municipality, province" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('address', $scholar->address) }}</textarea>
                @error('address')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            
            <!-- Academic Information -->
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">🎓 Academic Information</h3>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="course" class="block text-sm font-medium text-gray-700 mb-1">📚 Course/Program *</label>
                    <select id="course" name="course" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Course</option>
                        <option value="BS Information Technology" {{ old('course', $scholar->course) == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                        <option value="BS Computer Science" {{ old('course', $scholar->course) == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                        <option value="BS Engineering" {{ old('course', $scholar->course) == 'BS Engineering' ? 'selected' : '' }}>BS Engineering</option>
                        <option value="BS Business Administration" {{ old('course', $scholar->course) == 'BS Business Administration' ? 'selected' : '' }}>BS Business Administration</option>
                        <option value="BS Education" {{ old('course', $scholar->course) == 'BS Education' ? 'selected' : '' }}>BS Education</option>
                        <option value="BS Nursing" {{ old('course', $scholar->course) == 'BS Nursing' ? 'selected' : '' }}>BS Nursing</option>
                        <option value="Other" {{ old('course', $scholar->course) == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('course')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="year_level" class="block text-sm font-medium text-gray-700 mb-1">📅 Year Level *</label>
                    <select id="year_level" name="year_level" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Year</option>
                        <option value="1" {{ old('year_level', $scholar->year_level) == '1' ? 'selected' : '' }}>1st Year</option>
                        <option value="2" {{ old('year_level', $scholar->year_level) == '2' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3" {{ old('year_level', $scholar->year_level) == '3' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4" {{ old('year_level', $scholar->year_level) == '4' ? 'selected' : '' }}>4th Year</option>
                        <option value="5" {{ old('year_level', $scholar->year_level) == '5' ? 'selected' : '' }}>5th Year</option>
                    </select>
                    @error('year_level')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <!-- Scholarship Information -->
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">💰 Scholarship Information</h3>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="scholarship_type_id" class="block text-sm font-medium text-gray-700 mb-1">🏆 Scholarship Type *</label>
                    <select id="scholarship_type_id" name="scholarship_type_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Type</option>
                        @foreach(($scholarshipTypes ?? []) as $type)
                            <option value="{{ $type->id }}" {{ old('scholarship_type_id', $scholar->scholarship_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('scholarship_type_id')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                    <div class="mt-2 text-xs text-gray-500">Need a new type? <a href="{{ route('scholarship-types.create') }}" class="text-blue-600 hover:underline">Add one</a>.</div>
                </div>
                <div>
                    <label for="scholarship_amount" class="block text-sm font-medium text-gray-700 mb-1">💵 Scholarship Amount (₱) *</label>
                    <input type="number" id="scholarship_amount" name="scholarship_amount" step="0.01" min="0" value="{{ old('scholarship_amount', $scholar->scholarship_amount) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('scholarship_amount')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">📅 Scholarship Start Date *</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $scholar->start_date->format('Y-m-d')) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('start_date')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">📅 Expected End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $scholar->end_date ? $scholar->end_date->format('Y-m-d') : '') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('end_date')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">📊 Status</label>
                <select id="status" name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="active" {{ old('status', $scholar->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="graduated" {{ old('status', $scholar->status) == 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="suspended" {{ old('status', $scholar->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                @error('status')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            
            <!-- Additional Information -->
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">📝 Additional Information</h3>
            
            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">📋 Notes</label>
                <textarea id="notes" name="notes" rows="4" placeholder="Any additional notes about this scholar..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $scholar->notes) }}</textarea>
                @error('notes')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            
            <!-- Action Buttons -->
            <div class="pt-6 mt-6 border-t border-gray-200 flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2 rounded-md">💾 Update Scholar</button>
                <a href="{{ route('scholars.show', $scholar) }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-5 py-2 rounded-md">👤 View Scholar</a>
                <a href="{{ route('scholars.index') }}" class="inline-flex items-center gap-1 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium px-5 py-2 rounded-md">📋 All Scholars</a>
                <a href="{{ route('scholars.show', $scholar) }}" class="inline-flex items-center gap-1 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium px-5 py-2 rounded-md">❌ Cancel</a>
            </div>
        </form>
    </div>
@endsection