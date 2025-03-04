<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Request Received</title>
    <style>
        /* General Styles */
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

        /* Responsive Styles */
        @media only screen and (max-width: 520px) {
            .main-table {
                width: 90% !important;
            }
            .top {
                padding-top: 33px !important;
                padding-bottom: 37px !important;
            }
            .content {
                padding: 24px 29px !important;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" style="margin: 20px auto 10px; width: 80%; max-width: 600px;" width="80%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="center" class="top" valign="top" style="padding-top: 72px; padding-bottom: 48px;">
                <a href="#" style="color: #3999c1 !important;">
                    <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" width="159" style="height: auto; line-height: 100%; border: 0; outline: none; text-decoration: none;">
                </a>
            </td>
        </tr>
        <tr>
            <td align="center" valign="top">
                <!-- BODY -->
                <div style="border: 1px solid rgba(223, 226, 230, 0.6); border-radius: 4px; background-image: url(https://d1pgqke3goo8l6.cloudfront.net/DNHYRhpZQ2G5MrcSDPDm_help%20wave%402x.png); background-repeat: no-repeat; background-position: bottom -3px right -3px; background-size: 36%;">
                    <table class="container" width="100%" style="width: 100%; max-width: 600px; margin: 0 auto; padding: 0; clear: both;" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="padding: 0;">
                                <table class="row" width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td class="content" style="padding: 48px;">
                                            <table class="row" width="100%" cellpadding="0" cellspacing="0" border="0">
                                                <tr>
                                                    <td style="font-size: 24px; line-height: 38px; color: #1B2653;">
                                                        <span style="font-weight: bold; color: #0071cc;">Hello, {{ $mailData['name'] }}!</span> Your support request has been received.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color: #2A3E52; padding-top: 16px;">
                                                        <strong>Request Details:</strong>
                                                        <ul style="text-align: left; padding-left: 20px;">
                                                            <li><strong>Subject:</strong> {{ $mailData['subject'] }}</li>
                                                            <li><strong>Email:</strong> {{ $mailData['email'] }}</li>
                                                            <li><strong>Phone:</strong> {{ $mailData['mobile'] }}</li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color: #2A3E52; padding-top: 16px;">
                                                        <strong>Your Message:</strong>
                                                        <p style="background: #f8f9fa; padding: 10px; border-left: 4px solid #0071cc; text-align: left;">{{ $mailData['message'] }}</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color: #2A3E52; padding-top: 16px;">
                                                        Our team will get back to you shortly. Thank you for reaching out!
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
                            </td>
                        </tr>
                    </table>
                </div>
                <!-- BODY END -->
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
