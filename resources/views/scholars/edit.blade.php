<!DOCTYPE html>
<html>
<head>
    <title>ScholarStreet - Edit Scholar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .header { background: #2563eb; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .content { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #374151; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; box-sizing: border-box; }
        .btn { background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-right: 10px; border: none; cursor: pointer; }
        .btn:hover { background: #1d4ed8; }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { background: #4b5563; }
        .error { color: #dc2626; font-size: 14px; margin-top: 5px; }
        .row { display: flex; gap: 15px; }
        .col { flex: 1; }
    </style>
</head>
<body>
    <div class="header">
        <h1>✏️ Edit Scholar - {{ $scholar->full_name }}</h1>
        <p>Update scholar information in the BSU ScholarStreet system</p>
    </div>
    
    <div class="content">
        <form action="{{ route('scholars.update', $scholar) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Personal Information -->
            <h3>👤 Personal Information</h3>
            
            <div class="form-group">
                <label for="student_id">🆔 Student ID *</label>
                <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $scholar->student_id) }}" required>
                @error('student_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $scholar->first_name) }}" required>
                        @error('first_name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $scholar->middle_name) }}">
                        @error('middle_name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $scholar->last_name) }}" required>
                        @error('last_name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="email">📧 Email Address *</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $scholar->email) }}" required>
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="phone">📱 Phone Number *</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $scholar->phone) }}" required>
                        @error('phone')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Academic Information -->
            <h3>🎓 Academic Information</h3>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="course">📚 Course/Program *</label>
                        <select id="course" name="course" required>
                            <option value="">Select Course</option>
                            <option value="BS Information Technology" {{ old('course', $scholar->course) == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                            <option value="BS Computer Science" {{ old('course', $scholar->course) == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                            <option value="BS Engineering" {{ old('course', $scholar->course) == 'BS Engineering' ? 'selected' : '' }}>BS Engineering</option>
                            <option value="BS Business Administration" {{ old('course', $scholar->course) == 'BS Business Administration' ? 'selected' : '' }}>BS Business Administration</option>
                            <option value="BS Education" {{ old('course', $scholar->course) == 'BS Education' ? 'selected' : '' }}>BS Education</option>
                            <option value="BS Nursing" {{ old('course', $scholar->course) == 'BS Nursing' ? 'selected' : '' }}>BS Nursing</option>
                            <option value="Other" {{ old('course', $scholar->course) == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('course')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="year_level">📅 Year Level *</label>
                        <select id="year_level" name="year_level" required>
                            <option value="">Select Year</option>
                            <option value="1" {{ old('year_level', $scholar->year_level) == '1' ? 'selected' : '' }}>1st Year</option>
                            <option value="2" {{ old('year_level', $scholar->year_level) == '2' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3" {{ old('year_level', $scholar->year_level) == '3' ? 'selected' : '' }}>3rd Year</option>
                            <option value="4" {{ old('year_level', $scholar->year_level) == '4' ? 'selected' : '' }}>4th Year</option>
                            <option value="5" {{ old('year_level', $scholar->year_level) == '5' ? 'selected' : '' }}>5th Year</option>
                        </select>
                        @error('year_level')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Scholarship Information -->
            <h3>💰 Scholarship Information</h3>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="scholarship_type">🏆 Scholarship Type *</label>
                        <select id="scholarship_type" name="scholarship_type" required>
                            <option value="">Select Type</option>
                            <option value="Academic Excellence" {{ old('scholarship_type', $scholar->scholarship_type) == 'Academic Excellence' ? 'selected' : '' }}>Academic Excellence</option>
                            <option value="Financial Need" {{ old('scholarship_type', $scholar->scholarship_type) == 'Financial Need' ? 'selected' : '' }}>Financial Need</option>
                            <option value="Sports" {{ old('scholarship_type', $scholar->scholarship_type) == 'Sports' ? 'selected' : '' }}>Sports</option>
                            <option value="Local Government" {{ old('scholarship_type', $scholar->scholarship_type) == 'Local Government' ? 'selected' : '' }}>Local Government</option>
                            <option value="Private Sponsor" {{ old('scholarship_type', $scholar->scholarship_type) == 'Private Sponsor' ? 'selected' : '' }}>Private Sponsor</option>
                        </select>
                        @error('scholarship_type')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="scholarship_amount">💵 Scholarship Amount (₱) *</label>
                        <input type="number" id="scholarship_amount" name="scholarship_amount" step="0.01" min="0" value="{{ old('scholarship_amount', $scholar->scholarship_amount) }}" required>
                        @error('scholarship_amount')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="start_date">📅 Scholarship Start Date *</label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $scholar->start_date->format('Y-m-d')) }}" required>
                        @error('start_date')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="end_date">📅 Expected End Date</label>
                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $scholar->end_date ? $scholar->end_date->format('Y-m-d') : '') }}">
                        @error('end_date')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="status">📊 Status</label>
                <select id="status" name="status">
                    <option value="active" {{ old('status', $scholar->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="graduated" {{ old('status', $scholar->status) == 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="suspended" {{ old('status', $scholar->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Additional Information -->
            <h3>📝 Additional Information</h3>
            
            <div class="form-group">
                <label for="notes">📋 Notes</label>
                <textarea id="notes" name="notes" rows="4" placeholder="Any additional notes about this scholar...">{{ old('notes', $scholar->notes) }}</textarea>
                @error('notes')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="profile_picture">📷 Profile Picture</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                @if($scholar->profile_picture)
                    <p style="margin-top: 5px; color: #6b7280; font-size: 14px;">Current: {{ $scholar->profile_picture }}</p>
                @endif
                @error('profile_picture')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Action Buttons -->
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn">💾 Update Scholar</button>
                <a href="{{ route('scholars.show', $scholar) }}" class="btn btn-secondary">❌ Cancel</a>
                <a href="{{ route('scholars.index') }}" class="btn btn-secondary">📋 Back to List</a>
            </div>
        </form>
    </div>
</body>
</html>