@extends('layouts.admin')

@section('title', 'Account Settings')

@section('content')
    <style>
        /* Page-specific Account Settings adjustments per spec */
        .account-container{max-width:1000px;margin:0 auto;padding:12px 16px}
        .account-container .card{border-radius:14px;border:1px solid #e5e5e5;box-shadow:0 2px 8px rgba(0,0,0,0.05);background:white}
        .account-container .card {padding:24px}
        .account-container .section-title{font-size:20px;font-weight:600;margin-bottom:6px;color:#111827}
        .account-container label{font-size:14px;font-weight:600;color:#333;display:block;margin-bottom:6px}
        .account-container .muted, .account-container .small-muted{color:#555}
        .account-container .form-input{padding:10px 12px;border-radius:10px;border:1px solid #ddd;box-shadow:none}
        .account-container .form-input:focus{outline:none;box-shadow:0 0 0 6px rgba(198,40,40,0.06);border-color:#C62828}
        .account-container .btn{border-radius:8px;padding:10px 14px;font-weight:600}
        .account-container .btn-right{display:flex;justify-content:flex-end}
        .security-panel{background:#fff4f4;border-left:4px solid #d32f2f;border-radius:8px;padding:16px}
        .account-container .card + .card{margin-top:18px}
    </style>

    <div class="account-container">
    <div class="card card-padding-lg">
        <div class="mb-4">
            <div class="text-sm text-gray-500">Account Settings</div>
            <h1 class="heading-primary">Account Settings — Manage your security, identity, and account details.</h1>
        </div>

        @if(session('success'))
            <div class="card card-padding-md" style="border-left:4px solid var(--color-success);margin-bottom:16px;">
                <div class="text-sm" style="color:var(--color-success)">{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="card card-padding-md" style="border-left:4px solid var(--color-danger);margin-bottom:16px;">
                <div class="text-sm" style="color:var(--color-danger)">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Your Account Info -->
        <div class="card mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="section-title">Your Account Info</div>
                    <div class="small-muted">Read-only account details</div>
                </div>
            </div>

            <div class="mt-4 readonly-panel">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="small-muted uppercase text-xs">Username</label>
                        <input type="text" class="form-input w-full" value="{{ $admin->name }}" disabled>
                    </div>
                    <div>
                        <label class="small-muted uppercase text-xs">Email</label>
                        <input type="text" class="form-input w-full" value="{{ $admin->email }}" disabled title="{{ $admin->email }}">
                    </div>
                    <div>
                        <label class="small-muted uppercase text-xs">Phone Number</label>
                        <input type="text" class="form-input w-full" value="{{ $admin->phone_number ?? 'Not set' }}" disabled>
                    </div>
                    <div>
                        <label class="small-muted uppercase text-xs">Account Created</label>
                        <input type="text" class="form-input w-full" value="{{ $admin->created_at->format('M d, Y') }}" disabled>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Email -->
        <div class="card mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="section-title">Update Email</div>
                    <div class="muted">Change your account email address. An OTP will be sent to your current email for verification.</div>
                </div>
            </div>

            <form action="{{ route('account.email-update') }}" method="POST" class="mt-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="small-muted">New Email</label>
                        <input type="email" name="new_email" value="{{ old('new_email') }}" class="form-input w-full" placeholder="newemail@example.com" required>
                    </div>
                    <div>
                        <label class="small-muted">Confirm New Email</label>
                        <input type="email" name="new_email_confirmation" class="form-input w-full" placeholder="Confirm new email" required>
                    </div>
                    <div>
                        <label class="small-muted">Current Password</label>
                        <input type="password" name="current_password" class="form-input w-full" placeholder="Enter current password" required>
                    </div>
                    <div class="flex items-end">
                        <button class="btn btn-primary w-full md:w-auto" type="submit">Request Email Change</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Update Phone Number -->
        <div class="card mb-6">
            <div>
                <div class="section-title">Update Phone Number</div>
                <div class="muted">Your phone number is required to receive OTP codes for security verification.</div>
            </div>

            <form action="{{ route('account.phone-update') }}" method="POST" class="mt-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="small-muted">Phone Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $admin->phone_number) }}" class="form-input w-full" placeholder="09XXXXXXXXX" required>
                    </div>
                    <div>
                        <label class="small-muted">Current Password</label>
                        <input type="password" name="current_password" class="form-input w-full" placeholder="Enter current password" required>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button class="btn btn-success" type="submit">Update Phone Number</button>
                </div>
            </form>
        </div>

        <!-- Change Username -->
        <div class="card mb-6">
            <div>
                <div class="section-title">Change Username</div>
                <div class="muted">Changing your username requires SMS verification for security.</div>
            </div>

            <form action="{{ route('account.username-change') }}" method="POST" class="mt-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="small-muted">New Username</label>
                        <input type="text" name="new_username" value="{{ old('new_username') }}" class="form-input w-full" placeholder="Enter new username" required>
                    </div>
                    <div>
                        <label class="small-muted">Current Password</label>
                        <input type="password" name="current_password" class="form-input w-full" placeholder="Enter current password" required>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button class="btn btn-primary" type="submit">Request Username Change</button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="card mb-6">
            <div>
                <div class="section-title">Change Password</div>
                <div class="muted">Changing your password requires SMS verification for security.</div>
            </div>

            <form action="{{ route('account.password-change') }}" method="POST" class="mt-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="small-muted">Current Password</label>
                        <input type="password" name="current_password" class="form-input w-full" placeholder="Enter current password" required>
                    </div>
                    <div>
                        <label class="small-muted">New Password</label>
                        <input type="password" name="new_password" class="form-input w-full" placeholder="Enter new password (min 8 chars)" required>
                    </div>
                    <div>
                        <label class="small-muted">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" class="form-input w-full" placeholder="Confirm new password" required>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button class="btn btn-danger" type="submit">Request Password Change</button>
                </div>
            </form>
        </div>

        <div class="card" style="background:#fff4f4;border-left:4px solid #d32f2f;padding:16px;border-radius:8px">
            <div class="flex items-start gap-3">
                <div style="color:#d32f2f;font-size:18px">⚠️</div>
                <div>
                    <div style="font-weight:600;color:#333">Security Notice</div>
                    <ul class="text-sm mt-2 space-y-1" style="color:#555">
                        <li><strong>Email changes:</strong> OTP sent to your current email</li>
                        <li><strong>Username & Password changes:</strong> OTP sent via SMS</li>
                        <li><strong>Phone number changes:</strong> Requires current password</li>
                    </ul>
                    <div class="small-muted mt-2">Make sure you have access to your email and phone to receive OTP codes.</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Minimal client behavior; server validates and handles flows.
    </script>
@endsection