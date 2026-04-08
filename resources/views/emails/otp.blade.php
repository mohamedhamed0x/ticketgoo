<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your TicketGoo Verification Code</title>
<style>
  body { background-color: #0A0A0A; color: #FFFFFF; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
  .wrapper { background-color: #0A0A0A; padding: 40px 20px; width: 100%; }
  .container { max-width: 600px; margin: 0 auto; background-color: #141414; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
  .header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.08); background-color: #1E1E1E; }
  .header h1 { color: #1D4ED8; margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; text-transform: uppercase; }
  .content { padding: 40px 30px; text-align: center; }
  .greeting { color: #FFFFFF; font-size: 20px; font-weight: 600; margin-bottom: 15px; margin-top: 0; }
  .message { color: #A1A1AA; font-size: 16px; line-height: 1.5; margin-bottom: 30px; }
  .otp-box { background-color: #1E1E1E; border: 1px solid #1D4ED8; border-radius: 12px; padding: 25px; margin-bottom: 30px; box-shadow: 0 0 15px rgba(29, 78, 216, 0.14); }
  .otp-label { color: #A1A1AA; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; display: block; }
  .otp-code { color: #1D4ED8; font-size: 42px; font-weight: 800; letter-spacing: 8px; margin: 0; font-family: monospace; }
  .security-notice { color: #71717A; font-size: 13px; line-height: 1.5; }
  .footer { padding: 30px; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.08); background-color: #0A0A0A; }
  .footer p { color: #71717A; font-size: 12px; margin: 5px 0; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="container">
    <div class="header">
      <h1>TicketGoo</h1>
    </div>
    <div class="content">
      <h2 class="greeting">Verify Your Account</h2>
      <p class="message">You have requested to log in or register. Please use the verification code below to complete the process. This code is valid for 10 minutes.</p>
      
      <div class="otp-box">
        <span class="otp-label">Your One-Time Password</span>
        <h3 class="otp-code">{{ $otp ?? '123456' }}</h3>
      </div>
      
      <p class="security-notice">If you didn't request this code, you can safely ignore this email. Someone else might have typed your email address by mistake.</p>
    </div>
    <div class="footer">
      <p>&copy; {{ date('Y') }} TicketGoo. All rights reserved.</p>
      <p>Need help? Contact support@ticketgoo.com</p>
    </div>
  </div>
</div>
</body>
</html>
