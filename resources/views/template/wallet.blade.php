<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet Top-Up Successful - Tellar</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            padding: 0;
            background: #f6f9fc;
            width: 100%;
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            line-height: 24px;
            color: #2A3E52;
            text-align: center;
        }

        a {
            color: #0071cc;
            text-decoration: none;
        }

        /* Main Table */
        .main-table {
            margin: 40px auto;
            width: 80%;
            max-width: 600px;
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid #e6ecf1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .logo {
            padding-top: 40px;
            padding-bottom: 10px;
        }

        .content {
            padding: 40px 50px;
            text-align: left;
        }

        .details {
            margin-top: 20px;
            background: #f1f8ff;
            border: 1px solid #d9ebff;
            border-radius: 6px;
            padding: 15px 20px;
            line-height: 26px;
            color: #1B2653;
        }

        .footer {
            padding: 20px 40px 40px;
            font-size: 14px;
            color: #AAB2BA;
            text-align: center;
        }

        .footer a {
            color: #0071cc;
        }

        /* Responsive Styles */
        @media only screen and (max-width: 520px) {
            .main-table {
                width: 90% !important;
            }

            .content {
                padding: 24px 25px !important;
            }

            .details {
                padding: 12px 16px !important;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center" class="logo">
                <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" width="150" style="height:auto;">
            </td>
        </tr>
        <tr>
            <td class="content">
                <p style="font-size: 20px; font-weight: bold; color: #1B2653; margin: 0 0 10px;">
                    Hi {{ ucfirst($mailData['fname']) }} {{ ucfirst($mailData['lname']) }},
                </p>
                <p>
                    Your wallet top-up was successful! 🎉  
                    Here are the details of your transaction:
                </p>

                <div class="details">
                    <strong>Transaction ID:</strong> {{ $mailData['transact'] }}<br>
                    <strong>Amount:</strong> @currency($mailData['amount'])<br>
                    <strong>Status:</strong> <span style="color: green;">Successful</span><br>
                    <strong>Date:</strong> {{ date('M d, Y h:i A') }}
                </div>

                <p style="margin-top: 24px;">
                    If you encounter any issues or have questions, please reach out to us immediately at  
                    <a href="mailto:support@tellar.ng">support@tellar.ng</a>.
                </p>

                <p style="margin-top: 24px;">
                    Thank you for trusting <strong style="color: #0071cc;">Tellar</strong>.<br>
                    We’re happy to have you onboard.
                </p>
            </td>
        </tr>
        <tr>
            <td class="footer">
                Need help? Contact <a href="mailto:support@tellar.ng">support@tellar.ng</a><br>
                &copy; {{ date('Y') }} Tellar. All rights reserved.
            </td>
        </tr>
    </table>
</body>
</html>
