<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Downtime & Price Change Notice</title>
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
            color: #AAB2BA;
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
                                        <td style="font-size: 24px; line-height: 38px; color: #1B2653;">
                                            <strong>{{$mailData['name']}},</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: #2A3E52; padding-top: 16px; text-align: left;">
                                            We sincerely apologize for the recent service downtime and the sudden changes in our data pricing. Due to the Tariff hike by Telcos, our operations were affected.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: #2A3E52; padding-top: 16px; text-align: left;">
                                            We at Tellar are dedicated to providing the best value, and we are working hard to secure data pricing that is more user-friendly and reasonably priced. Our first goal is your satisfaction.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: #2A3E52; padding-top: 16px; text-align: left;">
                                            This month, our mantra is simple: <span style="font-weight: bold;">keeping everyone connected, no matter what</span>. 
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: #2A3E52; padding-top: 16px; text-align: left;">
                                            You can check available data plans on Tellar anytime. For feedback or complain, please visit our <a href="https://tellar.ng/support" style="color: #0071cc; text-decoration: none;">support page</a> or email us at <a href="mailto:support@tellar.ng" style="color: #0071cc; text-decoration: none;">support@tellar.ng</a>.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: #2A3E52; padding-top: 16px; font-weight: bold;">
                                            Remember, <em>all that glitters is Tellar, but you are the gold</em>—the heart of our journey.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top: 20px;">
                                            <a href="https://tellar.ng/support" style="background-color: #0071cc; color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: inline-block;">Visit Support Center</a>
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
