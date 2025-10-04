<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Request Received</title>
    <style>
        /* Reset and Base */
        body, table, td, p {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', Arial, sans-serif;
            color: #2A3E52;
        }

        body {
            background-color: #f4f8ff;
            font-size: 16px;
            line-height: 1.6;
            text-align: center;
        }

        /* Container */
        .main-table {
            width: 100%;
            max-width: 600px;
            margin: 40px auto;
            border-collapse: collapse;
        }

        .top {
            padding-top: 50px;
            padding-bottom: 40px;
        }

        /* Card */
        .card {
            background-color: #ffffff;
            border-radius: 10px;
            border: 1px solid #e1e7f0;
            box-shadow: 0 2px 10px rgba(0, 113, 204, 0.08);
            padding: 40px;
            text-align: left;
        }

        h1 {
            font-size: 22px;
            color: #0071cc;
            font-weight: 700;
            margin-bottom: 12px;
        }

        p {
            margin: 0;
            padding: 0;
            color: #2A3E52;
        }

        ul {
            padding-left: 20px;
            margin: 10px 0;
        }

        li {
            margin-bottom: 6px;
        }

        .message-box {
            background-color: #f8faff;
            border-left: 4px solid #0071cc;
            padding: 12px;
            margin-top: 8px;
            border-radius: 4px;
            word-break: break-word;
            color: #2A3E52;
        }

        .button {
            background-color: #0071cc;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 6px;
            display: inline-block;
            font-weight: 600;
            margin-top: 25px;
            box-shadow: 0 4px 10px rgba(0, 113, 204, 0.15);
            transition: background 0.3s ease;
        }

        .button:hover {
            background-color: #005fa3;
        }

        .footer {
            font-size: 13px;
            color: #7a8da6;
            padding: 30px 10px;
            text-align: center;
        }

        /* Responsive */
        @media only screen and (max-width: 520px) {
            .card {
                padding: 25px !important;
            }
            .main-table {
                width: 90% !important;
            }
            .top {
                padding-top: 30px !important;
                padding-bottom: 25px !important;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="center" class="top">
                <a href="https://tellar.ng" style="text-decoration: none;">
                    <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" width="150" style="display:block; border:0;">
                </a>
            </td>
        </tr>

        <tr>
            <td>
                <div class="card">
                    <h1>Hi {{ $mailData['name'] }},</h1>
                    <p>We’ve received your support request and our team is already on it.</p>

                    <br>

                    <p><strong>Request Details:</strong></p>
                    <ul>
                        <li><strong>Subject:</strong> {{ $mailData['subject'] }}</li>
                        <li><strong>Email:</strong> {{ $mailData['email'] }}</li>
                        <li><strong>Phone:</strong> {{ $mailData['mobile'] }}</li>
                    </ul>

                    <p><strong>Your Message:</strong></p>
                    <div class="message-box">
                        {{ $mailData['message'] }}
                    </div>

                    <p style="margin-top: 20px;">We’ll get back to you shortly. Thank you for reaching out to Tellar Support!</p>

                    <a href="https://tellar.ng/support" class="button">Visit Support Center</a>
                </div>
            </td>
        </tr>

        <tr>
            <td class="footer">
                &copy; {{ date('Y') }} Tellar. All Rights Reserved.<br>
                Powered by <strong style="color:#0071cc;">Tellar</strong>
            </td>
        </tr>
    </table>
</body>
</html>
