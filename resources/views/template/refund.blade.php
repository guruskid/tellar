<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Refund Issued - Tellar</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Roboto', sans-serif;
      background-color: #f6f9fc;
      color: #2a3e52;
      text-align: center;
    }

    .main-table {
      width: 100%;
      max-width: 600px;
      margin: 40px auto;
      background: #ffffff;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 113, 204, 0.08);
      overflow: hidden;
    }

    .header {
      background-color: #ffffff;
      padding: 40px 0 20px 0;
    }

    .header img {
      width: 160px;
      height: auto;
    }

    .content {
      padding: 40px 48px;
      text-align: left;
    }

    .content h1 {
      font-size: 22px;
      color: #1b2653;
      margin: 0 0 16px;
    }

    .content p {
      margin: 10px 0;
      color: #2a3e52;
      line-height: 1.6;
    }

    .highlight {
      background: #f0f7ff;
      color: #0071cc;
      padding: 10px 14px;
      border-radius: 6px;
      font-weight: 500;
      display: inline-block;
      margin-top: 10px;
    }

    .transaction-details {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      margin: 20px 0;
      border-left: 4px solid #0071cc;
    }

    .transaction-details p {
      margin: 8px 0;
    }

    .footer {
      font-size: 14px;
      color: #99a3b5;
      padding: 30px 0;
      text-align: center;
    }

    .footer a {
      color: #0071cc;
      text-decoration: none;
    }

    @media only screen and (max-width: 520px) {
      .content {
        padding: 28px;
      }
    }
  </style>
</head>
<body>
  <table class="main-table" cellspacing="0" cellpadding="0">
    <tr>
      <td class="header" align="center">
        <img src="{{ URL('/images/logo.png') }}" alt="Tellar Logo" />
      </td>
    </tr>

    <tr>
      <td class="content">
        <h1>
          @if(isset($mailData['fname']) && isset($mailData['lname']) && $mailData['fname'] != 'Dear')
            Hi {{ ucfirst($mailData['fname']) }} {{ ucfirst($mailData['lname']) }},
          @elseif(isset($mailData['email']))
            Hi {{ $mailData['email'] }},
          @else
            Dear Customer,
          @endif
        </h1>

        <p>We're sorry for the temporary interruption in our services. We understand how important your transactions are, and we sincerely apologize for the inconvenience.</p>

        <p>We're glad to inform you that a <span class="highlight">refund</span> has been issued for your recent transaction. The refunded amount will reflect in your account shortly.</p>

        @if(isset($mailData['datasize']) || isset($mailData['network']) || isset($mailData['amount']) || isset($mailData['transact']))
        <div class="transaction-details">
          <strong>Transaction Details:</strong>
          
          @if(isset($mailData['datasize']) && isset($mailData['network']))
            <p><strong>Plan:</strong> {{ $mailData['datasize'] }} {{ $mailData['network'] }}</p>
          @elseif(isset($mailData['network']))
            <p><strong>Service:</strong> {{ $mailData['network'] }}</p>
          @endif

          @if(isset($mailData['amount']))
            <p><strong>Refund Amount:</strong> ₦{{ number_format($mailData['amount'], 2) }}</p>
          @endif

          @if(isset($mailData['transact']))
            <p><strong>Transaction ID:</strong> {{ $mailData['transact'] }}</p>
          @endif
        </div>
        @endif

        <p>Our team is working diligently to restore full service as soon as possible. We appreciate your patience and continued trust in <strong style="color: #0071cc;">Tellar</strong>.</p>

        <p>For any urgent concerns, please reach out to our support team at  
        <a href="mailto:support@tellar.ng" style="color: #0071cc; text-decoration: none;">support@tellar.ng</a>.</p>

        <p style="margin-top: 30px;">Thank you for your understanding,<br>
        — The <span style="color: #0071cc; font-weight: 600;">Tellar</span> Team</p>
      </td>
    </tr>

    <tr>
      <td class="footer">
        Need help? Contact us at 
        <a href="mailto:support@tellar.ng">support@tellar.ng</a><br />
        © {{ date('Y') }} Tellar. All rights reserved.
      </td>
    </tr>
  </table>
</body>
</html>