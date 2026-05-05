@extends('emails.layouts.base')

@section('content')
    <h2>Your Enrollment Verification Code</h2>
    
    <p>Hi there! 👋</p>
    
    <p>You requested to verify your enrollment at <strong>{{ $appName }}</strong>. Use the code below to complete your registration:</p>
    
    <div class="code-container">
        <div class="code-label">Verification Code</div>
        <div class="code-value" id="otp-code">{{ $code }}</div>
        <button class="copy-button" onclick="copyToClipboard('{{ $code }}')">
            📋 Copy Code
        </button>
    </div>
    
    <div class="info-box">
        <p><strong>⏱️ Valid for 5 minutes:</strong> This code will expire in 5 minutes for security reasons.</p>
    </div>
    
    <div class="warning-box">
        <p><strong>⚠️ Security Notice:</strong> Never share this code with anyone. Our team will never ask for your verification code.</p>
    </div>
    
    <div class="divider"></div>
    
    <p style="font-size: 13px; color: #718096;">
        If you didn't request this code, please ignore this email. Your account is safe.
    </p>
@endsection
