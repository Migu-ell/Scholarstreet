@extends('layouts.admin')

@section('title', 'Edit Scholar - ' . $scholar->full_name)

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb-modern mb-8">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('scholars.index') }}">Scholars</a>
    <a href="{{ route('scholars.show', $scholar) }}">{{ $scholar->full_name }}</a>
    <span class="active">Edit</span>
</div>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="heading-primary flex items-center gap-3 mb-2">
        <i class="fas fa-edit text-red-600"></i>
        Edit Scholar
    </h1>
    <p class="text-muted">Update {{ $scholar->full_name }}'s information</p>
</div>


<div class="card-modern p-8">
    <form action="{{ route('scholars.update', $scholar) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Personal Information Section -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-6 pb-4 border-b border-gray-200">
                <i class="fas fa-user text-red-600 text-lg"></i>
                <h3 class="heading-secondary">Personal Information</h3>
            </div>
            
            <div class="mb-6">
                <label for="student_id" class="form-label">Student ID *</label>
                <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $scholar->student_id) }}" required class="form-input">
                @error('student_id')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
            </div>
            
            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label for="first_name" class="form-label">First Name *</label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $scholar->first_name) }}" required class="form-input">
                    @error('first_name')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $scholar->middle_name) }}" class="form-input">
                    @error('middle_name')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="last_name" class="form-label">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $scholar->last_name) }}" required class="form-input">
                    @error('last_name')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $scholar->email) }}" required class="form-input">
                    @error('email')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="contact_number" class="form-label">Phone Number *</label>
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $scholar->contact_number) }}" required class="form-input">
                    @error('contact_number')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label for="address" class="form-label">Address *</label>
                <textarea id="address" name="address" rows="3" required placeholder="Complete address including barangay, city/municipality, province" class="form-input">{{ old('address', $scholar->address) }}</textarea>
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
                    <select id="course" name="course" required class="form-input">
                        <option value="">Select Course</option>
                        <option value="BS Information Technology" {{ old('course', $scholar->course) == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                        <option value="BS Computer Science" {{ old('course', $scholar->course) == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                        <option value="BS Engineering" {{ old('course', $scholar->course) == 'BS Engineering' ? 'selected' : '' }}>BS Engineering</option>
                        <option value="BS Business Administration" {{ old('course', $scholar->course) == 'BS Business Administration' ? 'selected' : '' }}>BS Business Administration</option>
                        <option value="BS Education" {{ old('course', $scholar->course) == 'BS Education' ? 'selected' : '' }}>BS Education</option>
                        <option value="BS Nursing" {{ old('course', $scholar->course) == 'BS Nursing' ? 'selected' : '' }}>BS Nursing</option>
                        <option value="Other" {{ old('course', $scholar->course) == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('course')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="year_level" class="form-label">Year Level *</label>
                    <select id="year_level" name="year_level" required class="form-input">
                        <option value="">Select Year</option>
                        <option value="1" {{ old('year_level', $scholar->year_level) == '1' ? 'selected' : '' }}>1st Year</option>
                        <option value="2" {{ old('year_level', $scholar->year_level) == '2' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3" {{ old('year_level', $scholar->year_level) == '3' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4" {{ old('year_level', $scholar->year_level) == '4' ? 'selected' : '' }}>4th Year</option>
                        <option value="5" {{ old('year_level', $scholar->year_level) == '5' ? 'selected' : '' }}>5th Year</option>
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
                    <select id="scholarship_type" name="scholarship_type" required class="form-input">
                        <option value="">Select Type</option>
                        @foreach(($scholarshipTypes ?? []) as $type)
                            <option value="{{ $type }}" {{ old('scholarship_type', $scholar->scholarship_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('scholarship_type')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="scholarship_amount" class="form-label">Monthly Amount (₱) *</label>
                    <input type="number" id="scholarship_amount" name="scholarship_amount" step="0.01" min="0" value="{{ old('scholarship_amount', $scholar->scholarship_amount) }}" required class="form-input">
                    @error('scholarship_amount')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="start_date" class="form-label">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $scholar->start_date->format('Y-m-d')) }}" required class="form-input">
                    @error('start_date')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="end_date" class="form-label">Expected End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $scholar->end_date ? $scholar->end_date->format('Y-m-d') : '') }}" class="form-input">
                    @error('end_date')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-input">
                    <option value="active" {{ old('status', $scholar->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="graduated" {{ old('status', $scholar->status) == 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="suspended" {{ old('status', $scholar->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                @error('status')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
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
                <textarea id="notes" name="notes" rows="4" placeholder="Any additional notes about this scholar..." class="form-input">{{ old('notes', $scholar->notes) }}</textarea>
                @error('notes')<span class="text-red-600 text-sm mt-1">{{ $message }}</span>@enderror
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="pt-6 border-t border-gray-200 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save"></i>Update Scholar
            </button>
            <a href="{{ route('scholars.show', $scholar) }}" class="btn-secondary">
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