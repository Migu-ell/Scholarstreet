@extends('layouts.admin')

@section('title', 'Add New Scholar - ScholarStreet')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb-modern mb-8">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('scholars.index') }}">Scholars</a>
    <span class="active">Add New</span>
</div>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="heading-primary flex items-center gap-3 mb-2">
        <i class="fas fa-user-plus text-red-600"></i>
        Add New Scholar
    </h1>
    <p class="text-muted">Enter scholar information into the ScholarStreet system</p>
</div>

<div class="card-modern shadow-md rounded-xl p-6">
    <form action="{{ route('scholars.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Personal Information Section -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-6 pb-4 border-b border-gray-200">
                <i class="fas fa-user text-red-600 text-lg"></i>
                <h3 class="heading-secondary">Personal Information</h3>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="student_id" class="form-label">Student ID *</label>
                    <input type="text" name="student_id" id="student_id" value="{{ old('student_id') }}" required placeholder="e.g., 23-12345" class="form-input">
                    @error('student_id')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="first_name" class="form-label">First Name *</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required class="form-input">
                    @error('first_name')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}" class="form-input">
                    @error('middle_name')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="last_name" class="form-label">Last Name *</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required class="form-input">
                    @error('last_name')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="student@g.batstate-u.edu.ph" class="form-input">
                    @error('email')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="contact_number" class="form-label">Phone Number *</label>
                    <input type="tel" name="contact_number" id="contact_number" value="{{ old('contact_number') }}" required placeholder="09xxxxxxxxx" class="form-input">
                    @error('contact_number')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label for="address" class="form-label">Complete Address</label>
                <textarea name="address" id="address" rows="3" placeholder="House No., Street, Barangay, City/Municipality, Province" class="form-input">{{ old('address') }}</textarea>
                @error('address')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
            </div>
        </div>
        
        <!-- Academic Information Section -->
        <div class="mb-8 pt-8 border-t border-gray-200">
            <div class="flex items-center gap-2 mb-6 pb-4 border-b border-gray-200">
                <i class="fas fa-book text-red-600 text-lg"></i>
                <h3 class="heading-secondary">Academic Information</h3>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="course" class="form-label">Course/Program *</label>
                    <select name="course" id="course" required class="form-input">
                        <option value="">Select Course</option>
                        <option value="BS Computer Science" {{ old('course') == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                        <option value="BS Information Technology" {{ old('course') == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                        <option value="BS Engineering" {{ old('course') == 'BS Engineering' ? 'selected' : '' }}>BS Engineering</option>
                        <option value="BS Business Administration" {{ old('course') == 'BS Business Administration' ? 'selected' : '' }}>BS Business Administration</option>
                        <option value="BS Education" {{ old('course') == 'BS Education' ? 'selected' : '' }}>BS Education</option>
                        <option value="BS Nursing" {{ old('course') == 'BS Nursing' ? 'selected' : '' }}>BS Nursing</option>
                        <option value="Other" {{ old('course') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('course')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="year_level" class="form-label">Year Level *</label>
                    <select name="year_level" id="year_level" required class="form-input">
                        <option value="">Select Year</option>
                        <option value="1" {{ old('year_level') == '1' ? 'selected' : '' }}>1st Year</option>
                        <option value="2" {{ old('year_level') == '2' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3" {{ old('year_level') == '3' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4" {{ old('year_level') == '4' ? 'selected' : '' }}>4th Year</option>
                        <option value="5" {{ old('year_level') == '5' ? 'selected' : '' }}>5th Year</option>
                    </select>
                    @error('year_level')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        
        <!-- Scholarship Information Section -->
        <div class="mb-8 pt-8 border-t border-gray-200">
            <div class="flex items-center gap-2 mb-6 pb-4 border-b border-gray-200">
                <i class="fas fa-medal text-red-600 text-lg"></i>
                <h3 class="heading-secondary">Scholarship Information</h3>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="scholarship_type" class="form-label">Scholarship Type *</label>
                    <select name="scholarship_type" id="scholarship_type" required class="form-input">
                        <option value="">Select Scholarship Type</option>
                        @foreach(($scholarshipTypes ?? []) as $type)
                            <option value="{{ $type }}" {{ old('scholarship_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('scholarship_type')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="scholarship_amount" class="form-label">Monthly Amount (₱) *</label>
                    <input type="number" name="scholarship_amount" id="scholarship_amount" value="{{ old('scholarship_amount') }}" required step="0.01" min="0" placeholder="15000.00" class="form-input">
                    @error('scholarship_amount')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label for="start_date" class="form-label">Start Date *</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required class="form-input">
                @error('start_date')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
            </div>
        </div>
        
        <!-- Additional Information Section -->
        <div class="mb-8 pt-8 border-t border-gray-200">
            <div class="flex items-center gap-2 mb-6 pb-4 border-b border-gray-200">
                <i class="fas fa-sticky-note text-red-600 text-lg"></i>
                <h3 class="heading-secondary">Additional Information</h3>
            </div>
            
            <div class="mb-6">
                <label for="notes" class="form-label">Notes</label>
                <textarea name="notes" id="notes" rows="3" placeholder="Any additional information about the scholar..." class="form-input">{{ old('notes') }}</textarea>
                @error('notes')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="pt-6 border-t border-gray-200 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">
                <i class="fas fa-user-plus"></i>Add Scholar
            </button>
            <a href="{{ route('scholars.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>Cancel
            </a>
        </div>
    </form>
</div>

<style>
    .form-label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background: #FAFBFC;
    }
    .card-modern.shadow-md{box-shadow:0 8px 20px rgba(2,6,23,0.08)}
    .card-modern.rounded-xl{border-radius:14px}
    .form-input:focus {
        outline: none;
        border-color: #C62828;
        background: white;
        box-shadow: 0 0 0 3px rgba(198, 40, 40, 0.1);
    }
    .heading-secondary {
        font-size: 1.125rem;
        font-weight: 600;
        color: #111827;
    }
</style>
@endsection
