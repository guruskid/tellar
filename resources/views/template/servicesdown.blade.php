<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Temporarily Down - Tellar</title>
    <style>
        /* Reset & Base */
        body {
            margin: 0;
            padding: 0;
            background-color: #f7faff;
            font-family: 'Poppins', Arial, sans-serif;
            color: #2A3E52;
            text-align: center;
            line-height: 1.6;
            font-size: 16px;
        }

        table {
            border-collapse: collapse;
        }

        /* Container */
        .main-table {
            width: 100%;
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border: 1px solid rgba(223, 226, 230, 0.6);
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .top {
            padding: 50px 0 30px;
            background-color: #ffffff;
        }

        /* Content */
        .content {
            padding: 40px 45px 50px;
            text-align: left;
        }

        h1 {
            font-size: 22px;
            color: #1b2a3b;
            font-weight: 600;
            margin-bottom: 15px;
        }

        p {
            margin: 10px 0;
            color: #4a5a6a;
        }

        a {
            color: #0071cc;
            text-decoration: none;
        }

        .highlight {
            color: #0071cc;
            font-weight: 600;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #7a8a9c;
            padding: 20px;
            border-top: 1px solid #eef1f5;
            background-color: #ffffff;
        }

        /* Decorative banner */
        .banner {
            background: linear-gradient(135deg, #0071cc, #4fa9ff);
            padding: 25px;
            color: #fff;
            text-align: center;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* Responsive */
        @media only screen and (max-width: 520px) {
            .main-table {
                width: 90% !important;
                margin: 20px auto !important;
            }
            .content {
                padding: 25px 25px 35px !important;
            }
            h1 {
                font-size: 20px !important;
            }
        }
    </style>
</head>
<body>
    <table class="main-table" cellspacing="0" cellpadding="0" border="0">
        <!-- Logo -->
        <tr>
            <td align="center" class="top">
                <a href="{{ URL('/') }}">
                    <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" width="140" style="display:block; border:0;">
                </a>
            </td>
        </tr>

        <!-- Banner -->
        <tr>
            <td class="banner">
                ⚙️ Our Services Are Temporarily Down
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td class="content">
                <h1>Dear Valued User,</h1>
                <p>We’re currently experiencing a temporary outage with our services. Our technical team is actively working to restore full functionality as quickly as possible.</p>
                <p>We sincerely apologize for the inconvenience this may cause and appreciate your patience during this period.</p>
                <p>If you have urgent inquiries, please reach out to us at <a href="mailto:support@tellar.ng">support@tellar.ng</a>. We’ll ensure you get timely assistance.</p>
                <p>Thank you for trusting <span class="highlight">Tellar</span></p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td class="footer">
                &copy; {{ date('Y') }} Tellar. All Rights Reserved.<br>
                <a href="{{ URL('/') }}">Visit tellar.ng</a>
            </td>
        </tr>
    </table>
</body>
</html>
