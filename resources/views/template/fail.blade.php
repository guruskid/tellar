<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mailData['transactionType'] }} Failed - Tellar</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            background-color: #f6f9fc;
            width: 100%;
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            line-height: 24px;
            color: #2A3E52;
        }

        .main-table {
            margin: 30px auto;
            width: 90%;
            max-width: 600px;
            background-color: #ffffff;
            border-radius: 8px;
            border: 1px solid #e5e9f2;
            overflow: hidden;
        }

        .header {
            /* background-color: #0071cc; */
            padding: 40px 0;
        }

        .header img {
            width: 160px;
            height: auto;
        }

        .content {
            padding: 40px 50px;
            text-align: left;
        }

        h1 {
            color: #1B2653;
            font-size: 22px;
            margin-bottom: 10px;
        }

        p {
            margin: 10px 0;
        }

        a {
            color: #0071cc;
            text-decoration: none;
        }

        .details {
            background-color: #f1f6fc;
            border: 1px solid #e3edf9;
            border-radius: 6px;
            padding: 15px 20px;
            margin-top: 20px;
            font-size: 15px;
            color: #2A3E52;
        }

        .cta {
            text-align: center;
            margin-top: 30px;
        }

        .cta a {
            background-color: #0071cc;
            color: #ffffff !important;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: bold;
            display: inline-block;
        }

        .footer {
            text-align: center;
            padding: 30px;
            font-size: 13px;
            color: #8b97a5;
        }

        @media only screen and (max-width: 520px) {
            .content {
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" cellspacing="0" cellpadding="0" border="0">
        <!-- Header -->
        <tr>
            <td class="header" align="center">
                <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo">
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td class="content">
                <h1>{{ $mailData['transactionType'] }} Failed</h1>
                <p>Hi {{ $mailData['name'] ?? 'there' }},</p>

                <p>We regret to inform you that your transaction could not be processed due to a network failure.</p>

                <div class="details">
                    <strong>Transaction Details:</strong><br>
                    Amount: <strong>@currency($mailData['amount'])</strong><br>
                    Provider: <strong>{{ $mailData['network'] }}</strong><br>
                    Recipient Number: <strong>{{ $mailData['number'] }}</strong><br>
                    Transaction ID: <strong>{{ $mailData['transact'] }}</strong>
                </div>

                <p style="margin-top:20px;">Please verify the recipient number and try again later. If the issue persists, feel free to contact our support team for further assistance.</p>

                <p style="margin-top: 25px;">Need help? Contact us at 
                    <a href="mailto:support@tellar.ng">support@tellar.ng</a>.
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td class="footer">
                &copy; {{ date('Y') }} Tellar. All rights reserved.<br>
                You received this email because you made a transaction on 
                <a href="https://tellar.ng" style="color:#0071cc;">Tellar.ng</a>.
            </td>
        </tr>
    </table>
</body>
</html>
