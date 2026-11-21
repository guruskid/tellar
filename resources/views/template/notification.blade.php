<!doctype html>
<html lang="en">
<body style="font-family:Arial,sans-serif;line-height:1.6;color:#24364b">
    <h2>{{ $mailData['title'] ?? 'Tellar update' }}</h2>
    <p>Hello {{ $mailData['name'] ?? 'there' }},</p>
    <p>{!! nl2br(e($mailData['body'] ?? '')) !!}</p>
    @if (!empty($mailData['url']))
        <p><a href="{{ $mailData['url'] }}" style="display:inline-block;padding:10px 18px;background:#0d6efd;color:#fff;text-decoration:none;border-radius:6px">Open Tellar</a></p>
        <p style="font-size:12px;color:#6c757d">If the button does not work, copy this link: {{ $mailData['url'] }}</p>
    @endif
    <p style="font-size:12px;color:#6c757d">Tellar never asks for your password, PIN, or one-time codes by email.</p>
</body>
</html>
