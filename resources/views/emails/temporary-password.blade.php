@extends('emails.layouts.base')

@section('content')
    <h2>Welcome to {{ config('app.name') }}! 🎉</h2>
    
    <p>Hi {{ $userName }},</p>
    
    <p>Your account has been successfully created{{ isset($isGoogleUser) && $isGoogleUser ? ' via Google Sign-In' : '' }}. We're excited to have you on board!</p>
    
    @if(isset($isGoogleUser) && $isGoogleUser)
        <div class="info-box">
            <p><strong>📱 Primary Login Method:</strong> You can sign in anytime using your Google account (@my.cspc.edu.ph or @cspc.edu.ph).</p>
        </div>
        
        <p>For your convenience, we've also created a <strong>backup password</strong> that you can use to log in if you ever need to access your account without Google:</p>
    @else
        <p>Here is your temporary password to access your account:</p>
    @endif
    
    <div class="code-container">
        <div class="code-label">{{ isset($isGoogleUser) && $isGoogleUser ? 'Backup Password' : 'Temporary Password' }}</div>
        <div class="code-value" id="password">{{ $password }}</div>
        <button class="copy-button" onclick="copyToClipboard('{{ $password }}')">
            📋 Copy Password
        </button>
    </div>
    
    <div class="warning-box">
        <p><strong>⚠️ Security Reminder:</strong> For your security, we recommend changing this password after your first login. Keep this password confidential and never share it with anyone.</p>
    </div>
    
    <div class="divider"></div>
    
    <h2>How to Log In</h2>
    
    @if(isset($isGoogleUser) && $isGoogleUser)
        <p><strong>Option 1: Google Sign-In (Recommended)</strong></p>
        <ol style="margin-left: 20px; margin-bottom: 16px;">
            <li>Go to <a href="{{ config('app.url') }}/login">{{ config('app.url') }}/login</a></li>
            <li>Click "Sign in with your CSPC Email"</li>
            <li>Sign in with your Google account</li>
        </ol>
        
        <p><strong>Option 2: Email & Password (Backup)</strong></p>
        <ol style="margin-left: 20px; margin-bottom: 16px;">
            <li>Go to <a href="{{ config('app.url') }}/login">{{ config('app.url') }}/login</a></li>
            <li>Enter your email: <strong>{{ $userEmail }}</strong></li>
            <li>Enter the backup password above</li>
        </ol>
    @else
        <ol style="margin-left: 20px; margin-bottom: 16px;">
            <li>Go to <a href="{{ config('app.url') }}/login">{{ config('app.url') }}/login</a></li>
            <li>Enter your email: <strong>{{ $userEmail }}</strong></li>
            <li>Enter the temporary password above</li>
            <li>Change your password in your profile settings</li>
        </ol>
    @endif
    
    <div style="text-align: center; margin: 32px 0;">
        <a href="{{ config('app.url') }}/login" class="button">
            🔐 Log In Now
        </a>
    </div>
    
    <div class="divider"></div>
    
    <p style="font-size: 13px; color: #718096;">
        If you didn't create this account, please ignore this email or contact support if you have concerns.
    </p>
@endsection
