<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> {{ $mailData['transactionType'] }} Failed </title>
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
            .verify-button {
                padding: 25px 0 !important;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" style="margin: 20px auto 10px; width: 80%; max-width: 600px;" width="80%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="center" class="top" valign="top" style="padding-top: 72px; padding-bottom: 48px;">
                <a href="#" style="color: #3999c1 !important;">
                    <img src="{{ URL('/images/logo.png') }}" alt="Logo" width="159" style="height: auto; line-height: 100%; border: 0; outline: none; text-decoration: none;">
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
                                                        <span style="font-weight: bold; color: #0071cc;">My Boss,</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color: #2A3E52; padding-top: 16px;">
                                                        We regret to inform you that your top-up could not be processed due to a network failure.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color: #2A3E52; padding-top: 16px;">
                                                            Details:
                                                            <br>
                                                            - Amount: <strong>@currency($mailData['amount'])</strong>
                                                            <br>
                                                            - Provider: <strong>{{ $mailData['network'] }}</strong>
                                                            <br>
                                                            - Recipient Number: <strong>{{ $mailData['number'] }}</strong>
                                                            <br>
                                                            - Transaction ID: <strong>{{ $mailData['transact'] }}</strong>
                                                            <br><br>
                                                            Please check the recipient number and try again later. If the issue persists, we recommend contacting your provider for assistance.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color: #2A3E52; padding-top: 16px;">
                                                        If you encounter any issues or have questions, please contact us immediately at <a href="mailto:support@tellar.ng" style="color: #4F8DF9 !important; text-decoration: none;">support@tellar.ng</a>.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size: 14px; line-height: 16px; padding-top: 16px;">
                                                        Need further assistance? Contact <a href="mailto:support@tellar.ng" style="color: #4F8DF9 !important; text-decoration: none;">support@tellar.ng</a>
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
    </table>
</body>
</html>
