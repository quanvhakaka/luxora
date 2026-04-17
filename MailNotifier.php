<?php

class MailNotifier
{
    public const ADMIN_EMAIL = 'ngocminh091203@gmail.com';

    public static function notifyAdmin(string $subject, string $message): bool
    {
        $to = self::ADMIN_EMAIL;
        $subject = trim($subject);
        $message = trim($message);

        if ($to === '' || $subject === '' || $message === '') {
            return false;
        }

        $headers = [];
        $headers[] = 'From: LUXORA <noreply@luxora.local>';
        $headers[] = 'Reply-To: noreply@luxora.local';
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';

        $headerString = implode("\r\n", $headers);

        if (function_exists('mail')) {
            $ok = @mail($to, $subject, $message, $headerString);
            if ($ok) {
                return true;
            }
        }

        // Fallback: log to server error log (useful when mail() isn't configured on XAMPP).
        error_log("[LUXORA][MailNotifier] Failed to send mail to {$to}. Subject={$subject}. Message={$message}");
        return false;
    }
}

