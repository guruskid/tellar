<!doctype html>
<html lang="en">
<body style="font-family:Arial,sans-serif;line-height:1.6;color:#24364b">
    <div style="max-width:640px;margin:auto;padding:24px">
        <img src="{{ asset('images/logo.png') }}" alt="Tellar" width="130">
        <div style="white-space:pre-wrap;margin:24px 0">{{ $mailData['body'] }}</div>
        @if (!empty($mailData['unsubscribeUrl']))
            <p style="font-size:12px;color:#666">If you no longer want campaign emails, <a href="{{ $mailData['unsubscribeUrl'] }}">unsubscribe here</a>.</p>
        @endif
    </div>
</body>
</html>
