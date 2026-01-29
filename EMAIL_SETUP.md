# Email Verification Setup Guide

## 1. Install PHPMailer

Run the following command in your project root directory to install PHPMailer:

```bash
composer install
```

If you don't have Composer installed, download it from [getcomposer.org](https://getcomposer.org/)

## 2. Configure Gmail for SMTP

### Step 1: Enable 2-Step Verification
1. Go to your Google Account settings: https://myaccount.google.com/
2. Navigate to **Security** → **2-Step Verification**
3. Enable 2-Step Verification if not already enabled

### Step 2: Generate App Password
1. Go to: https://myaccount.google.com/apppasswords
2. Select **Mail** as the app
3. Select **Other (Custom name)** as the device
4. Enter "EventHub" as the name
5. Click **Generate**
6. Copy the 16-character password (it will look like: `abcd efgh ijkl mnop`)

### Step 3: Configure Email Settings
1. Open `backend/config/email.php`
2. Fill in the following:
   ```php
   'smtp_username' => 'your-email@gmail.com',  // Your Gmail address
   'smtp_password' => 'your-app-password',      // The 16-character app password from Step 2
   'from_email' => 'your-email@gmail.com',      // Your Gmail address
   ```

**Important:** 
- Use the **App Password**, not your regular Gmail password
- Remove spaces from the app password when entering it
- Keep this file secure and never commit it to version control if it contains real credentials

## 3. Test the Setup

1. Register a new account at `http://localhost/eventhub/public/register.php`
2. Check your email for the 6-digit verification code
3. Enter the code at `http://localhost/eventhub/public/verify.php`

## Troubleshooting

### Email not sending?
- Check that 2-Step Verification is enabled
- Verify the App Password is correct (no spaces)
- Check PHP error logs for SMTP errors
- Ensure your firewall allows outbound connections on port 587

### "Authentication failed" error?
- Make sure you're using an App Password, not your regular password
- Verify 2-Step Verification is enabled on your Google account
- Try regenerating the App Password

### Email goes to spam?
- This is normal for new email senders
- Consider setting up SPF/DKIM records if using a custom domain
- For testing, check your spam folder
