<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP - Tellar</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            padding: 0;
            background: #f6f9fc;
            width: 100%;
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            text-align: center;
            line-height: 24px;
            color: #2A3E52;
        }

        a {
            color: #0071cc;
            text-decoration: none;
        }

        /* Main Container */
        .main-table {
            margin: 40px auto;
            width: 80%;
            max-width: 600px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e6ecf1;
        }

        .logo {
            padding-top: 40px;
            padding-bottom: 20px;
        }

        .content {
            padding: 40px 50px;
            text-align: left;
        }

        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: #0071cc;
            letter-spacing: 6px;
            text-align: center;
            margin: 30px 0;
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

        /* Responsive */
        @media only screen and (max-width: 520px) {
            .main-table {
                width: 90% !important;
            }

            .content {
                padding: 24px 25px !important;
            }

            .otp-code {
                font-size: 28px !important;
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
                <p style="font-size: 20px; font-weight: bold; color: #1B2653; margin: 0 0 10px;">{{ ucfirst($mailData['fName']) }} {{ ucfirst($mailData['lName']) }},</p>
                <p>
                    To ensure the security of your Tellar account, please use the verification code below to complete your password reset request.
                </p>

                <div class="otp-code">
                    {{ $mailData['OTP'] }}
                </div>

                <p>
                    If you didn’t request this OTP, please ignore this email or contact our support team immediately.
                </p>

                <p style="margin-top: 24px;">
                    Best regards,<br>
                    <strong style="color: #0071cc;">The Tellar Team</strong>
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
