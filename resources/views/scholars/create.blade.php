<!DOCTYPE html>
<html>
<head>
    <title>Add New Scholar - ScholarStreet</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .header { background: #2563eb; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .content { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #374151; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 14px; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #2563eb; }
        .btn { background: #2563eb; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin-right: 10px; }
        .btn:hover { background: #1d4ed8; }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { background: #4b5563; }
        .form-row { display: flex; gap: 20px; }
        .form-row .form-group { flex: 1; }
        .error { color: #dc2626; font-size: 12px; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>➕ Add New Scholar</h1>
        <p>Enter scholar information for the BSU ScholarStreet system</p>
    </div>
    
    <div class="content">
        <form action="{{ route('scholars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Personal Information -->
            <h3>👤 Personal Information</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="student_id">Student ID *</label>
                    <input type="text" name="student_id" id="student_id" value="{{ old('student_id') }}" required placeholder="e.g., 2021-12345">
                    @error('student_id')<div class="error">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required>
                    @error('first_name')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="middle_name">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}">
                    @error('middle_name')<div class="error">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required>
                    @error('last_name')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="student@g.batstate-u.edu.ph">
                    @error('email')<div class="error">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required placeholder="09xxxxxxxxx">
                    @error('phone')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <!-- Academic Information -->
            <h3>📚 Academic Information</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="course">Course/Program *</label>
                    <select name="course" id="course" required>
                        <option value="">Select Course</option>
                        <option value="BS Computer Science" {{ old('course') == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                        <option value="BS Information Technology" {{ old('course') == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                        <option value="BS Engineering" {{ old('course') == 'BS Engineering' ? 'selected' : '' }}>BS Engineering</option>
                        <option value="BS Business Administration" {{ old('course') == 'BS Business Administration' ? 'selected' : '' }}>BS Business Administration</option>
                        <option value="BS Education" {{ old('course') == 'BS Education' ? 'selected' : '' }}>BS Education</option>
                        <option value="BS Nursing" {{ old('course') == 'BS Nursing' ? 'selected' : '' }}>BS Nursing</option>
                        <option value="Other" {{ old('course') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('course')<div class="error">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group">
                    <label for="year_level">Year Level *</label>
                    <select name="year_level" id="year_level" required>
                        <option value="">Select Year</option>
                        <option value="1" {{ old('year_level') == '1' ? 'selected' : '' }}>1st Year</option>
                        <option value="2" {{ old('year_level') == '2' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3" {{ old('year_level') == '3' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4" {{ old('year_level') == '4' ? 'selected' : '' }}>4th Year</option>
                        <option value="5" {{ old('year_level') == '5' ? 'selected' : '' }}>5th Year</option>
                    </select>
                    @error('year_level')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <!-- Scholarship Information -->
            <h3>🎓 Scholarship Information</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="scholarship_type">Scholarship Type *</label>
                    <select name="scholarship_type" id="scholarship_type" required>
                        <option value="">Select Scholarship</option>
                        <option value="Academic Excellence" {{ old('scholarship_type') == 'Academic Excellence' ? 'selected' : '' }}>Academic Excellence</option>
                        <option value="CHED-TES" {{ old('scholarship_type') == 'CHED-TES' ? 'selected' : '' }}>CHED-TES</option>
                        <option value="DOST-SEI" {{ old('scholarship_type') == 'DOST-SEI' ? 'selected' : '' }}>DOST-SEI</option>
                        <option value="Local Government" {{ old('scholarship_type') == 'Local Government' ? 'selected' : '' }}>Local Government</option>
                        <option value="Private Sponsor" {{ old('scholarship_type') == 'Private Sponsor' ? 'selected' : '' }}>Private Sponsor</option>
                        <option value="Sports Scholarship" {{ old('scholarship_type') == 'Sports Scholarship' ? 'selected' : '' }}>Sports Scholarship</option>
                        <option value="Indigent Student" {{ old('scholarship_type') == 'Indigent Student' ? 'selected' : '' }}>Indigent Student</option>
                    </select>
                    @error('scholarship_type')<div class="error">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group">
                    <label for="scholarship_amount">Scholarship Amount (₱) *</label>
                    <input type="number" name="scholarship_amount" id="scholarship_amount" value="{{ old('scholarship_amount') }}" required step="0.01" min="0" placeholder="15000.00">
                    @error('scholarship_amount')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="form-group">
                <label for="start_date">Start Date *</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required>
                @error('start_date')<div class="error">{{ $message }}</div>@enderror
            </div>
            
            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea name="notes" id="notes" rows="3" placeholder="Any additional information about the scholar...">{{ old('notes') }}</textarea>
                @error('notes')<div class="error">{{ $message }}</div>@enderror
            </div>
            
            <!-- Form Actions -->
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn">💾 Add Scholar</button>
                <a href="{{ route('scholars.index') }}" class="btn btn-secondary">❌ Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>