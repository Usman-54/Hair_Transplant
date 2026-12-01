
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reply to Your Message</title>
</head>
<body style="font-family: Arial, sans-serif;">

    <h2>Hello {{ $contactMessage->name }},</h2>

    <p>Thank you for contacting us.</p>

    <h3>Our Reply:</h3>

    <div style="padding: 15px; background: #f5f5f5;">
        {!! nl2br(e($contactMessage->admin_reply)) !!}
    </div>

    <hr>

    <h3>Your Original Message:</h3>

    <p>{{ $contactMessage->message }}</p>

    <p>
        Best regards,<br>
        Administration Team
    </p>

</body>
</html>
