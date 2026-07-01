<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <title>Password Reset OTP</title>
    <!--
        GMAIL-SAFE EMAIL NOTES:
        - NO backdrop-filter (glassmorphism faked with layered semi-transparent backgrounds)
        - NO <style> blocks (Gmail desktop strips them; only Gmail app on Android keeps them)
        - ALL styles are inline
        - NO JavaScript, NO animations (all stripped by every mail client)
        - NO shorthand CSS (e.g. use padding-top not padding)
        - Tables for layout (not divs) for Outlook compatibility
        - PNG/JPG images only (no SVG in email)
        - Max width 600px for all clients
    -->
</head>
<body style="margin: 0; padding: 0; background-color: #0d1b3e; font-family: Arial, Helvetica, sans-serif; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">

<!-- Outer wrapper -->
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #0d1b3e; min-height: 100vh;">
    <tr>
        <td align="center" style="padding-top: 40px; padding-bottom: 40px; padding-left: 16px; padding-right: 16px;">

            <!-- Main card — 600px wide -->
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px; width: 100%;">

                <!-- ───────────────────────────────── -->
                <!-- TOP DECORATIVE DOTS ROW (faked floating particles) -->
                <!-- ───────────────────────────────── -->
                <tr>
                    <td style="padding-bottom: 16px; text-align: center;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto;">
                            <tr>
                                <td style="padding-right: 8px;">
                                    <div style="width: 8px; height: 8px; background-color: #4da3ff; border-radius: 50%; opacity: 0.6;"></div>
                                </td>
                                <td style="padding-right: 8px;">
                                    <div style="width: 5px; height: 5px; background-color: #1877f2; border-radius: 50%; opacity: 0.4;"></div>
                                </td>
                                <td style="padding-right: 8px;">
                                    <div style="width: 10px; height: 10px; background-color: #6ec6ff; border-radius: 50%; opacity: 0.5;"></div>
                                </td>
                                <td style="padding-right: 8px;">
                                    <div style="width: 6px; height: 6px; background-color: #1877f2; border-radius: 50%; opacity: 0.7;"></div>
                                </td>
                                <td>
                                    <div style="width: 4px; height: 4px; background-color: #4da3ff; border-radius: 50%; opacity: 0.5;"></div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- ───────────────────────────────── -->
                <!-- CARD OUTER GLOW BORDER (faked glassmorphism border) -->
                <!-- ───────────────────────────────── -->
                <tr>
                    <td style="border-radius: 20px; padding: 2px; background-color: #1877f2;">
                        <!-- inner card -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-radius: 18px; overflow: hidden; background-color: #111827;">

                            <!-- ───────── HEADER ───────── -->
                            <tr>
                                <td style="background-color: #1877f2; padding-top: 0; padding-bottom: 0;">
                                    <!-- Gradient overlay row using nested table trick -->
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <!-- Left accent stripe -->
                                            <td width="6" style="background-color: #0d5fcb;">&nbsp;</td>
                                            <td style="padding-top: 30px; padding-bottom: 30px; padding-left: 32px; padding-right: 32px; background-color: #1877f2; text-align: center;">

                                                <!-- Logo icon (f) faked with table cell -->
                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto 12px auto;">
                                                    <tr>
                                                        <td style="background-color: rgba(255,255,255,0.2); border-radius: 14px; padding-top: 10px; padding-bottom: 10px; padding-left: 18px; padding-right: 18px; border: 1px solid rgba(255,255,255,0.3);">
                                                            <span style="font-size: 28px; font-weight: 700; color: #ffffff; line-height: 1; font-family: Georgia, serif;">f</span>
                                                        </td>
                                                        <td style="padding-left: 14px; text-align: left;">
                                                            <p style="margin: 0; font-size: 20px; font-weight: 700; color: #ffffff; line-height: 1.2; font-family: Arial, Helvetica, sans-serif;">Facebook Clone</p>
                                                            <p style="margin: 0; font-size: 11px; color: rgba(255,255,255,0.7); letter-spacing: 2px; text-transform: uppercase; font-family: Arial, Helvetica, sans-serif; padding-top: 3px;">Security Alert</p>
                                                        </td>
                                                    </tr>
                                                </table>

                                                <!-- Header subtitle -->
                                                <p style="margin: 0; font-size: 13px; color: rgba(255,255,255,0.75); font-family: Arial, Helvetica, sans-serif; letter-spacing: 0.5px;">Password Reset Request</p>

                                            </td>
                                            <!-- Right accent stripe -->
                                            <td width="6" style="background-color: #0d5fcb;">&nbsp;</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                            <!-- ───────── THIN ACCENT LINE ───────── -->
                            <tr>
                                <td style="background-color: #1565c0; height: 3px; font-size: 0; line-height: 0;">&nbsp;</td>
                            </tr>

                            <!-- ───────── BODY ───────── -->
                            <tr>
                                <!-- Faked glassmorphism: dark semi-transparent look using solid color that mimics it -->
                                <td style="background-color: #111827; padding-top: 36px; padding-bottom: 36px; padding-left: 40px; padding-right: 40px;">

                                    <!-- Greeting -->
                                    <p style="margin: 0 0 4px 0; font-size: 13px; color: #6b7280; font-family: Arial, Helvetica, sans-serif; text-transform: uppercase; letter-spacing: 1.5px;">Hello,</p>
                                    <p style="margin: 0 0 28px 0; font-size: 24px; font-weight: 700; color: #f9fafb; font-family: Arial, Helvetica, sans-serif;">{{ $name }}</p>

                                    <!-- Info box — faked glass card -->
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 28px;">
                                        <tr>
                                            <td style="background-color: #1e2d4a; border-radius: 12px; border-left: 3px solid #1877f2; padding-top: 16px; padding-bottom: 16px; padding-left: 20px; padding-right: 20px;">
                                                <p style="margin: 0; font-size: 14px; color: #9ca3af; line-height: 1.7; font-family: Arial, Helvetica, sans-serif;">
                                                    A password reset was requested for your account. Use the OTP below to verify your identity. This code is valid for <strong style="color: #60a5fa;">10 minutes</strong> only. Do not share this with anyone.
                                                </p>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- OTP label -->
                                    <p style="margin: 0 0 14px 0; font-size: 11px; color: #6b7280; text-align: center; letter-spacing: 3px; text-transform: uppercase; font-family: Arial, Helvetica, sans-serif;">Your One-Time Password</p>

                                    <!-- OTP digits — each in its own table cell (Gmail-safe) -->
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto 8px auto;">
                                        <tr>
                                            @php
                                                $digits = str_split(str_pad($otp, 6, '0', STR_PAD_LEFT));
                                            @endphp
                                            @foreach($digits as $digit)
                                            <td style="padding-left: 5px; padding-right: 5px;">
                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                                    <tr>
                                                        <td style="width: 52px; height: 64px; background-color: #1e2d4a; border-radius: 10px; border: 1px solid #2563eb; text-align: center; vertical-align: middle;">
                                                            <span style="font-size: 32px; font-weight: 700; color: #60a5fa; font-family: 'Courier New', Courier, monospace; line-height: 1;">{{ $digit }}</span>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                            @endforeach
                                        </tr>
                                    </table>

                                    <!-- OTP as plain text fallback for old clients -->
                                    <p style="margin: 0 0 28px 0; text-align: center; font-size: 13px; color: #6b7280; font-family: Arial, Helvetica, sans-serif;">
                                        Code: <strong style="color: #93c5fd; letter-spacing: 4px;">{{ $otp }}</strong>
                                    </p>

                                    <!-- Divider -->
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 24px;">
                                        <tr>
                                            <td style="height: 1px; background-color: #1f2937; font-size: 0; line-height: 0;">&nbsp;</td>
                                        </tr>
                                    </table>

                                    <!-- Meta info row — 3 columns -->
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 28px;">
                                        <tr>
                                            <!-- Expires in -->
                                            <td width="33%" style="text-align: center; padding-top: 12px; padding-bottom: 12px; background-color: #1a2332; border-radius: 8px; border: 1px solid #1f2d45;">
                                                <p style="margin: 0 0 4px 0; font-size: 10px; color: #6b7280; letter-spacing: 1.5px; text-transform: uppercase; font-family: Arial, Helvetica, sans-serif;">Expires in</p>
                                                <p style="margin: 0; font-size: 16px; font-weight: 700; color: #f59e0b; font-family: Arial, Helvetica, sans-serif;">10:00</p>
                                            </td>
                                            <td width="2%">&nbsp;</td>
                                            <!-- Single use -->
                                            <td width="31%" style="text-align: center; padding-top: 12px; padding-bottom: 12px; background-color: #1a2332; border-radius: 8px; border: 1px solid #1f2d45;">
                                                <p style="margin: 0 0 4px 0; font-size: 10px; color: #6b7280; letter-spacing: 1.5px; text-transform: uppercase; font-family: Arial, Helvetica, sans-serif;">Use</p>
                                                <p style="margin: 0; font-size: 16px; font-weight: 700; color: #34d399; font-family: Arial, Helvetica, sans-serif;">Once only</p>
                                            </td>
                                            <td width="2%">&nbsp;</td>
                                            <!-- Security -->
                                            <td width="32%" style="text-align: center; padding-top: 12px; padding-bottom: 12px; background-color: #1a2332; border-radius: 8px; border: 1px solid #1f2d45;">
                                                <p style="margin: 0 0 4px 0; font-size: 10px; color: #6b7280; letter-spacing: 1.5px; text-transform: uppercase; font-family: Arial, Helvetica, sans-serif;">Encrypted</p>
                                                <p style="margin: 0; font-size: 16px; font-weight: 700; color: #60a5fa; font-family: Arial, Helvetica, sans-serif;">TLS 1.3</p>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- CTA Button -->
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto 24px auto;">
                                        <tr>
                                            <td style="background-color: #1877f2; border-radius: 50px; text-align: center;">
                                                <a href="{{ route('verifyotppage') }}" style="display: inline-block; padding-top: 14px; padding-bottom: 14px; padding-left: 40px; padding-right: 40px; font-size: 15px; font-weight: 700; color: #ffffff; text-decoration: none; font-family: Arial, Helvetica, sans-serif; letter-spacing: 0.3px;">
                                                    &#9673;&nbsp; Reset My Password
                                                </a>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- Divider -->
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 20px;">
                                        <tr>
                                            <td style="height: 1px; background-color: #1f2937; font-size: 0; line-height: 0;">&nbsp;</td>
                                        </tr>
                                    </table>

                                    <!-- Warning box -->
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td style="background-color: #1c1a12; border-radius: 10px; border-left: 3px solid #f59e0b; padding-top: 14px; padding-bottom: 14px; padding-left: 18px; padding-right: 18px;">
                                                <p style="margin: 0 0 4px 0; font-size: 13px; font-weight: 700; color: #fbbf24; font-family: Arial, Helvetica, sans-serif;">&#9888; Security Notice</p>
                                                <p style="margin: 0; font-size: 13px; color: #9ca3af; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
                                                    If you did not request a password reset, please ignore this email and your account will remain secure. Never share your OTP with anyone — Facebook Clone staff will never ask for it.
                                                </p>
                                            </td>
                                        </tr>
                                    </table>

                                </td>
                            </tr>

                            <!-- ───────── THIN ACCENT LINE ───────── -->
                            <tr>
                                <td style="background-color: #1565c0; height: 3px; font-size: 0; line-height: 0;">&nbsp;</td>
                            </tr>

                            <!-- ───────── FOOTER ───────── -->
                            <tr>
                                <td style="background-color: #0d1117; padding-top: 20px; padding-bottom: 20px; padding-left: 40px; padding-right: 40px; border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td style="text-align: left;">
                                                <p style="margin: 0; font-size: 12px; color: #374151; font-family: Arial, Helvetica, sans-serif;">&copy; 2026 Facebook Clone</p>
                                                <p style="margin: 4px 0 0 0; font-size: 11px; color: #374151; font-family: Arial, Helvetica, sans-serif;">Secure &middot; Encrypted &middot; Private</p>
                                            </td>
                                            <td style="text-align: right;">
                                            
                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-left: auto;">
                                                    <tr>
                                                        <td style="background-color: #1a2e1a; border-radius: 50px; padding-top: 6px; padding-bottom: 6px; padding-left: 12px; padding-right: 12px; border: 1px solid #166534;">
                                                            <span style="font-size: 10px; color: #34d399; font-family: Arial, Helvetica, sans-serif; letter-spacing: 1px; text-transform: uppercase;">&#9679; Verified</span>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                        </table><!-- end inner card -->
                    </td>
                </tr><!-- end glow border row -->

                <!-- Bottom dots -->
                <tr>
                    <td style="padding-top: 20px; text-align: center;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto;">
                            <tr>
                                <td style="padding-right: 6px;"><div style="width: 4px; height: 4px; background-color: #1877f2; border-radius: 50%; opacity: 0.5;"></div></td>
                                <td style="padding-right: 6px;"><div style="width: 6px; height: 6px; background-color: #4da3ff; border-radius: 50%; opacity: 0.4;"></div></td>
                                <td><div style="width: 4px; height: 4px; background-color: #1877f2; border-radius: 50%; opacity: 0.3;"></div></td>
                            </tr>
                        </table>
                        <p style="margin: 16px 0 0 0; font-size: 11px; color: #374151; font-family: Arial, Helvetica, sans-serif; text-align: center;">
                            This is an automated message. Please do not reply to this email.
                        </p>
                    </td>
                </tr>

            </table><!-- end main 600px card -->

        </td>
    </tr>
</table>

</body>
</html>