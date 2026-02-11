<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Referral Reward Notification - Tellar</title>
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

    .reward-box {
      background: #f0f7ff;
      border-left: 4px solid #0071cc;
      border-radius: 8px;
      padding: 16px 20px;
      margin: 24px 0;
    }

    .reward-box strong {
      color: #0071cc;
      font-size: 18px;
    }

    .cta {
      margin-top: 28px;
      text-align: center;
    }

    .cta a {
      display: inline-block;
      padding: 12px 24px;
      background-color: #0071cc;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s ease;
    }

    .cta a:hover {
      background-color: #005fa8;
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
        <h1>🎉 Congratulations, {{ ucfirst($mailData['fname']).' '.ucfirst($mailData['lname']) }}!</h1>

        <p>You’ve just earned a <strong style="color: #0071cc;">referral reward</strong> for bringing someone to Tellar. Thank you for helping us grow our amazing community!</p>

        <div class="reward-box">
          <p><strong>Referral Reward</strong></p>
          <p>💰 <strong>Amount:</strong> ₦{{ number_format($mailData['Amount'], 2) }}</p>
        </div>

        <p>Your reward has been credited to your Tellar wallet. Keep referring and earning — the more friends you invite, the more you earn!</p>

        <div class="cta">
          <a href="https://tellar.ng" target="_blank">Go to Dashboard</a>
        </div>

        <p style="margin-top: 30px;">Thanks for being part of <span style="color: #0071cc; font-weight: 600;">Tellar</span> 💙</p>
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
