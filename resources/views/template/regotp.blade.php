<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Password Reset OTP - Tellar</title>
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

    .otp {
      display: inline-block;
      margin: 30px 0;
      font-size: 28px;
      letter-spacing: 4px;
      color: #0071cc;
      font-weight: bold;
      background: #f0f7ff;
      padding: 14px 30px;
      border-radius: 8px;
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

      .otp {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <table class="main-table" cellspacing="0" cellpadding="0">
    <tr>
      <td class="header" align="center">
        <img src="{{URL('images/logo.png')}}" alt="Tellar Logo" />
      </td>
    </tr>

    <tr>
      <td class="content">
        <h1>Hi {{ ucfirst($mailData['fname']).' '.ucfirst($mailData['lname'])}},</h1>
        <p>We received a request to reset your Tellar account password. Please use the OTP code below to complete the process.</p>

        <div class="otp">{{$mailData['OTP']}}</div>

        <p>If you did not request a password reset, please ignore this message or contact our support team immediately.</p>

        <p>Have a great day, <br />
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
