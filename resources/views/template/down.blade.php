<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Children's Day - Tellar</title>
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
                                            🎉 Hey {{ $mailData['name'] }}! 👋  
                                            <br><br>
                                            It’s May 27th – and you know what that means? It’s <strong>Children’s Day</strong>! 🧒👧💃  
                                            <br><br>
                                            Whether you're a super parent, cool aunt/uncle, or the favorite big sibling – today’s all about celebrating the little champs who bring sunshine, noise, and endless “why?” questions into our lives. 😅☀️  
                                            <br><br>
                                            At Tellar, we know how much you do to keep them smiling – from topping up data for their cartoons to paying bills so the lights stay on for bedtime stories.  
                                            <br><br>
                                            You’re a real-life superhero 🦸‍♂️🦸‍♀️ — and we’re proud to be your sidekick. 💙  
                                            <br><br>
                                            Give your little one an extra hug today — and maybe sneak in a little sweet treat too 😉🍬  
                                            <br><br>
                                            <strong>Happy Children’s Day</strong> from your Tellar family!  
                                            <br>
                                            We love you — and your mini-you’s too! 💙
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 32px; text-align: center;">
                                            <a href="https://tellar.ng/" style="background-color: #0071cc; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; display: inline-block;">Top Up for Your Champs</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 40px; color: #2A3E52; text-align: left;">
                                            <strong>Team Tellar 💙</strong><br>
                                            Helping families shine — one top-up at a time.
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
