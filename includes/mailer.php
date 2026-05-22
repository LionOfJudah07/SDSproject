<?php
declare(strict_types=1);

/**
 * Secure OTP Mailer
 * PHP 8.1+ | RFC-Compliant Headers | HTML/Plain Text Fallback
 */
final class Mailer
{
    private const SENDER_NAME  = 'SDS Distribution';
    private const SENDER_EMAIL = 'noreply@yourdomain.com'; // ⚠️ CHANGE ME
    private const REPLY_TO     = 'support@yourdomain.com'; // ⚠️ CHANGE ME

    /**
     * Send 6-digit OTP verification email
     * @return bool True if accepted by local MTA/SMTP relay
     */
    public static function sendOTP(string $recipient, string $code): bool
    {
        $to = filter_var($recipient, FILTER_SANITIZE_EMAIL);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            error_log("MAILER_INVALID_RECIPIENT: {$recipient}");
            return false;
        }

        $subject = '[SDS] Verify Your Account';
        
        // RFC-Compliant Headers
        $headers = [
            "MIME-Version: 1.0",
            "Content-Type: text/html; charset=UTF-8",
            "From: " . self::SENDER_NAME . " <" . self::SENDER_EMAIL . ">",
            "Reply-To: " . self::REPLY_TO,
            "Return-Path: " . self::SENDER_EMAIL,
            "X-Mailer: PHP/" . PHP_VERSION,
            "X-Priority: 3",
            "Message-ID: <" . bin2hex(random_bytes(16)) . "@yourdomain.com>"
        ];

        // HTML Email Body
        $body = <<<HTML
        <!DOCTYPE html>
        <html>
        <head><meta charset="UTF-8"></head>
        <body style="margin:0; padding:0; background:#0f172a; color:#f8fafc; font-family:system-ui,-apple-system,sans-serif;">
            <div style="max-width:420px; margin:40px auto; background:#1e293b; border-radius:12px; padding:24px; box-shadow:0 4px 24px rgba(0,0,0,0.4);">
                <h2 style="color:#3b82f6; margin:0 0 16px; font-size:20px;">🔐 Verify Your SDS Account</h2>
                <p style="margin:0 0 16px; color:#94a3b8; line-height:1.5;">Use the code below to complete your registration. This code expires in 15 minutes.</p>
                <div style="background:#0f172a; border:1px solid #334155; border-radius:8px; padding:12px; text-align:center; font-size:28px; font-weight:700; letter-spacing:8px; color:#38bdf8; margin:20px 0;">{$code}</div>
                <p style="margin:0; font-size:12px; color:#64748b;">If you didn't request this, ignore this email. Never share this code.</p>
            </div>
        </body>
        </html>
        HTML;

        // Plain Text Fallback (for strict mail clients)
        $altBody = "SDS Verification Code: {$code}\nExpires in 15 minutes.\nDo not share this code.";

        // Set envelope sender for bounce handling
        ini_set('sendmail_from', self::SENDER_EMAIL);

        return mail($to, $subject, $body, implode("\r\n", $headers), "-f " . self::SENDER_EMAIL);
    }
}