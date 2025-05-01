<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy New Month & Workers' Day - Tellar</title>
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
                                            {{ $mailData['name'] }}! 👋
                                            <br><br>
                                            Welcome to a fresh new month! And guess what?  
                                            It’s <strong>Workers’ Day</strong> — so we’re celebrating <strong>YOU</strong>: the real MVP who grinds, hustles, creates, builds, and makes things happen! 💼💪
                                            <br><br>
                                            Whether you’re working from home, in traffic, at the office, or running your own thing — you deserve all the love, data, and NEPA light this month can bring! 🔌📱
                                            <br><br>
                                            Here’s our little Tellar toast to you:
                                            <br><br>
                                            💙 May your hustle pay like MMM in 2016 (but legal o 😂) <br>
                                            💙 May your data last longer than a 9–5 shift <br>
                                            💙 May your wallet be fuller than a Lagos danfo <br>
                                            💙 And may your month be smoother than your boss's network signal during Zoom calls
                                            <br><br>
                                            Thanks for always choosing Tellar — where we make your everyday transactions faster than your crush’s reply, easier, and totally stress-free!
                                            <br><br>
                                            ✨ Let’s make this month one to remember.  
                                            Top up. Pay bills. Share DataPins. And shine like the hardworking star you are!
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 32px; text-align: center;">
                                            <a href="https://tellar.ng/" style="background-color: #0071cc; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; display: inline-block;">Top Up Now</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 40px; color: #2A3E52; text-align: left;">
                                            Cheers to wins ahead, <br><br>
                                            <strong>Team Tellar 💙</strong><br>
                                            Making work (and bills) less wahala since day one.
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
