<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Processing Transaction - Tellar</title>
  <style>
    /* General Styles */
    body {
      margin: 0;
      padding: 0;
      background-color: #f6f9fc;
      font-family: 'Roboto', sans-serif;
      color: #2A3E52;
      text-align: center;
    }

    table {
      border-collapse: collapse;
      margin: 0 auto;
    }

    /* Container */
    .main-table {
      width: 80%;
      max-width: 600px;
      background-color: #ffffff;
      border: 1px solid rgba(223, 226, 230, 0.6);
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    /* Header */
    .header {
      padding: 40px 0 20px;
      background-color: #ffffff;
    }

    .header img {
      width: 140px;
      height: auto;
    }

    /* Content */
    .content {
      padding: 40px;
      text-align: left;
    }

    .content h1 {
      font-size: 22px;
      color: #0071cc;
      margin-bottom: 10px;
    }

    .content p {
      line-height: 26px;
      color: #2A3E52;
      font-size: 16px;
    }

    .details {
      margin-top: 20px;
      padding: 15px 20px;
      background-color: #f2f8ff;
      border-radius: 6px;
      font-size: 15px;
      color: #1B2653;
    }

    .details strong {
      color: #0071cc;
    }

    .footer {
      font-size: 13px;
      color: #AAB2BA;
      padding: 20px 40px 40px;
      line-height: 20px;
    }

    .footer a {
      color: #0071cc;
      text-decoration: none;
    }

    /* Responsive */
    @media only screen and (max-width: 520px) {
      .main-table {
        width: 90% !important;
      }
      .content {
        padding: 25px !important;
      }
      .footer {
        padding: 20px 25px 30px !important;
      }
    }
  </style>
</head>
<body>
  <table class="main-table" cellspacing="0" cellpadding="0" border="0">
    <tr>
      <td class="header" align="center">
        <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" />
      </td>
    </tr>
    <tr>
      <td class="content">
        <h1>Hello {{ $mailData['name'] ?? 'My Boss' }},</h1>
        <p>
          We’re currently processing your transaction, and it will be completed shortly.
          Please find the details below:
        </p>

        <div class="details">
          <p>
            • Type: <strong>{{ $mailData['type'] }}</strong><br>
            • Amount: <strong>@currency($mailData['amount'])</strong><br>
            • Transaction ID: <strong>{{ $mailData['reference'] }}</strong>
          </p>
        </div>

        <p style="margin-top: 20px;">
          If you have any questions or need help, feel free to reach out to our support team at 
          <a href="mailto:support@tellar.ng">support@tellar.ng</a>.
        </p>
      </td>
    </tr>
    <tr>
      <td class="footer" align="center">
        You’re receiving this email because you made a transaction on 
        <a href="https://tellar.ng" target="_blank">Tellar</a>.<br>
        Need more help? Contact us anytime at 
        <a href="mailto:support@tellar.ng">support@tellar.ng</a>.
        <br><br>
        &copy; {{ date('Y') }} Tellar. All rights reserved.
      </td>
    </tr>
  </table>
</body>
</html>
