<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Re: {{ $message->subject }}</title>
</head>
<body>
    <h2>Re: {{ $message->subject }}</h2>
    
    <p>Hello {{ $message->name }},</p>
    
    <p>Thank you for contacting us. Here is our reply to your message:</p>
    
    <div style="background-color: #f5f5f5; padding: 15px; margin: 20px 0; border-left: 4px solid #4f46e5;">
        <p style="white-space: pre-wrap;">{{ $reply }}</p>
    </div>
    
    <p>Your original message:</p>
    <div style="background-color: #f9f9f9; padding: 15px; margin: 20px 0;">
        <p style="white-space: pre-wrap;">{{ $message->message }}</p>
    </div>
    
    <p>Best regards,<br>Support Team</p>
</body>
</html>

