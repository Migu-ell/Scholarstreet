@extends('layouts.admin')

@section('title', 'Account Settings')

@section('content')
<style>
    .settings-container { max-width: 800px; margin: 0 auto; }
    
    .settings-header {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        color: white;
        padding: 24px 28px;
        border-radius: 16px;
        margin-bottom: 24px;
    }
    .settings-header h1 { font-size: 24px; font-weight: 700; margin-bottom: 4px; }
    .settings-header p { opacity: 0.9; font-size: 14px; }
    
    .profile-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        margin-bottom: 20px;
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f3f4f6;
        margin-bottom: 20px;
    }
    
    .profile-avatar {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        font-weight: 700;
    }
    
    .profile-info h2 { font-size: 20px; font-weight: 600; color: #111827; }
    .profile-info p { font-size: 14px; color: #6b7280; }
    
    .profile-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    
    .stat-item {
        background: #f9fafb;
        padding: 12px 16px;
        border-radius: 10px;
    }
    .stat-item label { font-size: 11px; color: #9ca3af; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; }
    .stat-item p { font-size: 14px; color: #111827; font-weight: 500; margin-top: 2px; }
    
    .settings-section {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        margin-bottom: 16px;
        overflow: hidden;
    }
    
    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 24px;
        cursor: pointer;
        transition: background 0.2s;
        border-bottom: 1px solid transparent;
    }
    .section-header:hover { background: #f9fafb; }
    .section-header.active { border-bottom-color: #f3f4f6; }
    
    .section-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .section-icon.email { background: #dbeafe; color: #2563eb; }
    .section-icon.phone { background: #d1fae5; color: #059669; }
    .section-icon.user { background: #fef3c7; color: #d97706; }
    .section-icon.password { background: #fee2e2; color: #dc2626; }
    
    .section-title { flex: 1; }
    .section-title h3 { font-size: 15px; font-weight: 600; color: #111827; }
    .section-title p { font-size: 13px; color: #6b7280; }
    
    .section-toggle {
        color: #9ca3af;
        transition: transform 0.3s;
    }
    .section-header.active .section-toggle { transform: rotate(180deg); }
    
    .section-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    .section-content.open { max-height: 400px; }
    
    .section-form {
        padding: 20px 24px;
        background: #fafafa;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }
    .form-row.single { grid-template-columns: 1fr; }
    
    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }
    
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.2s;
        background: white;
    }
    .form-input:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }
    .form-input:disabled {
        background: #f3f4f6;
        color: #6b7280;
    }
    
    .form-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 4px;
    }
    
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.2s;
    }
    
    .btn-primary { background: #dc2626; color: white; }
    .btn-primary:hover { background: #b91c1c; }
    
    .btn-success { background: #059669; color: white; }
    .btn-success:hover { background: #047857; }
    
    .btn-warning { background: #d97706; color: white; }
    .btn-warning:hover { background: #b45309; }
    
    .alert {
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
    }
    .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
    .alert i { margin-top: 2px; }
    
    .security-notice {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 16px 20px;
        margin-top: 8px;
    }
    .security-notice h4 {
        font-size: 14px;
        font-weight: 600;
        color: #92400e;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    .security-notice ul {
        font-size: 13px;
        color: #a16207;
        margin: 0;
        padding-left: 20px;
    }
    .security-notice li { margin-bottom: 4px; }
</style>

<div class="settings-container">
    <!-- Header -->
    <div class="settings-header">
        <h1><i class="fas fa-cog mr-2"></i> Account Settings</h1>
        <p>Manage your security, identity, and account details</p>
    </div>
    
    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif
    
    <!-- Profile Card -->
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                {{ strtoupper(substr($admin->name, 0, 1)) }}
            </div>
            <div class="profile-info">
                <h2>{{ $admin->name }}</h2>
                <p>{{ $admin->email }}</p>
            </div>
        </div>
        <div class="profile-stats">
            <div class="stat-item">
                <label>Phone Number</label>
                <p>{{ $admin->phone_number ?? 'Not set' }}</p>
            </div>
            <div class="stat-item">
                <label>Account Created</label>
                <p>{{ $admin->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
    
    <!-- Update Email -->
    <div class="settings-section">
        <div class="section-header" onclick="toggleSection(this)">
            <div class="section-icon email"><i class="fas fa-envelope"></i></div>
            <div class="section-title">
                <h3>Update Email</h3>
                <p>Change your account email address</p>
            </div>
            <i class="fas fa-chevron-down section-toggle"></i>
        </div>
        <div class="section-content">
            <form action="{{ route('account.email-update') }}" method="POST" class="section-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>New Email</label>
                        <input type="email" name="new_email" class="form-input" placeholder="newemail@example.com" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Email</label>
                        <input type="email" name="new_email_confirmation" class="form-input" placeholder="Confirm email" required>
                    </div>
                </div>
                <div class="form-row single">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-input" placeholder="Enter your password" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Request Change</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Update Phone -->
    <div class="settings-section">
        <div class="section-header" onclick="toggleSection(this)">
            <div class="section-icon phone"><i class="fas fa-phone"></i></div>
            <div class="section-title">
                <h3>Update Phone Number</h3>
                <p>Requires SMS verification to new number</p>
            </div>
            <i class="fas fa-chevron-down section-toggle"></i>
        </div>
        <div class="section-content">
            <form action="{{ route('account.phone-update') }}" method="POST" class="section-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>New Phone Number</label>
                        <input type="text" name="phone_number" class="form-input" value="{{ $admin->phone_number }}" placeholder="09XXXXXXXXX" required>
                        <small style="color: #6B7280; font-size: 0.8rem;">OTP will be sent to this number for verification</small>
                    </div>
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-input" placeholder="Enter your password" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-success"><i class="fas fa-sms"></i> Verify & Update Phone</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Change Username -->
    <div class="settings-section">
        <div class="section-header" onclick="toggleSection(this)">
            <div class="section-icon user"><i class="fas fa-user"></i></div>
            <div class="section-title">
                <h3>Change Username</h3>
                <p>Requires SMS verification</p>
            </div>
            <i class="fas fa-chevron-down section-toggle"></i>
        </div>
        <div class="section-content">
            <form action="{{ route('account.username-change') }}" method="POST" class="section-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>New Username</label>
                        <input type="text" name="new_username" class="form-input" placeholder="Enter new username" required>
                    </div>
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-input" placeholder="Enter your password" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-warning"><i class="fas fa-edit"></i> Request Change</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Change Password -->
    <div class="settings-section">
        <div class="section-header" onclick="toggleSection(this)">
            <div class="section-icon password"><i class="fas fa-lock"></i></div>
            <div class="section-title">
                <h3>Change Password</h3>
                <p>{{ session('logged_in_via_otp') ? 'You logged in via OTP - set a new password' : 'Requires SMS verification' }}</p>
            </div>
            <i class="fas fa-chevron-down section-toggle"></i>
        </div>
        <div class="section-content">
            <form action="{{ route('account.password-change') }}" method="POST" class="section-form">
                @csrf
                <div class="form-row">
                    @if(!session('logged_in_via_otp'))
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-input" placeholder="Current password" required>
                    </div>
                    @endif
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-input" placeholder="Min 8 characters" required>
                    </div>
                </div>
                <div class="form-row single">
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" class="form-input" placeholder="Confirm new password" required>
                    </div>
                </div>
                @if(session('logged_in_via_otp'))
                <div style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 8px; padding: 12px; margin-bottom: 16px;">
                    <p style="color: #92400e; font-size: 13px; margin: 0;">
                        <i class="fas fa-info-circle"></i> You logged in via OTP. Please set a new password now.
                    </p>
                </div>
                @endif
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Request Change</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Security Notice -->
    <div class="security-notice">
        <h4><i class="fas fa-shield-alt"></i> Security Information</h4>
        <ul>
            <li><strong>Email changes</strong> require OTP sent to your current email</li>
            <li><strong>Username & Password</strong> changes require SMS verification to your current phone</li>
            <li><strong>Phone number</strong> changes require OTP sent to the new phone number</li>
        </ul>
    </div>
</div>

<script>
function toggleSection(header) {
    const content = header.nextElementSibling;
    const isOpen = content.classList.contains('open');
    
    // Close all sections
    document.querySelectorAll('.section-content').forEach(c => c.classList.remove('open'));
    document.querySelectorAll('.section-header').forEach(h => h.classList.remove('active'));
    
    // Open clicked section if it was closed
    if (!isOpen) {
        content.classList.add('open');
        header.classList.add('active');
    }
}
</script>
@endsection
