<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? config('app.name') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f4f4f7;
            padding: 20px;
        }
        
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: #ffffff;
        }
        
        .email-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .email-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .email-body {
            padding: 40px 30px;
        }
        
        .email-body h2 {
            font-size: 20px;
            color: #1a202c;
            margin-bottom: 16px;
        }
        
        .email-body p {
            font-size: 15px;
            color: #4a5568;
            margin-bottom: 16px;
        }
        
        .code-container {
            background-color: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin: 24px 0;
            position: relative;
        }
        
        .code-label {
            font-size: 12px;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .code-value {
            font-family: 'Courier New', Courier, monospace;
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            letter-spacing: 2px;
            padding: 12px;
            background-color: #ffffff;
            border-radius: 6px;
            border: 1px solid #cbd5e0;
            text-align: center;
            user-select: all;
            -webkit-user-select: all;
            -moz-user-select: all;
            -ms-user-select: all;
        }
        
        .copy-button {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 20px;
            background-color: #667eea;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            border: none;
            transition: background-color 0.2s;
        }
        
        .copy-button:hover {
            background-color: #5568d3;
        }
        
        .info-box {
            background-color: #ebf8ff;
            border-left: 4px solid #4299e1;
            padding: 16px;
            margin: 24px 0;
            border-radius: 4px;
        }
        
        .info-box p {
            margin: 0;
            color: #2c5282;
            font-size: 14px;
        }
        
        .warning-box {
            background-color: #fffaf0;
            border-left: 4px solid #ed8936;
            padding: 16px;
            margin: 24px 0;
            border-radius: 4px;
        }
        
        .warning-box p {
            margin: 0;
            color: #7c2d12;
            font-size: 14px;
        }
        
        .button {
            display: inline-block;
            padding: 14px 32px;
            background-color: #667eea;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            margin: 20px 0;
        }
        
        .button:hover {
            background-color: #5568d3;
        }
        
        .email-footer {
            background-color: #f7fafc;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        
        .email-footer p {
            font-size: 13px;
            color: #718096;
            margin-bottom: 8px;
        }
        
        .email-footer a {
            color: #667eea;
            text-decoration: none;
        }
        
        .divider {
            height: 1px;
            background-color: #e2e8f0;
            margin: 24px 0;
        }
        
        @media only screen and (max-width: 600px) {
            .email-container {
                border-radius: 0;
            }
            
            .email-header {
                padding: 30px 20px;
            }
            
            .email-body {
                padding: 30px 20px;
            }
            
            .code-value {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>{{ config('app.name', 'DejaVote') }}</h1>
            <p>{{ $headerSubtitle ?? 'Secure Online Voting System' }}</p>
        </div>
        
        <div class="email-body">
            @yield('content')
        </div>
        
        <div class="email-footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>Camarines Sur Polytechnic Colleges</p>
            <p>
                <a href="{{ config('app.url') }}">Visit Website</a> | 
                <a href="{{ config('app.url') }}/login">Login</a>
            </p>
        </div>
    </div>
    
    <script>
        function copyToClipboard(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function() {
                    alert('Copied to clipboard!');
                }).catch(function(err) {
                    fallbackCopy(text);
                });
            } else {
                fallbackCopy(text);
            }
        }
        
        function fallbackCopy(text) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
                alert('Copied to clipboard!');
            } catch (err) {
                alert('Failed to copy. Please copy manually.');
            }
            document.body.removeChild(textArea);
        }
    </script>
</body>
</html>
