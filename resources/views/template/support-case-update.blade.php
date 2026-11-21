<!doctype html>
<html lang="en">
<body style="font-family:Arial,sans-serif;line-height:1.6;color:#24364b">
    <h2>Support case update</h2>
    <p>Hello {{ $mailData['name'] }},</p>
    <p>Your Tellar support case #{{ $mailData['caseId'] }} is now <strong>{{ $mailData['status'] }}</strong>.</p>
    @if (!empty($mailData['note']))
        <p>Support note: {{ $mailData['note'] }}</p>
    @endif
    <p>Visit your account to view the case history.</p>
</body>
</html>
