<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Message</title>
</head>
<body>
    <h2>New Contact Message</h2>
    
    <p><strong>From:</strong> {{ $message->name }} ({{ $message->email }})</p>
    <p><strong>Subject:</strong> {{ $message->subject }}</p>
    
    <h3>Message:</h3>
    <p>{{ $message->message }}</p>
    
    <p><small>Received: {{ $message->created_at->format('F j, Y g:i A') }}</small></p>
</body>
</html>

