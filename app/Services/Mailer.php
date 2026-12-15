<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Email + SMS notifications.
 * With mail.enabled = false (local XAMPP) messages are written to storage/logs/mail.log,
 * SMS always goes to storage/logs/sms.log until a gateway is configured.
 */
class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return false;
        $subject = str_replace(["\r", "\n"], ' ', $subject);

        if (!config('mail.enabled')) {
            self::log('mail.log', "TO: {$to}\nSUBJECT: {$subject}\n\n{$body}");
            return true;
        }
        $fromName = str_replace(["\r", "\n", '"'], '', (string)config('mail.from_name'));
        $headers = [
            'From: "' . $fromName . '" <' . config('mail.from') . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
        ];
        $ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
        if (!$ok) self::log('mail.log', "FAILED TO SEND\nTO: {$to}\nSUBJECT: {$subject}\n\n{$body}");
        return $ok;
    }

    public static function sms(string $mobile, string $text): bool
    {
        // Plug an SMS gateway (MSG91, Twilio, etc.) in here when one is chosen.
        self::log('sms.log', 'TO: +91' . $mobile . "\n" . $text);
        return true;
    }

    /** Office address for notifications (new listings). */
    public static function office(): string
    {
        return setting('notify_email', setting('office_email', 'info@technofra.com'));
    }

    private static function log(string $file, string $entry): void
    {
        $line = str_repeat('-', 60) . "\n" . date('Y-m-d H:i:s') . "\n" . $entry . "\n";
        @file_put_contents(STORAGE . '/logs/' . $file, $line, FILE_APPEND | LOCK_EX);
    }
}
