<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy New Month - Tellar</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            background: #ffffff;
            width: 100%;
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            text-align: center;
            line-height: 24px;
            color: #2A3E52;
        }
        @media only screen and (max-width: 520px) {
            .main-table {
                width: 90% !important;
            }
            .content {
                padding: 24px 29px !important;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" style="margin: 20px auto 10px; width: 80%; max-width: 600px;" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="center" style="padding-top: 72px; padding-bottom: 48px;">
                <a href="https://tellar.ng" style="color: #3999c1 !important;">
                    <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" width="159" style="height: auto; border: 0;">
                </a>
            </td>
        </tr>
        <tr>
            <td align="center">
                <div style="border: 1px solid rgba(223, 226, 230, 0.6); border-radius: 4px;">
                    <table class="container" width="100%" style="max-width: 600px; margin: 0 auto; padding: 0;" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="padding: 48px;">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td style="color: #2A3E52; text-align: left;">
                                            🎉 <strong>Hey {{ $mailData['name'] }}, Happy New Month!</strong> 🌟  
                                            <br><br>
                                            Welcome to <strong>August</strong> — a brand-new chapter filled with fresh vibes, better wins, and unstoppable energy!  
                                            <br><br>
                                            We’re super grateful to have *you* as part of the Tellar family. 💙  
                                            This month, we’re serving you:  
                                            <ul style="text-align: left; padding-left: 18px; line-height: 28px;">
                                                <li>⚡️ Faster top-ups</li>
                                                <li>💸 Seamless payments</li>
                                                <li>🎁 A sprinkle of sweet surprises (stay tuned 👀)</li>
                                            </ul>
                                            You’re not just a user — you’re a Tellar superstar, and we’re rooting for your glow-up every step of the way. 🚀  
                                            <br><br>
                                            Let’s make this August unforgettable. Go ahead — crush your goals, stay connected, and keep shining.  
                                            <br><br>
                                            #TeamTellar  
                                            #TellarVibesOnly 💫  
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 32px; text-align: center;">
                                            <a href="https://tellar.ng/" style="background-color: #0071cc; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; display: inline-block;">Top Up & Shine ✨</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 40px; color: #2A3E52; text-align: left;">
                                            🫶🏾 With love,  
                                            <br><strong>Your Tellar Squad 🚀</strong>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
        <tr>
            <td style="padding: 20px; text-align: center; font-size: 12px; color: #666;">
                &copy; {{ date('Y') }} Tellar. All Rights Reserved.
            </td>
        </tr>
    </table>
</body>
</html>
