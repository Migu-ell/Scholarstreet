@extends('layouts.admin')

@section('title', 'Add New Scholar - ScholarStreet')

@section('content')
    <div class="bg-blue-600 text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">➕ Add New Scholar</h1>
        <p class="text-blue-100">Enter scholar information for the BSU ScholarStreet system</p>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-sm">
        <form action="{{ route('scholars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Personal Information -->
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">👤 Personal Information</h3>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Student ID *</label>
                    <input type="text" name="student_id" id="student_id" value="{{ old('student_id') }}" required placeholder="e.g., 2021-12345" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('student_id')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('first_name')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="middle_name" class="block text-sm font-medium text-gray-700 mb-1">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('middle_name')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('last_name')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="student@g.batstate-u.edu.ph" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('email')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                    <input type="tel" name="contact_number" id="contact_number" value="{{ old('contact_number') }}" required placeholder="09xxxxxxxxx" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('contact_number')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Complete Address</label>
                <textarea name="address" id="address" rows="3" placeholder="House No., Street, Barangay, City/Municipality, Province" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('address') }}</textarea>
                @error('address')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            
            <!-- Academic Information -->
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">📚 Academic Information</h3>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="course" class="block text-sm font-medium text-gray-700 mb-1">Course/Program *</label>
                    <select name="course" id="course" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Course</option>
                        <option value="BS Computer Science" {{ old('course') == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                        <option value="BS Information Technology" {{ old('course') == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                        <option value="BS Engineering" {{ old('course') == 'BS Engineering' ? 'selected' : '' }}>BS Engineering</option>
                        <option value="BS Business Administration" {{ old('course') == 'BS Business Administration' ? 'selected' : '' }}>BS Business Administration</option>
                        <option value="BS Education" {{ old('course') == 'BS Education' ? 'selected' : '' }}>BS Education</option>
                        <option value="BS Nursing" {{ old('course') == 'BS Nursing' ? 'selected' : '' }}>BS Nursing</option>
                        <option value="Other" {{ old('course') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('course')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="year_level" class="block text-sm font-medium text-gray-700 mb-1">Year Level *</label>
                    <select name="year_level" id="year_level" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Year</option>
                        <option value="1" {{ old('year_level') == '1' ? 'selected' : '' }}>1st Year</option>
                        <option value="2" {{ old('year_level') == '2' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3" {{ old('year_level') == '3' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4" {{ old('year_level') == '4' ? 'selected' : '' }}>4th Year</option>
                        <option value="5" {{ old('year_level') == '5' ? 'selected' : '' }}>5th Year</option>
                    </select>
                    @error('year_level')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <!-- Scholarship Information -->
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">🎓 Scholarship Information</h3>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="scholarship_type_id" class="block text-sm font-medium text-gray-700 mb-1">Scholarship Type *</label>
                    <select name="scholarship_type_id" id="scholarship_type_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Scholarship Type</option>
                        @foreach(($scholarshipTypes ?? []) as $type)
                            <option value="{{ $type->id }}" {{ old('scholarship_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('scholarship_type_id')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                    <div class="mt-2 text-xs text-gray-500">Need a new type? <a href="{{ route('scholarship-types.create') }}" class="text-blue-600 hover:underline">Add one</a>.</div>
                </div>
                <div>
                    <label for="scholarship_amount" class="block text-sm font-medium text-gray-700 mb-1">Scholarship Amount (₱) *</label>
                    <input type="number" name="scholarship_amount" id="scholarship_amount" value="{{ old('scholarship_amount') }}" required step="0.01" min="0" placeholder="15000.00" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('scholarship_amount')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @error('start_date')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                <textarea name="notes" id="notes" rows="3" placeholder="Any additional information about the scholar..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes') }}</textarea>
                @error('notes')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            
            <!-- Form Actions -->
            <div class="pt-6 mt-6 border-t border-gray-200 flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2 rounded-md">💾 Add Scholar</button>
                <a href="{{ route('scholars.index') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-5 py-2 rounded-md">📋 All Scholars</a>
                <a href="{{ route('scholars.index') }}" class="inline-flex items-center gap-1 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium px-5 py-2 rounded-md">❌ Cancel</a>
            </div>
        </form>
    </div>
@endsection