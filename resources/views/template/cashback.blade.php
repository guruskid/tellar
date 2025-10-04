<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cashback Earned - Tellar</title>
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
      text-align: center;
      padding: 40px 0 30px;
    }

    .header img {
      width: 150px;
      height: auto;
    }

    .content {
      padding: 40px 50px;
      text-align: left;
    }

    h1 {
      color: #1B2653;
      font-size: 22px;
      margin-bottom: 15px;
    }

    p {
      margin: 10px 0;
      color: #2A3E52;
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
      text-decoration: none;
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
      <td class="header">
        <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo">
      </td>
    </tr>

    <!-- Body -->
    <tr>
      <td class="content">
        <h1>Cashback Earned!</h1>
        <p>Hi {{ $mailData['name'] ?? 'there' }},</p>

        <p>Great news! You've just earned cashback from your recent transaction on Tellar. Here are the details:</p>

        <div class="details">
          <strong>Cashback Details:</strong><br>
          Amount Earned: <strong>@currency($mailData['cashbackAmount'])</strong><br>
          Transaction ID: <strong>{{ $mailData['transactionId'] ?? 'N/A' }}</strong><br>
          Date: <strong>{{ $mailData['date'] ?? now()->format('d M, Y') }}</strong>
        </div>

        <p style="margin-top: 25px;">
          You can use your cashback for airtime, data, bills, or any other Tellar service. Keep transacting to earn even more rewards!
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
