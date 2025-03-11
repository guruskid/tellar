<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Failed Transaction Return</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            width: 100%;
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            text-align: center;
            line-height: 22px;
            color: #2A3E52;
        }
        .main-table {
            margin: 20px auto;
            width: 80%;
            max-width: 600px;
        }
        .top {
            padding: 72px 0 48px;
        }
        .content {
            padding: 48px;
        }
        .container {
            border: 1px solid rgba(223, 226, 230, 0.6);
            border-radius: 4px;
            background: #f9f9f9;
            padding: 20px;
        }
        a {
            color: #0071cc;
            text-decoration: none;
        }
        /* Responsive Styles */
        @media only screen and (max-width: 520px) {
            .main-table {
                width: 90% !important;
            }
            .top {
                padding: 33px 0 37px !important;
            }
            .content {
                padding: 24px 29px !important;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="center" class="top">
                <a href="#">
                    <img src="{{ URL('/images/logo.png') }}" alt="Logo" width="159" style="border: 0;">
                </a>
            </td>
        </tr>
        <tr>
            <td align="center">
                <div class="container">
                    <table class="content" width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                            <td style="font-size: 24px; font-weight: bold; color: #1B2653;">
                                My Boss,
                            </td>
                        </tr>
                        <tr>
                            <td style="padding-top: 16px;">
                                We regret to inform you that your top-up could not be processed due to a network failure. The amount for this transaction has been returned to your wallet.
                            </td>
                        </tr>
                        <tr>
                            <td style="padding-top: 16px;">
                                <strong>Details:</strong>
                                <br>
                                - Service: <strong>{{ $mailData['type'] }}</strong>
                                <br>
                                - Amount: <strong>@currency($mailData['amount'])</strong>
                                <br>
                                - Transaction ID: <strong>{{ $mailData['reference'] }}</strong>
                                <br><br>
                                Please check the recipient number and try again later. If the issue persists, we recommend contacting your network provider for assistance.
                            </td>
                        </tr>
                        <tr>
                            <td style="padding-top: 16px;">
                                If you encounter any issues or have questions, please contact us immediately at 
                                <a href="mailto:support@tellar.ng">support@tellar.ng</a>.
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 14px; padding-top: 16px;">
                                Need further assistance? Contact 
                                <a href="mailto:support@tellar.ng">support@tellar.ng</a>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
