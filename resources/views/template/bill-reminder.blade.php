<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your bill reminder</title>
</head>
<body style="font-family: Arial, sans-serif; color: #24364b; line-height: 1.6; margin: 0; padding: 0; background: #f6f8fb;">
    <div style="max-width: 600px; margin: 32px auto; padding: 28px; border: 1px solid #e5eaf0; border-radius: 12px; background: #ffffff;">
        <img src="{{ asset('images/logo.png') }}" alt="Tellar" width="130" style="display: block; border: 0; max-width: 100%; height: auto;">

        <h2 style="margin: 24px 0 16px;">Your bill reminder</h2>

        <p>Hello {{ $mailData['name'] }},</p>

        <p>You asked Tellar to remind you about <strong>{{ $mailData['label'] }}</strong>.</p>

        <ul style="padding-left: 20px;">
            <li>Service: {{ $mailData['service'] }}</li>
            <li>Provider: {{ $mailData['provider'] }}</li>
            <li>Phone or meter: {{ $mailData['recipient'] }}</li>
            <li>Reminder date: {{ \Illuminate\Support\Carbon::parse($mailData['remindAt'])->format('M d, Y h:i A') }}</li>
        </ul>

        <p>This reminder does not make a payment. Review the details before paying.</p>

        <p>
            <a href="{{ $mailData['purchaseUrl'] ?? route('home') }}" style="display: inline-block; padding: 10px 18px; background: #24364b; color: #ffffff; text-decoration: none; border-radius: 6px;">Review and buy now</a>
        </p>
    </div>
</body>
</html>