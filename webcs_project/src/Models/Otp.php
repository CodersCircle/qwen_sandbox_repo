<?php
declare(strict_types=1);

class Otp
{
    const COOLDOWN_SECONDS = 60;
    const DAILY_LIMIT      = 5;
    const MAX_ATTEMPTS     = 3;
    const TTL_MINUTES      = 5;

    public static function send(PDO $db, string $phone): array
    {
        [$allowed, $reason] = otp_can_send($db, $phone);
        if (!$allowed) return [false, $reason];

        $otp  = (string)random_int(100000, 999999);
        $hash = password_hash($otp, PASSWORD_DEFAULT);

        $st = $db->prepare('INSERT INTO otp_sessions (phone, otp_hash, last_sent_at, sent_today, expires_at)
                            VALUES (?, ?, datetime("now"),
                                    (SELECT IFNULL(sent_today,0)+1 FROM otp_sessions WHERE phone=? ORDER BY id DESC LIMIT 1),
                                    datetime("now", "+' . self::TTL_MINUTES . ' minutes"))');
        $st->execute([$phone, $hash, $phone]);

        // LOCALHOST DEMO: show OTP on screen. In production call SMS gateway here instead.
        log_action($db, null, "otp_sent:{$phone}");
        return [true, "OTP sent to {$phone}. (Demo mode — code is: {$otp})"];
    }

    public static function verify(PDO $db, string $phone, string $code): array
    {
        $st = $db->prepare('SELECT * FROM otp_sessions WHERE phone=? AND verified=0 ORDER BY id DESC LIMIT 1');
        $st->execute([$phone]);
        $s = $st->fetch();
        if (!$s)                          return [false, 'No active OTP. Request a new one.'];
        if (strtotime($s['expires_at']) < time()) return [false, 'OTP expired. Request a new one.'];
        if ((int)$s['attempts'] >= self::MAX_ATTEMPTS) return [false, 'Too many wrong attempts. OTP blocked.'];

        if (!password_verify($code, $s['otp_hash'])) {
            $db->prepare('UPDATE otp_sessions SET attempts=attempts+1 WHERE id=?')
               ->execute([$s['id']]);
            return [false, 'Wrong OTP.'];
        }
        $db->prepare('UPDATE otp_sessions SET verified=1 WHERE id=?')->execute([$s['id']]);
        return [true, 'Mobile number verified.'];
    }
}
