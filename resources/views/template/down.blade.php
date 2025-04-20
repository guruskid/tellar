<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Easter - Tellar</title>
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
            line-height: 22px;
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
                <a href="#" style="color: #3999c1 !important;">
                    <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" width="159" style="height: auto; border: 0;">
                </a>
            </td>
        </tr>
        <tr>
            <td align="center">
                <div style="border: 1px solid rgba(223, 226, 230, 0.6); border-radius: 4px;">
                    <table class="container" width="100%" style="max-width: 600px; margin: 0 auto; padding: 0; clear: both;" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="padding: 48px;">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td style="color: #2A3E52; padding-top: 16px; text-align: left;">
                                            {{ $mailData['name'] }},
                                            <br><br>
                                            This Easter, we’re sending a little extra love to <strong>YOU</strong>! 💙 Thank you for being such an amazing part of the Tellar journey. We couldn’t do it without your trust and support, and we’re so grateful to have you with us. You’re not just a user, you’re the heart of what makes Tellar special!
                                            <br><br>
                                            As you celebrate this season of new beginnings, may your days be filled with joy, laughter, and lots of sweet moments (and maybe a few chocolate eggs too 😉). We’re cheering you on in everything you do!
                                            <br><br>
                                            Enjoy your Easter, and know that we’re always here to make your life a little easier. 🌼✨
                                            <br><br>
                                            With love and gratitude,  
                                            <br>
                                            The Tellar Team 💙
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 20px; text-align: center;">
                                            <a href="https://tellar.ng/" style="background-color: #0071cc; color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: inline-block;">Visit Tellar</a>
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
